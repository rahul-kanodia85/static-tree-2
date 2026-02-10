<?php

namespace App\Filament\Widgets;

use App\Enums\MemberStatuses;
use App\Models\Member;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class MembersStatsWidget extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            Stat::make(__('aks.total_members'), Member::count())
                ->description(__('aks.all_registered_members'))
                ->descriptionIcon('heroicon-m-users')
                ->color('primary'),

            Stat::make(__('aks.active_members'), Member::where('status', MemberStatuses::ACCEPTED)->count())
                ->description(__('aks.members_with_accepted_status'))
                ->descriptionIcon('heroicon-m-check-circle')
                ->color('success'),

            Stat::make(__('aks.inactive_members'), Member::where('status', MemberStatuses::REJECTED)->count())
                ->description(__('aks.members_with_rejected_status'))
                ->descriptionIcon('heroicon-m-x-circle')
                ->color('danger'),

            Stat::make(__('aks.new_members'), Member::where('status', MemberStatuses::PENDING)->count())
                ->description(__('aks.members_with_pending_status'))
                ->descriptionIcon('heroicon-m-clock')
                ->color('warning'),
        ];
    }
}
