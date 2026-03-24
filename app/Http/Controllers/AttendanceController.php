<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\Attendance;
use App\Models\Employee;
use App\Models\ScheduleGroup;
use Carbon\Carbon;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\AttendancesExport;

class AttendanceController extends Controller
{
    public function pointer(Request $request)
    {
        $user = auth()->user();

        if (!$user) {
            return response()->json([
                'message' => 'Utilisateur non connecté'
            ], 401);
        }

        $employee = Employee::where('user_id', $user->id)->first();

        if (!$employee) {
            return response()->json([
                'message' => 'Aucun profil employé associé à cet utilisateur'
            ], 404);
        }

        $request->validate([
            'type' => 'required|in:entree,sortie',
            'latitude' => 'required|numeric',
            'longitude' => 'required|numeric',
        ]);

        $bureauLatitude = 33.599056;
        $bureauLongitude = -7.612426;
        $rayonAutorise = 150;

        $distance = $this->calculateDistance(
            $request->latitude,
            $request->longitude,
            $bureauLatitude,
            $bureauLongitude
        );

        if ($distance > $rayonAutorise) {
            return response()->json([
                'message' => 'Vous êtes hors zone autorisée'
            ], 403);
        }

        return DB::transaction(function () use ($request, $employee) {
            $today = Carbon::today();

            $todayAttendances = Attendance::where('employee_id', $employee->id)
                ->whereDate('date_heure', $today)
                ->orderByDesc('date_heure')
                ->get();

            $last = $todayAttendances->first();

            if ($todayAttendances->count() >= 2) {
                return response()->json([
                    'message' => 'Pointage déjà complété pour aujourd\'hui'
                ], 400);
            }

            if ($request->type === 'entree') {
                if ($last && $last->type_pointage === 'entree') {
                    return response()->json([
                        'message' => 'Entrée déjà enregistrée'
                    ], 400);
                }
            }

            if ($request->type === 'sortie') {
                if (!$last) {
                    return response()->json([
                        'message' => 'Impossible de faire la sortie sans entrée'
                    ], 400);
                }

                if ($last->type_pointage === 'sortie') {
                    return response()->json([
                        'message' => 'Sortie déjà faite'
                    ], 400);
                }
            }

            Attendance::create([
                'employee_id'    => $employee->id,
                'type_pointage'  => $request->type,
                'date_heure'     => now(),
                'latitude'       => $request->latitude,
                'longitude'      => $request->longitude,
                'ip_address'     => $request->ip(),
                'wifi_name'      => null,
                'statut'         => 'valide',
                'motif_refus'    => null,
                'retard_minutes' => 0,
                'source'         => 'web',
            ]);

            return response()->json([
                'message' => 'Pointage enregistré'
            ]);
        });
    }

    public function adminDashboard()
    {
        $totalEmployees = Employee::count();
        $totalAttendances = Attendance::count();

        $todayEntrees = Attendance::whereDate('date_heure', today())
            ->where('type_pointage', 'entree')
            ->count();

        $todaySorties = Attendance::whereDate('date_heure', today())
            ->where('type_pointage', 'sortie')
            ->count();

        $recentAttendances = Attendance::with('employee.user')
            ->latest('date_heure')
            ->take(10)
            ->get();

        $scheduleGroups = ScheduleGroup::with(['employees.user'])
            ->orderBy('nom')
            ->get();

        $employees = Employee::with(['user', 'scheduleGroup'])->get();

        $todayAttendances = Attendance::with('employee.user')
            ->whereDate('date_heure', today())
            ->orderByDesc('date_heure')
            ->get()
            ->groupBy('employee_id');

        $usersRecap = $employees->map(function ($employee) use ($todayAttendances) {
            $attendances = $todayAttendances->get($employee->id, collect());
            $lastAttendance = $attendances->first();
            $user = $employee->user;

            $statutPointage = 'En attente';

            if ($lastAttendance) {
                if ($lastAttendance->type_pointage === 'entree') {
                    $statutPointage = 'Entrée';
                } elseif ($lastAttendance->type_pointage === 'sortie') {
                    $statutPointage = 'Sortie';
                }
            }

            $nom = $user?->name;
            if (!$nom) {
                $nom = trim(($user?->nom ?? '') . ' ' . ($user?->prenom ?? ''));
            }

            return (object) [
                'employee_id' => $employee->id,
                'nom' => $nom ?: 'Nom indisponible',
                'email' => $user?->email ?? '',
                'groupe' => $employee->scheduleGroup->nom ?? 'Aucun',
                'statut_pointage' => $statutPointage,
                'dernier_pointage' => $lastAttendance?->date_heure,
            ];
        })->sortBy('groupe');

        return view('admin.dashboard', compact(
            'totalEmployees',
            'totalAttendances',
            'todayEntrees',
            'todaySorties',
            'recentAttendances',
            'scheduleGroups',
            'usersRecap'
        ));
    }

    public function historique(Request $request)
    {
        $sort = $request->get('sort', 'date');

        $query = Attendance::query()
            ->with('employee.user');

        if ($sort === 'nom') {
            $query->join('employees', 'attendances.employee_id', '=', 'employees.id')
                ->join('users', 'employees.user_id', '=', 'users.id')
                ->orderBy('users.name')
                ->select('attendances.*');
        } elseif ($sort === 'email') {
            $query->join('employees', 'attendances.employee_id', '=', 'employees.id')
                ->join('users', 'employees.user_id', '=', 'users.id')
                ->orderBy('users.email')
                ->select('attendances.*');
        } else {
            $query->latest('attendances.date_heure');
        }

        $attendances = $query->get();

        return view('admin.historique', compact('attendances'));
    }

    public function destroy($id)
    {
        $attendance = Attendance::findOrFail($id);
        $attendance->delete();

        return back()->with('success', 'Pointage supprimé');
    }

    public function deleteSelected(Request $request)
    {
        $request->validate([
            'ids' => 'nullable|array',
            'ids.*' => 'integer|exists:attendances,id',
        ]);

        if ($request->filled('ids')) {
            Attendance::whereIn('id', $request->ids)->delete();
        }

        return back()->with('success', 'Pointages supprimés');
    }

    public function exportExcel()
    {
        return Excel::download(new AttendancesExport, 'pointages.xlsx');
    }

    private function calculateDistance($lat1, $lon1, $lat2, $lon2)
    {
        $earthRadius = 6371000;

        $dLat = deg2rad($lat2 - $lat1);
        $dLon = deg2rad($lon2 - $lon1);

        $a = sin($dLat / 2) * sin($dLat / 2) +
            cos(deg2rad($lat1)) * cos(deg2rad($lat2)) *
            sin($dLon / 2) * sin($dLon / 2);

        $c = 2 * atan2(sqrt($a), sqrt(1 - $a));

        return $earthRadius * $c;
    }
}