<?php

namespace App\Http\Controllers;

use App\Models\Token;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Illuminate\View\View;

class AuthController extends Controller
{
    /**
     * Muestra la página con el formulario de inicio de sesión.
     */
    public function showLogin(): View
    {
        return view('auth.login');
    }

    /**
     * Inicia sesión comprobando credenciales, generando un token y guardándolo en la sesión.
     */
    public function login(Request $request): RedirectResponse
    {
        $credentials = $request->validate([
            'email' => ['required', 'email', 'max:255'],
            'password' => ['required', 'string'],
        ]);

        $user = User::where('email', $credentials['email'])->first();

        if (! $user || ! Hash::check($credentials['password'], $user->password)) {
            return back()
                ->withErrors(['email' => 'Las credenciales introducidas no son correctas.'])
                ->onlyInput('email');
        }

        $this->startUserSession($request, $user);

        return redirect()->route('home');
    }

    /**
     * Muestra la página con el formulario de registro.
     */
    public function showRegister(): View
    {
        return view('auth.register');
    }

    /**
     * Crea una nueva cuenta de usuario e inicia su sesión con token.
     */
    public function register(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ]);

        $user = User::create([
            'name' => $data['name'],
            'email' => $data['email'],
            'password' => Hash::make($data['password']),
        ]);

        $this->startUserSession($request, $user);

        return redirect()->route('home');
    }

    /**
     * Cierra la sesión actual, invalida la sesión y redirige a la página de login.
     */
    public function logout(Request $request): RedirectResponse
    {
        $token = $request->session()->get('token');
        if (is_string($token) && $token !== '') {
            Token::where('token', $token)->delete();
        }

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }

    /**
     * Genera un token único para el usuario y guarda token y nombre en la sesión.
     */
    private function startUserSession(Request $request, User $user): void
    {
        Token::where('user_id', $user->id)->delete();

        $token = hash('sha256', Str::random(64));

        Token::create([
            'user_id' => $user->id,
            'token' => $token,
        ]);

        $request->session()->regenerate();
        session(['token' => $token, 'name' => $user->name]);
    }
}
