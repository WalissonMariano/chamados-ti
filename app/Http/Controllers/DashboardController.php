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

        $charts = [
            'volume' => $this->areaChart($this->taskStats->monthlyVolume($user)),
            'categorias' => $this->taskStats->countByCategory($user),
            'responsaveis' => $this->taskStats->assigneeWorkload($user),
        ];

        return view('dashboard.dashboard', compact('stats', 'statusDonut', 'charts'));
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

    private function areaChart(array $points): array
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
        $end = round($padX + ($step * max($count - 1, 0)), 1).','.$baseline;

        return [
            'width' => $width,
            'height' => $height,
            'labels' => array_column($points, 'label'),
            'abertas' => implode(' ', $series['abertas']),
            'resolvidas' => implode(' ', $series['resolvidas']),
            'abertas_area' => $start.' '.implode(' ', $series['abertas']).' '.$end,
            'resolvidas_area' => $start.' '.implode(' ', $series['resolvidas']).' '.$end,
            'has_data' => collect($points)->contains(
                fn (array $point) => $point['abertas'] > 0 || $point['resolvidas'] > 0
            ),
        ];
    }
}
