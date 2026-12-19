<?php
namespace App\Http\Controllers;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Validation\ValidationException;
class AuthController extends Controller {
    public function form() { return view('auth.login'); }
    public function login(Request $request) {
        $data = $request->validate([
            'email'=>['required','email'],
            'password'=>['required','string'],
        ]);
        $key = 'login:'.mb_strtolower($data['email']).'|'.$request->ip();
        if (RateLimiter::tooManyAttempts($key, 5)) {
            throw ValidationException::withMessages([
                'email'=>'Terlalu banyak percobaan. Tunggu 60 detik.'
            ]);
        }
        if (! Auth::attempt($data)) {
            RateLimiter::hit($key, 60);
            throw ValidationException::withMessages([
                'email'=>'Email atau password tidak cocok.'
            ]);
        }
        RateLimiter::clear($key);
        $request->session()->regenerate();
        return redirect()->route('dashboard');
    }
    public function logout(Request $request) {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect('/login');
    }
}