<?php

namespace App\Filament\Widgets;

use App\Models\Aid;
use App\Models\DeathCase;
use App\Models\Message;
use App\Models\Newborn;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class OtherStatsWidget extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            Stat::make(__('aks.newborns'), Newborn::count())
                ->description(__('aks.total_registered_newborns'))
                ->descriptionIcon('heroicon-m-sparkles')
                ->color('success'),

            Stat::make(__('aks.death_cases'), DeathCase::count())
                ->description(__('aks.total_registered_death_cases'))
                ->descriptionIcon('heroicon-m-heart')
                ->color('gray'),

            Stat::make(__('aks.aids'), Aid::count())
                ->description(__('aks.total_registered_aids'))
                ->descriptionIcon('heroicon-m-hand-raised')
                ->color('warning'),

            Stat::make(__('aks.messages'), Message::count())
                ->description(__('aks.total_messages'))
                ->descriptionIcon('heroicon-m-chat-bubble-left-right')
                ->color('info'),
        ];
    }
}
