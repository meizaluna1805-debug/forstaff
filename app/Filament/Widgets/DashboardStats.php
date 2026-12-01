<?php

namespace App\Filament\Widgets;

use App\Models\HrSolution;
use Filament\Support\Icons\Heroicon;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class DashboardStats extends BaseWidget
{
    protected static ?int $sort = -10;

    protected function getStats(): array
    {
        $totalContent = HrSolution::query()->count();

        $activeContent = HrSolution::query()
            ->where('is_active', true)
            ->count();

        $inactiveContent = $totalContent - $activeContent;

        return [
            Stat::make('Total Content', number_format($totalContent))
                ->description(
                    "{$activeContent} active · {$inactiveContent} inactive"
                )
                ->icon(Heroicon::OutlinedRectangleStack)
                ->color('primary'),

            Stat::make('Total Features', '—')
                ->description('Feature content')
                ->icon(Heroicon::OutlinedCube)
                ->color('primary'),

            Stat::make('Total Articles', '—')
                ->description('Blog articles')
                ->icon(Heroicon::OutlinedDocumentText)
                ->color('primary'),

            Stat::make('Total Clients', '—')
                ->description('Client records')
                ->icon(Heroicon::OutlinedUserGroup)
                ->color('primary'),
        ];
    }
}