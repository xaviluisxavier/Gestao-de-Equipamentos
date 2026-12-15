<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    // Mostrar formulário de Login
    public function showLoginForm()
    {
        return view('auth.login');
    }

    // Processar o Login
    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ]);

        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();

            // Se for admin, vai para a dashboard. Se for cliente, vai para o catálogo
            if (auth()->user()->is_admin) {
                return redirect()->intended('/dashboard');
            }
            return redirect()->route('equipments.index');
        }

        return back()->withErrors([
            'email' => 'As credenciais não coincidem com os nossos registos.',
        ])->onlyInput('email');
    }

    // Mostrar formulário de Registo
    public function showRegistrationForm()
    {
        return view('auth.register');
    }

    // Processar o Registo
    public function register(Request $request)
    {
        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ], [
            'email.unique' => 'Este email já está registado na plataforma.',
            'password.confirmed' => 'A confirmação da palavra-passe não coincide.',
            'required' => 'O campo :attribute é obrigatório.',
        ]);

        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'is_admin' => false,
        ]);

        Auth::login($user);

        return redirect()->route('home')->with('success', 'Conta criada com sucesso!');
    }

    // Processar o Logout
    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/');
    }
}
