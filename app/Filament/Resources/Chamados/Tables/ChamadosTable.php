<?php

namespace App\Filament\Resources\Chamados\Tables;

use App\Models\User;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;

class ChamadosTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('id')
                    ->label('#')
                    ->sortable(),
                TextColumn::make('titulo')
                    ->label('Título')
                    ->searchable()
                    ->limit(40),
                TextColumn::make('cliente.name')
                    ->label('Cliente')
                    ->searchable(),
                TextColumn::make('tecnico.name')
                    ->label('Técnico')
                    ->placeholder('Não atribuído'),
                TextColumn::make('categoria.nome')
                    ->label('Categoria')
                    ->placeholder('—'),
                TextColumn::make('prioridade')
                    ->badge()
                    ->color(fn ($state) => match ($state) {
                        'baixa'   => 'success',
                        'media'   => 'warning',
                        'alta'    => 'danger',
                        'critica' => 'danger',
                        default   => 'gray',
                    })
                    ->formatStateUsing(fn ($state) => ucfirst($state)),
                TextColumn::make('status')
                    ->badge()
                    ->color(fn ($state) => match ($state) {
                        'aberto'       => 'info',
                        'em_andamento' => 'warning',
                        'resolvido'    => 'success',
                        'encerrado'    => 'gray',
                        default        => 'gray',
                    })
                    ->formatStateUsing(fn ($state) => match ($state) {
                        'aberto'       => 'Aberto',
                        'em_andamento' => 'Em Andamento',
                        'resolvido'    => 'Resolvido',
                        'encerrado'    => 'Encerrado',
                        default        => $state,
                    }),
                TextColumn::make('created_at')
                    ->label('Aberto em')
                    ->dateTime('d/m/Y H:i')
                    ->sortable(),
            ])
            ->defaultSort('created_at', 'desc')
            ->filters([
                SelectFilter::make('status')
                    ->options([
                        'aberto'       => 'Aberto',
                        'em_andamento' => 'Em Andamento',
                        'resolvido'    => 'Resolvido',
                        'encerrado'    => 'Encerrado',
                    ]),
                SelectFilter::make('prioridade')
                    ->options([
                        'baixa'   => 'Baixa',
                        'media'   => 'Média',
                        'alta'    => 'Alta',
                        'critica' => 'Crítica',
                    ]),
                SelectFilter::make('tecnico_id')
                    ->label('Técnico')
                    ->options(User::where('role', 'tecnico')->pluck('name', 'id')),
            ])
            ->recordActions([
                ViewAction::make(),
                EditAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
