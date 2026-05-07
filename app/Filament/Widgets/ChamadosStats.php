<?php

namespace App\Filament\Widgets;

use App\Models\Chamado;
use App\Models\User;
use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class ChamadosStats extends StatsOverviewWidget
{
    protected function getStats(): array
    {
        $user = auth()->user();

        $query = $user->isTecnico()
            ? Chamado::where('tecnico_id', $user->id)
            : Chamado::query();

        return [
            Stat::make('Abertos', (clone $query)->where('status', 'aberto')->count())
                ->color('info')
                ->icon('heroicon-o-inbox'),
            Stat::make('Em Andamento', (clone $query)->where('status', 'em_andamento')->count())
                ->color('warning')
                ->icon('heroicon-o-arrow-path'),
            Stat::make('Resolvidos', (clone $query)->where('status', 'resolvido')->count())
                ->color('success')
                ->icon('heroicon-o-check-circle'),
            Stat::make('Encerrados', (clone $query)->where('status', 'encerrado')->count())
                ->color('gray')
                ->icon('heroicon-o-archive-box'),
        ];
    }
}
