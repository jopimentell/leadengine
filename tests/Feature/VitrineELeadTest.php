<?php

namespace Tests\Feature;

use App\Models\Property;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class VitrineELeadTest extends TestCase
{
    use RefreshDatabase;

    private User $corretor;

    protected function setUp(): void
    {
        parent::setUp();
        $this->corretor = User::factory()->create(['name' => 'João Silva', 'slug' => 'joao-silva']);
    }

    private function imovel(array $attrs = []): Property
    {
        return Property::create(array_merge([
            'user_id' => $this->corretor->id,
            'title' => 'Apartamento no Centro',
            'status' => 'active',
            'price' => 300000,
            'city' => 'Caxias',
            'bedrooms' => 2,
        ], $attrs));
    }

    public function test_vitrine_mostra_apenas_imoveis_ativos(): void
    {
        $this->imovel(['title' => 'Imóvel Visível']);
        $this->imovel(['title' => 'Imóvel Vendido', 'status' => 'sold']);

        $this->get('/joao-silva')
            ->assertOk()
            ->assertSee('Imóvel Visível')
            ->assertDontSee('Imóvel Vendido');
    }

    public function test_slug_inexistente_retorna_404(): void
    {
        $this->get('/corretor-que-nao-existe')->assertNotFound();
    }

    public function test_pagina_de_detalhe_do_imovel(): void
    {
        $property = $this->imovel();

        $this->get("/joao-silva/imovel/{$property->slug}")
            ->assertOk()
            ->assertSee('Apartamento no Centro');
    }

    public function test_visitante_envia_lead_e_ele_vai_para_o_corretor(): void
    {
        $property = $this->imovel();

        $this->postJson("/joao-silva/lead/{$property->id}", [
            'name' => 'Ana Comprador',
            'phone' => '99988887777',
            'email' => 'ana@example.com',
            'has_property' => true,
            'property_details' => 'Tenho uma casa para vender.',
        ])->assertSuccessful();

        $this->assertDatabaseHas('leads', [
            'property_id' => $property->id,
            'corretor_id' => $this->corretor->id,
            'lead_name' => 'Ana Comprador',
            'has_property_to_sell' => true,
            'status' => 'new',
        ]);
        $this->assertEquals(1, $property->fresh()->lead_count);
    }

    public function test_lead_sem_nome_e_telefone_e_rejeitado(): void
    {
        $property = $this->imovel();

        $this->postJson("/joao-silva/lead/{$property->id}", ['email' => 'invalido'])
            ->assertUnprocessable()
            ->assertJsonValidationErrors(['name', 'phone', 'email']);

        $this->assertDatabaseCount('leads', 0);
    }

    public function test_corretor_ve_seus_leads_no_dashboard(): void
    {
        $property = $this->imovel();
        $this->postJson("/joao-silva/lead/{$property->id}", ['name' => 'Ana Comprador', 'phone' => '99988887777']);

        $this->actingAs($this->corretor)
            ->get(route('dashboard.leads.index'))
            ->assertOk()
            ->assertSee('Ana Comprador');
    }
}
