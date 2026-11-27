<?php

namespace Tests\Feature;

use App\Models\Property;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class PropertyCrudTest extends TestCase
{
    use RefreshDatabase;

    private function dadosImovel(array $extra = []): array
    {
        return array_merge([
            'title' => 'Casa com piscina no Centro',
            'description' => 'Casa ampla, perto de tudo.',
            'status' => 'active',
            'price' => 450000,
            'price_rent' => 2500,
            'street' => 'Rua Aarão Reis, 100',
            'neighborhood' => 'Centro',
            'city' => 'Caxias',
            'state' => 'ma',
            'latitude' => '-4.8590',
            'longitude' => '-43.3560',
            'bedrooms' => 3,
            'bathrooms' => 2,
            'area_sqmt' => 180,
        ], $extra);
    }

    private function imagem(string $nome = 'foto.jpg', string $mime = 'image/jpeg'): UploadedFile
    {
        return UploadedFile::fake()->create($nome, 200, $mime);
    }

    public function test_cadastro_salva_todos_os_campos_e_as_imagens(): void
    {
        Storage::fake('public');
        $user = User::factory()->create();

        $this->actingAs($user)
            ->post(route('dashboard.properties.store'), $this->dadosImovel([
                'images' => [$this->imagem('a.jpg'), $this->imagem('b.png', 'image/png')],
            ]))
            ->assertRedirect(route('dashboard.properties.index'))
            ->assertSessionHasNoErrors();

        $property = Property::first();
        $this->assertSame($user->id, $property->user_id);
        $this->assertSame('Caxias', $property->city);
        $this->assertSame('MA', $property->state);
        $this->assertSame('Centro', $property->neighborhood);
        $this->assertEquals(3, $property->bedrooms);
        $this->assertEquals(2, $property->bathrooms);
        $this->assertEquals(180, $property->area_sqmt);
        $this->assertEquals(2500, $property->price_rent);
        $this->assertCount(2, $property->images);
    }

    public function test_edicao_atualiza_todos_os_campos(): void
    {
        $user = User::factory()->create();
        $this->actingAs($user)->post(route('dashboard.properties.store'), $this->dadosImovel());
        $property = Property::first();

        $this->actingAs($user)
            ->put(route('dashboard.properties.update', $property), $this->dadosImovel([
                'title' => 'Casa reformada',
                'city' => 'Timon',
                'bedrooms' => 4,
                'status' => 'sold',
            ]))
            ->assertSessionHasNoErrors();

        $property->refresh();
        $this->assertSame('Casa reformada', $property->title);
        $this->assertSame('Timon', $property->city);
        $this->assertEquals(4, $property->bedrooms);
        $this->assertSame('sold', $property->status);
    }

    public function test_rejeita_arquivo_que_nao_e_imagem(): void
    {
        Storage::fake('public');

        $this->actingAs(User::factory()->create())
            ->post(route('dashboard.properties.store'), $this->dadosImovel([
                'images' => [UploadedFile::fake()->create('shell.php', 10, 'application/x-php')],
            ]))
            ->assertSessionHasErrors('images.0');

        $this->assertSame(0, Property::count());
    }

    public function test_rejeita_mais_de_cinco_imagens(): void
    {
        Storage::fake('public');
        $imagens = array_map(fn ($i) => $this->imagem("f{$i}.jpg"), range(1, 6));

        $this->actingAs(User::factory()->create())
            ->post(route('dashboard.properties.store'), $this->dadosImovel(['images' => $imagens]))
            ->assertSessionHasErrors('images');
    }

    public function test_titulo_e_status_sao_obrigatorios(): void
    {
        $this->actingAs(User::factory()->create())
            ->post(route('dashboard.properties.store'), $this->dadosImovel(['title' => '', 'status' => 'xyz']))
            ->assertSessionHasErrors(['title', 'status']);
    }

    public function test_corretor_nao_edita_nem_exclui_imovel_de_outro(): void
    {
        $dono = User::factory()->create();
        $this->actingAs($dono)->post(route('dashboard.properties.store'), $this->dadosImovel());
        $property = Property::first();

        $intruso = User::factory()->create();

        $this->actingAs($intruso)->get(route('dashboard.properties.edit', $property))->assertForbidden();
        $this->actingAs($intruso)
            ->put(route('dashboard.properties.update', $property), $this->dadosImovel(['title' => 'Hackeado']))
            ->assertForbidden();
        $this->actingAs($intruso)->delete(route('dashboard.properties.destroy', $property))->assertForbidden();

        $this->assertSame('Casa com piscina no Centro', $property->fresh()->title);
    }

    public function test_aceita_formatos_brasileiros_e_zero_a_esquerda(): void
    {
        $this->actingAs(User::factory()->create())
            ->post(route('dashboard.properties.store'), $this->dadosImovel([
                'price' => 'R$ 450.000,00',
                'price_rent' => '2.500,50',
                'area_sqmt' => '120,5',
                'bedrooms' => '02',
                'bathrooms' => '01',
                'latitude' => '-4,8590',
                'longitude' => '-43,3560',
            ]))
            ->assertSessionHasNoErrors();

        $p = Property::first();
        $this->assertEquals(450000, $p->price);
        $this->assertEquals(2500.5, $p->price_rent);
        $this->assertEquals(120.5, $p->area_sqmt);
        $this->assertEquals(2, $p->bedrooms);
        $this->assertEquals(1, $p->bathrooms);
        $this->assertEquals(-4.859, (float) $p->latitude);
        $this->assertEquals(-43.356, (float) $p->longitude);
    }

    public function test_coordenadas_coladas_juntas_no_campo_latitude(): void
    {
        $this->actingAs(User::factory()->create())
            ->post(route('dashboard.properties.store'), $this->dadosImovel([
                'latitude' => '-4.8590, -43.3560',
                'longitude' => '',
            ]))
            ->assertSessionHasNoErrors();

        $p = Property::first();
        $this->assertEquals(-4.859, (float) $p->latitude);
        $this->assertEquals(-43.356, (float) $p->longitude);
    }

    public function test_mensagens_de_erro_em_portugues(): void
    {
        $this->actingAs(User::factory()->create())
            ->post(route('dashboard.properties.store'), $this->dadosImovel(['title' => '', 'latitude' => '4859']))
            ->assertSessionHasErrors([
                'title' => 'O campo título é obrigatório.',
                'latitude' => 'A latitude deve estar entre -90 e 90 (ex.: -4.8590). Use ponto ou vírgula para as casas decimais.',
            ]);
    }

    public function test_formulario_de_cadastro_abre(): void
    {
        $this->actingAs(User::factory()->create())
            ->get(route('dashboard.properties.create'))
            ->assertOk()
            ->assertSee('id="photo-input"', false)
            ->assertSee('data-mask="money"', false);
    }

    public function test_corretor_remove_foto_do_proprio_imovel_e_nao_de_outro(): void
    {
        Storage::fake('public');
        $dono = User::factory()->create();
        $this->actingAs($dono)->post(route('dashboard.properties.store'), $this->dadosImovel([
            'images' => [$this->imagem('a.jpg')],
        ]));
        $property = Property::first();
        $image = $property->images()->first();

        $this->actingAs(User::factory()->create())
            ->deleteJson(route('dashboard.properties.images.destroy', [$property, $image]))
            ->assertForbidden();

        $this->actingAs($dono)
            ->get(route('dashboard.properties.edit', $property))
            ->assertOk()
            ->assertSee('Fotos cadastradas');

        $this->actingAs($dono)
            ->deleteJson(route('dashboard.properties.images.destroy', [$property, $image]))
            ->assertOk();

        $this->assertSame(0, $property->images()->count());
    }

    public function test_respeita_limite_de_imoveis_do_plano(): void
    {
        $user = User::factory()->create(['plan_type' => 'essencial']);
        Property::insert(collect(range(1, $user->getMaxPropertiesAllowed()))->map(fn ($i) => [
            'id' => (string) \Illuminate\Support\Str::uuid(),
            'user_id' => $user->id,
            'slug' => "imovel-{$i}",
            'title' => "Imóvel {$i}",
            'created_at' => now(),
            'updated_at' => now(),
        ])->all());

        $this->actingAs($user)
            ->post(route('dashboard.properties.store'), $this->dadosImovel())
            ->assertSessionHasErrors('plan');
    }
}
