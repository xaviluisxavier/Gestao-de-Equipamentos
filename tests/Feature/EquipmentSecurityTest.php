<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class EquipmentSecurityTest extends TestCase
{
    use RefreshDatabase;

    public function test_utilizador_comum_nao_pode_aceder_a_criacao_de_equipamentos()
    {
        $user = User::factory()->create(['is_admin' => false]);

        $response = $this->actingAs($user)->get('/equipments/create');

        $response->assertStatus(403);
    }

    public function test_administrador_pode_aceder_a_criacao_de_equipamentos()
    {
        $admin = User::factory()->create(['is_admin' => true]);

        $response = $this->actingAs($admin)->get('/equipments/create');

        $response->assertStatus(200);
    }

    public function test_visitante_e_redirecionado_para_login_ao_tentar_criar_equipamento()
    {
        $response = $this->get('/equipments/create');

        $response->assertRedirect('/login');
    }

    public function test_admin_consegue_criar_equipamento_na_base_de_dados()
    {
        $admin = User::factory()->create(['is_admin' => true]);

        $response = $this->actingAs($admin)->post('/equipments', [
            'nome' => 'Câmera Canon',
            'descricao' => 'Câmera DSLR 4K',
            'estado' => 'disponivel'
        ]);

        $response->assertSessionHasNoErrors();

        $this->assertDatabaseHas('equipment', [
            'nome' => 'Câmera Canon',
            'descricao' => 'Câmera DSLR 4K',
            'estado' => 'disponivel'
        ]);
    }
}
