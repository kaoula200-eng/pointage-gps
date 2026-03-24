<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Employee;
use App\Models\ScheduleGroup;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class UserManagementController extends Controller
{
    public function index()
    {
        $users = User::with('employee.scheduleGroup')->latest()->get();
        $scheduleGroups = ScheduleGroup::where('actif', true)->orderBy('nom')->get();

        return view('admin.users', compact('users', 'scheduleGroups'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|min:8',
            'role' => 'required|in:admin,employe',
            'schedule_group_id' => 'nullable|exists:schedule_groups,id',
        ]);

        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => $request->role,
            'is_approved' => true,
        ]);

        if ($request->role === 'employe') {
            Employee::create([
                'user_id' => $user->id,
                'matricule' => 'EMP' . str_pad((string)$user->id, 3, '0', STR_PAD_LEFT),
                'poste' => 'Employé',
                'departement' => 'Général',
                'date_embauche' => now(),
                'schedule_group_id' => $request->schedule_group_id ?: null,
            ]);
        }

        return back()->with('success', 'Compte créé avec succès.');
    }

    public function updateScheduleGroup(Request $request, $id)
    {
        $request->validate([
            'schedule_group_id' => 'nullable|exists:schedule_groups,id',
        ]);

        $user = User::findOrFail($id);

        if (($user->role ?? 'employe') !== 'employe') {
            return back()->with('success', 'Seuls les employés peuvent avoir un groupe horaire.');
        }

        $employee = Employee::where('user_id', $user->id)->first();

        if (!$employee) {
            $employee = Employee::create([
                'user_id' => $user->id,
                'matricule' => 'EMP' . str_pad((string)$user->id, 3, '0', STR_PAD_LEFT),
                'poste' => 'Employé',
                'departement' => 'Général',
                'date_embauche' => now(),
                'schedule_group_id' => $request->schedule_group_id ?: null,
            ]);

            return back()->with('success', 'Fiche employé créée et groupe horaire mis à jour.');
        }

        $employee->schedule_group_id = $request->schedule_group_id ?: null;
        $employee->save();

        return back()->with('success', 'Groupe horaire mis à jour avec succès.');
    }

    public function destroy($id)
    {
        $user = User::findOrFail($id);

        if ($user->role === 'admin' && User::where('role', 'admin')->count() <= 1) {
            return back()->with('success', 'Impossible de supprimer le dernier admin.');
        }

        $user->delete();

        return back()->with('success', 'Compte supprimé avec succès.');
    }
}