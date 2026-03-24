<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Laravel\Socialite\Facades\Socialite;

class GoogleController extends Controller
{
    public function redirect()
    {
        return Socialite::driver('google')->stateless()->redirect();
    }

    public function callback()
    {
        if (request()->has('error')) {
            return response()->json([
                'google_error' => request('error'),
                'description' => request('error_description'),
                'full_query' => request()->query(),
            ]);
        }

        if (!request()->has('code')) {
            return response()->json([
                'message' => 'Aucun code Google reçu',
                'full_query' => request()->query(),
            ]);
        }

        try {
            $googleUser = Socialite::driver('google')->stateless()->user();

            $user = User::updateOrCreate(
                ['email' => $googleUser->getEmail()],
                [
                    'name' => $googleUser->getName() ?: 'Utilisateur Google',
                    'google_id' => $googleUser->getId(),
                    'email_verified_at' => now(),
                    'password' => bcrypt(uniqid()),
                ]
            );

            Auth::login($user);

            return redirect()->route('pointage');
        } catch (\Throwable $e) {
            return response()->json([
                'message' => $e->getMessage(),
                'class' => get_class($e),
                'full_query' => request()->query(),
            ]);
        }
    }
}