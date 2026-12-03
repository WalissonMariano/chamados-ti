<?php

namespace App\Http\Controllers;

use App\Services\TaskStatsService;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __construct(
        private readonly TaskStatsService $taskStats
    ) {}

    //Exibe o dashboard com os indicadores das tarefas
    public function index(Request $request): View
    {
        $user = $request->user();
        $statusCounts = $this->taskStats->countByStatus($user);

        $stats = [
            'resolution_rate' => $this->taskStats->resolutionRate($statusCounts),
            'average_resolution' => $this->taskStats->formatAverageResolutionDays(
                $this->taskStats->averageResolutionDays($user)
            ),
            'active_users' => $this->taskStats->activeUsersCount(),
            'resolved_closed' => $this->taskStats->resolvedOrClosedCount($statusCounts),
        ];

        $statusDonut = $this->statusDonut($statusCounts);

        // DADOS DE EXEMPLO — substituir pela consulta real
        $exemplo = [
            'volume' => $this->exemploArea([
                ['label' => 'Jul', 'abertas' => 18, 'resolvidas' => 12],
                ['label' => 'Ago', 'abertas' => 22, 'resolvidas' => 16],
                ['label' => 'Set', 'abertas' => 19, 'resolvidas' => 21],
                ['label' => 'Out', 'abertas' => 27, 'resolvidas' => 18],
                ['label' => 'Nov', 'abertas' => 24, 'resolvidas' => 23],
                ['label' => 'Dez', 'abertas' => 15, 'resolvidas' => 11],
            ]),
            'responsaveis' => [
                ['nome' => 'Ana Lima', 'abertas' => 6, 'em_andamento' => 3, 'tempo_medio' => '2,4 dias'],
                ['nome' => 'Bruno Costa', 'abertas' => 4, 'em_andamento' => 5, 'tempo_medio' => '3,1 dias'],
                ['nome' => 'Carla Nunes', 'abertas' => 2, 'em_andamento' => 1, 'tempo_medio' => '1,8 dias'],
                ['nome' => 'Diego Alves', 'abertas' => 7, 'em_andamento' => 2, 'tempo_medio' => '4,0 dias'],
            ],
            'categorias' => $this->exemploCategorias([
                ['label' => 'Infraestrutura', 'count' => 14, 'tone' => 'open'],
                ['label' => 'Sistemas', 'count' => 11, 'tone' => 'progress'],
                ['label' => 'Acesso', 'count' => 8, 'tone' => 'resolved'],
                ['label' => 'Rede', 'count' => 6, 'tone' => 'high'],
                ['label' => 'Hardware', 'count' => 4, 'tone' => 'closed'],
            ]),
        ];

        return view('dashboard.dashboard', compact('stats', 'statusDonut', 'exemplo'));
    }

    private function statusDonut(array $statusCounts): array
    {
        $labels = [
            'open' => ['label' => 'Aberta', 'tone' => 'open'],
            'in_progress' => ['label' => 'Em andamento', 'tone' => 'progress'],
            'resolved' => ['label' => 'Resolvida', 'tone' => 'resolved'],
            'closed' => ['label' => 'Fechada', 'tone' => 'closed'],
        ];

        $total = array_sum($statusCounts);
        $radius = 42;
        $circumference = 2 * M_PI * $radius;
        $filled = count(array_filter($statusCounts));
        $gap = $filled > 1 ? 2.5 : 0;
        $offset = 0;
        $slices = [];

        foreach ($labels as $key => $meta) {
            $count = $statusCounts[$key];
            $length = $total === 0 ? 0 : ($count / $total) * $circumference;
            $drawn = $length > $gap ? $length - $gap : $length;

            $slices[] = [
                'label' => $meta['label'],
                'tone' => $meta['tone'],
                'count' => $count,
                'length' => round($drawn, 2),
                'rest' => round($circumference - $drawn, 2),
                'offset' => round(-$offset, 2),
            ];

            $offset += $length;
        }

        return [
            'total' => $total,
            'slices' => $slices,
        ];
    }

    private function exemploCategorias(array $categorias): array
    {
        $maior = max(array_column($categorias, 'count')) ?: 1;

        foreach ($categorias as $indice => $categoria) {
            $categorias[$indice]['width'] = (int) round(($categoria['count'] / $maior) * 100);
        }

        return $categorias;
    }

    private function exemploArea(array $points): array
    {
        $width = 320;
        $height = 108;
        $padX = 8;
        $padTop = 8;
        $baseline = 88;
        $plotHeight = $baseline - $padTop;
        $max = 1;

        foreach ($points as $point) {
            $max = max($max, $point['abertas'], $point['resolvidas']);
        }

        $count = count($points);
        $step = $count > 1 ? ($width - ($padX * 2)) / ($count - 1) : 0;
        $series = [
            'abertas' => [],
            'resolvidas' => [],
        ];

        foreach ($points as $index => $point) {
            $x = round($padX + ($step * $index), 1);

            foreach (array_keys($series) as $key) {
                $series[$key][] = $x.','.round($padTop + $plotHeight - (($point[$key] / $max) * $plotHeight), 1);
            }
        }

        $start = $padX.','.$baseline;
        $end = round($padX + ($step * ($count - 1)), 1).','.$baseline;

        return [
            'width' => $width,
            'height' => $height,
            'labels' => array_column($points, 'label'),
            'abertas' => implode(' ', $series['abertas']),
            'resolvidas' => implode(' ', $series['resolvidas']),
            'abertas_area' => $start.' '.implode(' ', $series['abertas']).' '.$end,
            'resolvidas_area' => $start.' '.implode(' ', $series['resolvidas']).' '.$end,
        ];
    }
}
