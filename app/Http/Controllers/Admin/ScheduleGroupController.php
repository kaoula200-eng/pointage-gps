<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ScheduleGroup;
use Illuminate\Http\Request;

class ScheduleGroupController extends Controller
{
    public function index()
    {
        $groups = ScheduleGroup::orderBy('id', 'desc')->get();

        $jours = [
            'lundi' => 'Lundi',
            'mardi' => 'Mardi',
            'mercredi' => 'Mercredi',
            'jeudi' => 'Jeudi',
            'vendredi' => 'Vendredi',
            'samedi' => 'Samedi',
            'dimanche' => 'Dimanche',
        ];

        return view('admin.schedule-groups', compact('groups', 'jours'));
    }

    public function store(Request $request)
    {
        $jours = ['lundi', 'mardi', 'mercredi', 'jeudi', 'vendredi', 'samedi', 'dimanche'];

        $rules = [
            'nom' => 'required|string|max:255',
            'date_debut' => 'nullable|date',
            'date_fin' => 'nullable|date|after_or_equal:date_debut',
            'marge_retard' => 'nullable|integer|min:0',
        ];

        foreach ($jours as $jour) {
            $rules["planning.$jour.actif"] = 'nullable';
            $rules["planning.$jour.heure_entree"] = 'nullable|date_format:H:i';
            $rules["planning.$jour.heure_sortie"] = 'nullable|date_format:H:i';
            $rules["planning.$jour.pause_active"] = 'nullable';
            $rules["planning.$jour.pause_debut"] = 'nullable|date_format:H:i';
            $rules["planning.$jour.pause_fin"] = 'nullable|date_format:H:i';
        }

        $request->validate($rules);

        $planning = [];

        foreach ($jours as $jour) {
            $actif = $request->boolean("planning.$jour.actif");
            $pauseActive = $request->boolean("planning.$jour.pause_active");

            $heureEntree = $request->input("planning.$jour.heure_entree");
            $heureSortie = $request->input("planning.$jour.heure_sortie");
            $pauseDebut = $request->input("planning.$jour.pause_debut");
            $pauseFin = $request->input("planning.$jour.pause_fin");

            if ($actif) {
                if (empty($heureEntree) || empty($heureSortie)) {
                    return back()
                        ->withErrors([
                            "planning.$jour" => "Les heures d'entrée et de sortie sont obligatoires pour $jour."
                        ])
                        ->withInput();
                }

                if ($heureEntree >= $heureSortie) {
                    return back()
                        ->withErrors([
                            "planning.$jour" => "L'heure de sortie doit être après l'heure d'entrée pour $jour."
                        ])
                        ->withInput();
                }

                if ($pauseActive) {
                    if (empty($pauseDebut) || empty($pauseFin)) {
                        return back()
                            ->withErrors([
                                "planning.$jour" => "Les heures de pause sont obligatoires pour $jour."
                            ])
                            ->withInput();
                    }

                    if (!($pauseDebut > $heureEntree && $pauseFin < $heureSortie && $pauseDebut < $pauseFin)) {
                        return back()
                            ->withErrors([
                                "planning.$jour" => "La pause doit être comprise entre l'entrée et la sortie pour $jour."
                            ])
                            ->withInput();
                    }
                } else {
                    $pauseDebut = null;
                    $pauseFin = null;
                }
            } else {
                $heureEntree = null;
                $heureSortie = null;
                $pauseActive = false;
                $pauseDebut = null;
                $pauseFin = null;
            }

            $planning[$jour] = [
                'actif' => $actif,
                'heure_entree' => $heureEntree,
                'heure_sortie' => $heureSortie,
                'pause_active' => $pauseActive,
                'pause_debut' => $pauseDebut,
                'pause_fin' => $pauseFin,
            ];
        }

        ScheduleGroup::create([
            'nom' => $request->nom,
            'date_debut' => $request->date_debut,
            'date_fin' => $request->date_fin,
            'heure_entree' => '00:00',
            'heure_sortie' => '00:00',
            'marge_retard' => $request->marge_retard ?? 0,
            'planning_semaine' => $planning,
            'actif' => true,
        ]);

        return redirect()->route('admin.schedule-groups')
            ->with('success', 'Groupe horaire créé avec succès');
    }

    public function destroy($id)
    {
        $group = ScheduleGroup::findOrFail($id);
        $group->delete();

        return redirect()->route('admin.schedule-groups')
            ->with('success', 'Groupe supprimé avec succès');
    }
}