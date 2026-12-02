<?php

namespace App\Filament\DeskWidgets;

use App\Models\RandomPick;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class DeskStats extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            Stat::make('Picks', (string) RandomPick::query()->count())
                ->description('Pickone records')
                ->color('primary'),
        ];
    }
}
