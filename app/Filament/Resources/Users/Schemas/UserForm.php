<?php

namespace App\Filament\Resources\Users\Schemas;

use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class UserForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('name')
                    ->label('Nome')
                    ->required(),
                TextInput::make('email')
                    ->email()
                    ->required()
                    ->unique(ignoreRecord: true),
                TextInput::make('password')
                    ->label('Senha')
                    ->password()
                    ->dehydrateStateUsing(fn ($state) => filled($state) ? bcrypt($state) : null)
                    ->dehydrated(fn ($state) => filled($state))
                    ->required(fn (string $context) => $context === 'create'),
                Select::make('role')
                    ->label('Perfil')
                    ->options([
                        'admin'   => 'Administrador',
                        'tecnico' => 'Técnico',
                        'cliente' => 'Cliente',
                    ])
                    ->required()
                    ->live(),
                Select::make('status')
                    ->options([
                        'ativo'   => 'Ativo',
                        'inativo' => 'Inativo',
                    ])
                    ->default('ativo')
                    ->required(),
                TextInput::make('especialidade')
                    ->visible(fn ($get) => $get('role') === 'tecnico'),
                TextInput::make('empresa')
                    ->visible(fn ($get) => $get('role') === 'cliente'),
                TextInput::make('telefone'),
            ]);
    }
}
