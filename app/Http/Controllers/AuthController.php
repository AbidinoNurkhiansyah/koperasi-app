<?php

namespace App\Http\Controllers;

use App\Http\Requests\Auth\LoginRequest;
use App\Http\Requests\Auth\RegisterRequest;
use App\Services\AuthService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    protected $authService;

    public function __construct(AuthService $authService)
    {
        $this->authService = $authService;
    }

    public function showLoginForm()
    {
        if (Auth::check()) {
            return redirect()->route('dashboard');
        }
        return view('auth.login');
    }

    public function login(LoginRequest $request)
    {
        $result = $this->authService->authenticate($request->username, $request->password);

        if (!$result['success']) {
            return redirect()->route('login')->with('swal_error', $result['message']);
        }

        Auth::login($result['user'], $request->filled('remember'));

        return redirect()->route('dashboard')
            ->with('swal_success', 'Selamat datang, ' . $result['user']->username . '!');
    }

    public function showRegisterForm()
    {
        return view('auth.register');
    }

    public function register(RegisterRequest $request)
    {
        $this->authService->registerUser($request->validated());

        return redirect()->route('login')
            ->with('swal_success', 'Registrasi berhasil! Silakan login.');
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login')->with('swal_success', 'Anda telah logout.');
    }
}
