<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    public function create()
    {
        return view("auth.create");
    }

    public function store(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required'
        ]);

        $credentials = $request->only('email', 'password');
        $remember = $request->filled('remember');

        if (Auth::attempt($credentials, $remember)) {
            // Dzięki intended (w tym wypadku) po zalogowaniu użytkownik zostanie przekierowany do strony na której kliknął logowanie.
            return redirect()->intended('/');
        } else {
            return redirect()->back()
                ->with('error', 'Invalid credentials');
        }
    }
    
    public function destroy()
    {
        Auth::logout();

        // Usuwamy wszsytkie informacje z sesji użytkownika.
        request()->session()->invalidate();

        // linia ta odpowiada za regenerowanie tokenu sesji, co jest jednym ze środków bezpieczeństwa w celu ochrony aplikacji przed atakami CSRF.
        request()->session()->regenerateToken();

        return redirect('/');
    }
}
