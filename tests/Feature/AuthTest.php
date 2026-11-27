<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AuthTest extends TestCase
{
    use RefreshDatabase;

    public function test_corretor_se_cadastra_e_recebe_slug_e_plano_essencial(): void
    {
        $response = $this->post('/register', [
            'name' => 'Maria Souza',
            'email' => 'maria@example.com',
            'phone' => '99999990000',
            'password' => 'senha-segura-123',
            'password_confirmation' => 'senha-segura-123',
        ]);

        $response->assertRedirect(route('dashboard.index'));
        $this->assertAuthenticated();

        $user = User::where('email', 'maria@example.com')->first();
        $this->assertSame('maria-souza', $user->slug);
        $this->assertSame('essencial', $user->plan_type);
    }

    public function test_slug_duplicado_recebe_sufixo(): void
    {
        User::factory()->create(['name' => 'Maria Souza', 'slug' => 'maria-souza']);

        $this->post('/register', [
            'name' => 'Maria Souza',
            'email' => 'outra@example.com',
            'phone' => '99999990001',
            'password' => 'senha-segura-123',
            'password_confirmation' => 'senha-segura-123',
        ]);

        $this->assertDatabaseHas('users', ['email' => 'outra@example.com', 'slug' => 'maria-souza-1']);
    }

    public function test_corretor_faz_login_e_vai_para_o_dashboard(): void
    {
        $user = User::factory()->create();

        $this->post('/login', ['email' => $user->email, 'password' => 'password'])
            ->assertRedirect(route('dashboard.index', absolute: false));

        $this->assertAuthenticatedAs($user);
    }

    public function test_admin_faz_login_e_vai_para_o_painel_admin(): void
    {
        $admin = User::factory()->create(['is_admin' => true]);

        $this->post('/login', ['email' => $admin->email, 'password' => 'password'])
            ->assertRedirect(route('admin.index', absolute: false));
    }

    public function test_senha_errada_nao_autentica(): void
    {
        $user = User::factory()->create();

        $this->post('/login', ['email' => $user->email, 'password' => 'errada']);

        $this->assertGuest();
    }

    public function test_logout(): void
    {
        $this->actingAs(User::factory()->create())->post('/logout')->assertRedirect('/');

        $this->assertGuest();
    }

    public function test_visitante_nao_acessa_dashboard(): void
    {
        $this->get('/dashboard')->assertRedirect('/login');
    }

    public function test_corretor_nao_acessa_painel_admin(): void
    {
        $this->actingAs(User::factory()->create())->get('/admin')->assertForbidden();
    }
}
