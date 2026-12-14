<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;

class AuthController extends Controller
{
    /**
     * Показать форму входа
     */
    public function showLogin()
    {
        return view('auth.login');
    }

    /**
     * Обработка входа
     */
    public function login(Request $request)
    {
        $validated = $request->validate([
            'email'    => 'required|email',
            'password' => 'required|string',
        ]);

        if (Auth::attempt($validated, $request->boolean('remember'))) {
            $request->session()->regenerate();
            return redirect()->intended($this->redirectToDashboard());
        }

        return back()->withErrors([
            'email' => 'Неверный email или пароль.',
        ])->onlyInput('email');
    }

    /**
     * Показать форму регистрации
     */
    public function showRegister()
    {
        return view('auth.register');
    }

    /**
     * Обработка регистрации
     */
    public function register(Request $request)
    {
        $validated = $request->validate([
            'name'     => 'required|string|max:100',
            'email'    => 'required|email|unique:users,email',
            'password' => ['required', 'string', 'min:6', 'confirmed'],
            'role'     => 'required|in:client,author',
            'city'     => 'nullable|string|max:100',
        ]);

        $user = User::create([
            'name'              => $validated['name'],
            'email'             => $validated['email'],
            'password'          => Hash::make($validated['password']),
            'role'              => $validated['role'],
            'city'              => $validated['city'] ?? 'Москва',
            'email_verified_at' => now(),
        ]);

        Auth::login($user);

        return redirect()->route('dashboard');
    }

    /**
     * Выход
     */
    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route('home');
    }

    /**
     * Редирект в личный кабинет по роли
     */
    private function redirectToDashboard(): string
    {
        return match (Auth::user()->role) {
            'admin'   => route('admin.dashboard'),
            'manager' => route('manager.dashboard'),
            'author'  => route('author.dashboard'),
            default   => route('client.dashboard'),
        };
    }

    /**
     * Клиент хочет стать автором — меняем роль
     */
    public function switchToAuthor(Request $request)
    {
        $user = $request->user();
        $user->update(['role' => 'author']);

        return redirect()->route('author.dashboard')
            ->with('success', 'Поздравляем! Теперь вы автор. Заполните профиль и портфолио.');
    }
}