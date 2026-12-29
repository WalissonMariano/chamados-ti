<?php

namespace Tests\Feature;

use App\Models\Group;
use App\Models\Setting;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class LoginSettingsTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->withoutVite();
    }

    // Em desenvolvimento o login renderiza as credenciais padrão
    public function test_login_em_desenvolvimento_exibe_credenciais_padrao(): void
    {
        $resposta = $this->get(route('login'));

        $resposta->assertOk();
        $resposta->assertSee('Acesso de demonstração', false);
        $resposta->assertSee('admin@admin.com', false);
        $resposta->assertSee('value="admin"', false);
    }

    // Em produção o login não renderiza e-mail nem senha padrão
    public function test_login_em_producao_nao_renderiza_credenciais_padrao(): void
    {
        Setting::current()->update(['is_production' => true]);

        $resposta = $this->get(route('login'));

        $resposta->assertOk();
        $resposta->assertDontSee('Acesso de demonstração', false);
        $resposta->assertDontSee('admin@admin.com', false);
        $resposta->assertDontSee('value="admin"', false);
        $resposta->assertDontSee('login-demo', false);
    }

    // A sexta tentativa de login no mesmo minuto é bloqueada
    public function test_sexto_post_de_login_retorna_429(): void
    {
        for ($tentativa = 1; $tentativa <= 5; $tentativa++) {
            $this->from(route('login'))->post(route('login'), [
                'email' => 'admin@admin.com',
                'password' => 'senha-errada',
            ]);
        }

        $resposta = $this->from(route('login'))->post(route('login'), [
            'email' => 'admin@admin.com',
            'password' => 'senha-errada',
        ]);

        $resposta->assertStatus(429);
        $resposta->assertSee('Muitas tentativas de login. Aguarde um minuto e tente novamente.', false);
        $this->assertGuest();
    }

    // Usuário que não é ADMIN não acessa as configurações
    public function test_usuario_nao_admin_recebe_403_em_configuracoes(): void
    {
        $usuario = User::factory()->create();

        $this->actingAs($usuario)
            ->get(route('settings.edit'))
            ->assertForbidden();

        $this->actingAs($usuario)
            ->put(route('settings.update'), ['is_production' => true])
            ->assertForbidden();
    }

    // ADMIN consegue alterar o flag de produção
    public function test_admin_atualiza_flag_de_producao(): void
    {
        $grupoAdminId = Group::query()->where('code', 'ADMIN')->value('id');
        $admin = User::factory()->create(['group_id' => $grupoAdminId]);

        $resposta = $this->actingAs($admin)->put(route('settings.update'), [
            'is_production' => '1',
        ]);

        $resposta->assertRedirect(route('settings.edit'));
        $this->assertTrue(Setting::current()->fresh()->is_production);
    }
}
