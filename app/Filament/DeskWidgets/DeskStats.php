<?php

namespace App\Filament\DeskWidgets;

use App\Models\Touch;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class DeskStats extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            Stat::make('Touches', (string) Touch::query()->count())
                ->description('Touchlog records')
                ->color('primary'),
        ];
    }
}
