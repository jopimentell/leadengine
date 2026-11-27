<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

/**
 * Perfil e conta do corretor (Configurações do painel).
 * Substitui os testes do Breeze para /profile, rota que o Larnex não usa.
 */
class ProfileTest extends TestCase
{
    use RefreshDatabase;

    public function test_pagina_de_perfil_abre(): void
    {
        $this->actingAs(User::factory()->create())
            ->get(route('dashboard.settings.profile'))
            ->assertOk();
    }

    public function test_corretor_atualiza_perfil_e_slug_da_vitrine(): void
    {
        $user = User::factory()->create(['slug' => 'antigo']);

        $this->actingAs($user)
            ->put(route('dashboard.settings.profile.update'), [
                'name' => 'João Silva',
                'email' => 'joao@example.com',
                'phone' => '99988887777',
                'city' => 'Caxias',
                'slug' => 'joao-silva',
                'creci' => 'MA 12345',
            ])
            ->assertSessionHasNoErrors()
            ->assertRedirect();

        $user->refresh();
        $this->assertSame('João Silva', $user->name);
        $this->assertSame('joao-silva', $user->slug);
        $this->assertSame('Caxias', $user->city);
        $this->get('/joao-silva')->assertOk();
    }

    public function test_slug_de_outro_corretor_e_recusado(): void
    {
        User::factory()->create(['slug' => 'joao-silva']);
        $user = User::factory()->create();

        $this->actingAs($user)
            ->put(route('dashboard.settings.profile.update'), [
                'name' => $user->name,
                'email' => $user->email,
                'phone' => $user->phone,
                'slug' => 'joao-silva',
            ])
            ->assertSessionHasErrors(['slug' => 'Este slug já está em uso. Escolha outro.']);
    }

    public function test_corretor_troca_a_senha(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)
            ->put(route('dashboard.settings.account.password'), [
                'current_password' => 'password',
                'new_password' => 'nova-senha-123',
                'new_password_confirmation' => 'nova-senha-123',
            ])
            ->assertSessionHasNoErrors();

        $this->assertTrue(Hash::check('nova-senha-123', $user->fresh()->password));
    }

    public function test_senha_atual_errada_nao_troca(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)
            ->put(route('dashboard.settings.account.password'), [
                'current_password' => 'errada',
                'new_password' => 'nova-senha-123',
                'new_password_confirmation' => 'nova-senha-123',
            ])
            ->assertSessionHasErrors('current_password');

        $this->assertTrue(Hash::check('password', $user->fresh()->password));
    }
}
