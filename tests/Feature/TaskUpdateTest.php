<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\History;
use App\Models\Project;
use App\Models\Task;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TaskUpdateTest extends TestCase
{
    use RefreshDatabase;

    // Atualiza o título de uma tarefa aberta e registra o histórico
    public function test_usuario_atualiza_titulo_da_tarefa_aberta(): void
    {
        $usuario = User::factory()->create();
        $projeto = Project::factory()->create();
        $categoria = Category::factory()->create();
        $usuario->projects()->attach($projeto);

        $tarefa = Task::factory()->create([
            'project_id' => $projeto->id,
            'category_id' => $categoria->id,
            'reporter_id' => $usuario->id,
            'status' => 'open',
            'title' => 'Título antigo',
        ]);

        $resposta = $this->actingAs($usuario)->put(route('tasks.update', $tarefa), [
            'project_id' => $projeto->id,
            'category_id' => $categoria->id,
            'title' => 'Título novo',
            'description' => $tarefa->description,
            'severity' => $tarefa->severity,
            'visibility' => $tarefa->visibility,
        ]);

        $resposta->assertRedirect(route('tasks.index'));
        $resposta->assertSessionHas('success', 'Tarefa atualizada com sucesso.');

        $this->assertDatabaseHas('tasks', [
            'id' => $tarefa->id,
            'title' => 'Título novo',
            'status' => 'open',
        ]);

        $this->assertDatabaseHas('histories', [
            'user_id' => $usuario->id,
            'auditable_type' => $tarefa->getMorphClass(),
            'auditable_id' => $tarefa->id,
            'action' => History::ACTION_UPDATED,
        ]);
    }
}
