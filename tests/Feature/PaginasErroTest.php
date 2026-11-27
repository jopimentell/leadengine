<?php

namespace Tests\Feature;

use App\Models\Property;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PaginasErroTest extends TestCase
{
    use RefreshDatabase;

    private User $corretor;

    protected function setUp(): void
    {
        parent::setUp();
        $this->corretor = User::factory()->create([
            'name' => 'João Silva',
            'slug' => 'joao-silva',
            'phone' => '5599988887777',
        ]);
    }

    public function test_404_do_sistema_para_endereco_desconhecido(): void
    {
        $this->get('/pagina-que-nao-existe')
            ->assertNotFound()
            ->assertSee('Página não encontrada')
            ->assertSee('Ir para o início')
            ->assertDontSee('João Silva');
    }

    public function test_404_do_sistema_para_rota_aninhada_sem_corretor(): void
    {
        $this->get('/corretor-inexistente/imovel/qualquer')
            ->assertNotFound()
            ->assertSee('Ir para o início');
    }

    public function test_404_do_corretor_para_imovel_inexistente_com_sugestoes(): void
    {
        Property::create([
            'user_id' => $this->corretor->id,
            'title' => 'Casa disponível no Centro',
            'status' => 'active',
            'price' => 300000,
            'city' => 'Caxias',
        ]);
        Property::create([
            'user_id' => $this->corretor->id,
            'title' => 'Casa já vendida',
            'status' => 'sold',
        ]);

        $this->get('/joao-silva/imovel/imovel-que-nao-existe')
            ->assertNotFound()
            ->assertSee('Este imóvel não está mais disponível')
            ->assertSee('João Silva')
            ->assertSee('Casa disponível no Centro')
            ->assertDontSee('Casa já vendida')
            ->assertSee('wa.me/5599988887777', false)
            ->assertSee('Ver todos os imóveis');
    }

    public function test_404_do_corretor_para_pagina_inexistente_dentro_do_site_dele(): void
    {
        $this->get('/joao-silva/pagina-maluca')
            ->assertNotFound()
            ->assertSee('Página não encontrada')
            ->assertSee('O endereço que você acessou não existe no site de João Silva');
    }

    public function test_404_do_corretor_sem_imoveis_nao_quebra(): void
    {
        $this->get('/joao-silva/imovel/nada')
            ->assertNotFound()
            ->assertSee('Este imóvel não está mais disponível')
            ->assertDontSee('Você também pode gostar');
    }

    public function test_404_funciona_logado(): void
    {
        $this->actingAs($this->corretor)
            ->get('/pagina-que-nao-existe')
            ->assertNotFound()
            ->assertSee('Página não encontrada');
    }
}
