<?php

namespace App\Http\Controllers;

use App\Models\Task;
use Illuminate\Http\Request;
use Illuminate\View\View;

class BoardController extends Controller
{
    //Exibe o quadro com as tarefas atribuídas ao usuário
    public function index(Request $request): View
    {
        $user = $request->user()->loadMissing('group');

        abort_unless($user->canAssignTasks(), 403);

        $tasks = Task::query()
            ->with(['project', 'category', 'assignee'])
            ->withCount('notes')
            ->where('assignee_id', $user->id)
            ->orderByDesc('requested_at')
            ->get();

        $statusLabels = [
            'open' => 'Aberta',
            'in_progress' => 'Em andamento',
            'resolved' => 'Resolvida',
            'closed' => 'Fechada',
        ];

        $columns = collect($statusLabels)->mapWithKeys(function (string $label, string $status) use ($tasks) {
            return [
                $status => [
                    'label' => $label,
                    'tasks' => $tasks->where('status', $status)->values(),
                ],
            ];
        })->all();

        return view('board.kanban', compact('columns'));
    }
}
