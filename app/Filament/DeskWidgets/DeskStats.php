<?php

namespace App\Filament\DeskWidgets;

use App\Models\ProposalDraft;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class DeskStats extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            Stat::make('Proposals', (string) ProposalDraft::query()->count())
                ->description('Proposaldesk records')
                ->color('primary'),
        ];
    }
}
