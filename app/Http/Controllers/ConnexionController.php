<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ConnexionController extends Controller
{
    public function create()
    {
        return view('auth.connexion');
    }

    public function store(Request $request)
    {
        $identifiants = $request->only('email', 'password');

        if (Auth::attempt($identifiants)) {
            $request->session()->regenerate();

            return redirect()->route('dashboard');

        }

        return back()->with('erreur', 'Email ou mot de passe incorrect.');
    }

    public function destroy(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/connexion');
    }
}
