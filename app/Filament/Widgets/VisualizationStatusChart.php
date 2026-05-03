<?php

namespace App\Filament\Widgets;

use App\Models\Visualization;
use Filament\Widgets\ChartWidget;

class VisualizationStatusChart extends ChartWidget
{
    protected ?string $heading = 'Visualisations by Status';

    protected function getData(): array
    {
        $pending = Visualization::whereIn('status', ['pending', 'processing'])->count();
        $completed = Visualization::where('status', 'completed')->count();
        $failed = Visualization::where('status', 'failed')->count();

        return [
            'datasets' => [
                [
                    'label' => 'Visualisations',
                    'data' => [$pending, $completed, $failed],
                    'backgroundColor' => ['#f59e0b', '#10b981', '#ef4444'],
                ],
            ],
            'labels' => ['Pending', 'Completed', 'Failed'],
        ];
    }

    protected function getType(): string
    {
        return 'bar';
    }
}

