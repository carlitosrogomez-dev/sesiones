<?php

namespace Tests\Feature;

use App\Models\Token;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class AuthSessionTest extends TestCase
{
    use RefreshDatabase;

    public function test_header_shows_login_and_register_buttons_when_no_token_in_session(): void
    {
        $response = $this->get(route('home'));

        $response->assertOk();
        $response->assertSee('Iniciar sesión');
        $response->assertSee('Crear cuenta');
        $response->assertDontSee('Hola,');
        $response->assertDontSee('Cerrar sesión');
    }

    public function test_login_page_displays_login_form(): void
    {
        $response = $this->get(route('login'));

        $response->assertOk();
        $response->assertSee('Iniciar sesión');
        $response->assertSee('Correo electrónico');
        $response->assertSee('Contraseña');
        $response->assertSee('name="email"', false);
        $response->assertSee('name="password"', false);
    }

    public function test_login_creates_token_and_stores_token_and_name_in_session(): void
    {
        $user = User::factory()->create([
            'name' => 'Carlos',
            'email' => 'carlos@example.com',
            'password' => Hash::make('secret123'),
        ]);

        $response = $this->post(route('login.submit'), [
            'email' => 'carlos@example.com',
            'password' => 'secret123',
        ]);

        $response->assertRedirect(route('home'));
        $response->assertSessionHas('token');
        $response->assertSessionHas('name', 'Carlos');

        $token = session('token');
        $this->assertNotEmpty($token);
        $this->assertDatabaseHas('tokens', [
            'user_id' => $user->id,
            'token' => $token,
        ]);

        $homeResponse = $this->get(route('home'));
        $homeResponse->assertOk();
        $homeResponse->assertSee('Hola, Carlos');
        $homeResponse->assertSee('Cerrar sesión');
        $homeResponse->assertDontSee('>Iniciar sesión<', false);
        $homeResponse->assertDontSee('>Crear cuenta<', false);
    }

    public function test_login_fails_with_invalid_password(): void
    {
        User::factory()->create([
            'name' => 'Carlos',
            'email' => 'carlos@example.com',
            'password' => Hash::make('secret123'),
        ]);

        $response = $this->from(route('login'))->post(route('login.submit'), [
            'email' => 'carlos@example.com',
            'password' => 'wrong-password',
        ]);

        $response->assertRedirect(route('login'));
        $response->assertSessionHasErrors('email');
        $response->assertSessionMissing('token');
        $response->assertSessionMissing('name');
    }

    public function test_logout_invalidates_session_regenerates_token_and_redirects_to_login(): void
    {
        $user = User::factory()->create([
            'name' => 'Carlos',
            'email' => 'carlos@example.com',
            'password' => Hash::make('secret123'),
        ]);

        $this->post(route('login.submit'), [
            'email' => 'carlos@example.com',
            'password' => 'secret123',
        ]);

        $csrfBefore = session()->token();
        $sessionToken = session('token');

        $response = $this->post(route('logout'));

        $response->assertRedirect(route('login'));
        $this->assertNull(session('token'));
        $this->assertNull(session('name'));
        $this->assertNotSame($csrfBefore, session()->token());
        $this->assertDatabaseMissing('tokens', [
            'user_id' => $user->id,
            'token' => $sessionToken,
        ]);

        $loginResponse = $this->get(route('login'));
        $loginResponse->assertSee('Iniciar sesión');
        $loginResponse->assertSee('Crear cuenta');
        $loginResponse->assertDontSee('Hola, Carlos');
    }

    public function test_register_creates_user_and_starts_session_with_token(): void
    {
        $response = $this->post(route('register.submit'), [
            'name' => 'Ana',
            'email' => 'ana@example.com',
            'password' => 'password123',
            'password_confirmation' => 'password123',
        ]);

        $response->assertRedirect(route('home'));
        $response->assertSessionHas('token');
        $response->assertSessionHas('name', 'Ana');

        $this->assertDatabaseHas('users', [
            'name' => 'Ana',
            'email' => 'ana@example.com',
        ]);
        $this->assertSame(1, Token::count());
    }
}
