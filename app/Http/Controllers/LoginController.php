<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class LoginController extends Controller
{
    // Affiche le formulaire de connexion
    public function showLoginForm()
    {
        return view('Auth.login');
    }

    // Affiche le formulaire d'inscription pour étudiant
    public function showRegisterForm()
    {
        return view('Auth.register');
    }

    // Enregistre un nouvel étudiant
    public function register(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'phone' => 'required|string|unique:users,phone',
            'code' => 'required|string|min:4|confirmed',
        ]);

        $user = User::create([
            'name' => $request->name,
            'phone' => $request->phone,
            'code' => Hash::make($request->code),
            'role' => 'etudiant',
            'profile' => 'default.png',
        ]);

        Auth::login($user);

        return redirect()->route('etudiant.dashboard');
    }

    // Authentifie un utilisateur selon le rôle
    public function login(Request $request)
    {
        $credentials = $request->validate([
            'phone' => 'required|string',
            'code' => 'required|string',
        ]);

        $user = User::where('phone', $credentials['phone'])->first();

        if ($user && Hash::check($credentials['code'], $user->code)) {
            Auth::login($user);

            return match ($user->role) {
                'admin' => redirect()->route('admin.dashboard'),
                'professeur' => redirect()->route('professeur.dashboard'),
                'etudiant' => redirect()->route('etudiant.dashboard'),
                default => redirect('/'),
            };
        }

        return back()->withErrors(['phone' => 'Identifiants incorrects.']);
    }

    // Déconnexion
    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect('/login');
    }
}

