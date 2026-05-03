<?php

namespace App\Filament\Widgets;

use App\Models\Category;
use App\Models\Product;
use App\Models\Visualization;
use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class VisualizationStatsOverview extends StatsOverviewWidget
{
    protected function getStats(): array
    {
        return [
            Stat::make('Total Products', (string) Product::count()),
            Stat::make('Total Categories', (string) Category::count()),
            Stat::make('Total Visualisations', (string) Visualization::count()),
            Stat::make('Pending Visualisations', (string) Visualization::whereIn('status', ['pending', 'processing'])->count())
                ->color('warning'),
            Stat::make('Completed Visualisations', (string) Visualization::where('status', 'completed')->count())
                ->color('success'),
            Stat::make('Failed Visualisations', (string) Visualization::where('status', 'failed')->count())
                ->color('danger'),
        ];
    }
}

