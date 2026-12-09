<?php

namespace Tests\Feature;

use App\Mail\CodigoVerificacionMail;
use App\Models\Codigo2fa;
use App\Models\Usuario;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

/**
 * Pruebas del acceso al sistema: páginas públicas, rutas protegidas y login con 2FA.
 * (La app usa /login y /admin/dashboard; las rutas /entrar y /dashboard del ejemplo del documento no existen.)
 */
class AutenticacionTest extends TestCase
{
    use RefreshDatabase;

    public function test_pagina_de_login_responde_correctamente(): void
    {
        $this->get('/login')->assertStatus(200);
    }

    public function test_pagina_principal_redirige_al_login_si_no_hay_sesion(): void
    {
        $this->get('/')->assertRedirect('/login');
    }

    public function test_dashboard_requiere_autenticacion(): void
    {
        $this->get('/admin/dashboard')->assertRedirect('/login');
    }

    public function test_login_con_usuario_inexistente_muestra_error(): void
    {
        $response = $this->post('/login', [
            'username' => 'correo_incorrecto',
            'password' => 'incorrecto',
        ]);

        $response->assertSessionHasErrors('username');
        $this->assertGuest();
    }

    public function test_login_con_password_incorrecto_muestra_error(): void
    {
        Usuario::factory()->create(['username' => 'cliente_prueba']);

        $response = $this->post('/login', [
            'username' => 'cliente_prueba',
            'password' => 'incorrecto',
        ]);

        $response->assertSessionHasErrors('username');
        $this->assertGuest();
    }

    public function test_login_correcto_genera_y_envia_codigo_2fa(): void
    {
        Mail::fake();
        $usuario = Usuario::factory()->administrador()->create(['username' => 'admin_prueba']);

        $response = $this->post('/login', [
            'username' => 'admin_prueba',
            'password' => 'Password123',
        ]);

        $response->assertRedirect(route('2fa.form'));
        $response->assertSessionHas('2fa_usuario_id', $usuario->id);
        $this->assertGuest(); // todavía no está autenticado: falta el código
        $this->assertDatabaseHas('codigos_2fa', ['usuario_id' => $usuario->id, 'usado' => false]);
        Mail::assertSent(CodigoVerificacionMail::class, fn ($mail) => $mail->hasTo($usuario->email));
    }

    public function test_codigo_2fa_correcto_inicia_sesion(): void
    {
        $usuario = Usuario::factory()->create();
        $codigo = Codigo2fa::generar($usuario);

        $response = $this->withSession(['2fa_usuario_id' => $usuario->id])
            ->post('/verificar', ['codigo' => $codigo->codigo]);

        $response->assertRedirect(route('productos.index'));
        $this->assertAuthenticatedAs($usuario);
    }

    public function test_codigo_2fa_incorrecto_muestra_error(): void
    {
        $usuario = Usuario::factory()->create();
        Codigo2fa::create([
            'usuario_id' => $usuario->id,
            'codigo' => '123456',
            'expira_en' => now()->addMinutes(5),
        ]);

        $response = $this->withSession(['2fa_usuario_id' => $usuario->id])
            ->post('/verificar', ['codigo' => '654321']);

        $response->assertSessionHasErrors('codigo');
        $this->assertGuest();
    }

    public function test_codigo_2fa_expirado_es_rechazado(): void
    {
        $usuario = Usuario::factory()->create();
        Codigo2fa::create([
            'usuario_id' => $usuario->id,
            'codigo' => '123456',
            'expira_en' => now()->subMinute(),
        ]);

        $response = $this->withSession(['2fa_usuario_id' => $usuario->id])
            ->post('/verificar', ['codigo' => '123456']);

        $response->assertSessionHasErrors('codigo');
        $this->assertGuest();
    }
}
