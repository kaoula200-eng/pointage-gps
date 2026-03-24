<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Employee;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\View\View;

class RegisteredUserController extends Controller
{
    public function create(): View
    {
        return view('auth.register');
    }

    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'lowercase', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'confirmed', 'min:8'],
        ]);

        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),

            // Toujours employé en inscription publique
            'role' => 'employe',

            // Toujours en attente de validation admin
            'is_approved' => false,
        ]);

        Employee::create([
            'user_id' => $user->id,
            'matricule' => 'EMP' . str_pad((string)$user->id, 3, '0', STR_PAD_LEFT),
            'poste' => 'Employé',
            'departement' => 'Général',
            'date_embauche' => now(),
        ]);

        event(new Registered($user));

        return redirect('/login')->with('status', 'Inscription envoyée. Votre compte doit être validé par l’administrateur.');
    }
}