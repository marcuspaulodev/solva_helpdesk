<?php

namespace App\Filament\Resources\Chamados\Schemas;

use App\Models\Categoria;
use App\Models\User;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class ChamadoForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('titulo')
                    ->label('Título')
                    ->required()
                    ->maxLength(255),
                Textarea::make('descricao')
                    ->label('Descrição')
                    ->required()
                    ->rows(4),
                Select::make('categoria_id')
                    ->label('Categoria')
                    ->options(Categoria::pluck('nome', 'id'))
                    ->searchable(),
                Select::make('prioridade')
                    ->options([
                        'baixa'   => 'Baixa',
                        'media'   => 'Média',
                        'alta'    => 'Alta',
                        'critica' => 'Crítica',
                    ])
                    ->default('media')
                    ->required(),
                Select::make('status')
                    ->options([
                        'aberto'       => 'Aberto',
                        'em_andamento' => 'Em Andamento',
                        'resolvido'    => 'Resolvido',
                        'encerrado'    => 'Encerrado',
                    ])
                    ->default('aberto')
                    ->required(),
                Select::make('cliente_id')
                    ->label('Cliente')
                    ->options(User::where('role', 'cliente')->pluck('name', 'id'))
                    ->searchable()
                    ->required(),
                Select::make('tecnico_id')
                    ->label('Técnico Responsável')
                    ->options(User::where('role', 'tecnico')->where('status', 'ativo')->pluck('name', 'id'))
                    ->searchable()
                    ->nullable(),
                Textarea::make('solucao')
                    ->label('Solução Aplicada')
                    ->rows(3)
                    ->nullable()
                    ->visible(fn ($get) => in_array($get('status'), ['resolvido', 'encerrado'])),
            ]);
    }
}
