<?php

namespace Tests\Feature\Api;

use App\Models\Usuario;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class AuthControllerTest extends TestCase
{
    use RefreshDatabase;

    public function test_login_returns_a_token_without_exposing_password_and_authenticates_the_usuario_endpoint(): void
    {
        $usuario = $this->createUsuario();

        $response = $this->postJson('/api/login', [
            'username' => 'raul',
            'password' => 'contrasena-segura',
        ]);

        $response->assertOk()
            ->assertJsonStructure([
                'user' => ['id', 'username', 'email'],
                'token',
            ])
            ->assertJsonPath('user.username', 'raul')
            ->assertJsonMissingPath('user.password');
        $this->assertDatabaseHas('personal_access_tokens', [
            'tokenable_type' => Usuario::class,
            'tokenable_id' => $usuario->id,
        ]);

        $this->withToken($response->json('token'))
            ->getJson('/api/usuario')
            ->assertOk()
            ->assertJsonPath('username', 'raul')
            ->assertJsonMissingPath('password');
    }

    public function test_invalid_password_returns_401_without_creating_a_token(): void
    {
        $this->createUsuario();

        $this->postJson('/api/login', [
            'username' => 'raul',
            'password' => 'incorrecta',
        ])->assertUnauthorized()
            ->assertJsonPath('message', 'Las credenciales proporcionadas no son correctas.');

        $this->assertDatabaseCount('personal_access_tokens', 0);
    }

    public function test_inactive_usuario_returns_401_without_creating_a_token(): void
    {
        $this->createUsuario(['activo' => false]);

        $this->postJson('/api/login', [
            'username' => 'raul',
            'password' => 'contrasena-segura',
        ])->assertUnauthorized();

        $this->assertDatabaseCount('personal_access_tokens', 0);
    }

    public function test_login_returns_422_when_credentials_are_missing(): void
    {
        $this->postJson('/api/login')
            ->assertUnprocessable()
            ->assertJsonValidationErrors(['username', 'password']);
    }

    public function test_login_returns_429_after_five_attempts_per_username_and_ip(): void
    {
        $credentials = [
            'username' => 'usuario-inexistente',
            'password' => 'incorrecta',
        ];

        for ($attempt = 0; $attempt < 5; $attempt++) {
            $response = $this->postJson('/api/login', $credentials);
        }

        $response->assertUnauthorized();

        $this->postJson('/api/login', $credentials)->assertTooManyRequests();
    }

    public function test_usuario_endpoint_returns_401_without_a_token(): void
    {
        $this->getJson('/api/usuario')->assertUnauthorized();
    }

    public function test_logout_revokes_the_current_access_token(): void
    {
        $this->createUsuario();
        $token = $this->postJson('/api/login', [
            'username' => 'raul',
            'password' => 'contrasena-segura',
        ])->json('token');

        $this->withToken($token)
            ->postJson('/api/logout')
            ->assertOk()
            ->assertJsonPath('message', 'Logout exitoso.');
        $this->assertDatabaseCount('personal_access_tokens', 0);
    }

    /**
     * @param  array<string, mixed>  $attributes
     */
    private function createUsuario(array $attributes = []): Usuario
    {
        return Usuario::query()->create(array_merge([
            'nombre' => 'Raul',
            'apellidos' => 'Bañuls',
            'username' => 'raul',
            'email' => 'raul@example.test',
            'password' => Hash::make('contrasena-segura'),
            'activo' => true,
        ], $attributes));
    }
}
