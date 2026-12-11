<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Admin;

class AdminAuthController extends Controller
{
    // Mostra o formulário de login
    public function showLoginForm()
    {
        return view('auth.admin-login');
    }

    // Processa o login - VERSÃO CORRIGIDA
    public function login(Request $request)
    {
        // Valida os dados
        $credentials = $request->validate([
            'matricula' => 'required|string',
            'senha' => 'required|string',
        ]);

        // Busca o admin pela matrícula
        $admin = Admin::where('matricula', $credentials['matricula'])->first();

        // Verifica se encontrou o admin e se a senha está correta
        if ($admin && $admin->senha === $credentials['senha']) {
            // Faz login manualmente - ESSA É A PARTE IMPORTANTE
            Auth::guard('admin')->login($admin);
            $request->session()->regenerate();
            
            // Redireciona para a dashboard
            return redirect()->intended('/dashboard');
        }

        // Se falhar, volta com erro
        return back()->withErrors([
            'matricula' => 'Matrícula ou senha inválidos.',
        ])->onlyInput('matricula');
    }

    // Faz logout
    public function logout(Request $request)
    {
        Auth::guard('admin')->logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect('/admin/login');
    }
}