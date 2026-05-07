<?php

namespace App\Filament\Resources\Chamados\Pages;

use App\Filament\Resources\Chamados\ChamadoResource;
use App\Models\Comentario;
use Filament\Actions\Action;
use Filament\Actions\EditAction;
use Filament\Forms\Components\Textarea;
use Filament\Infolists\Components\TextEntry;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\ViewRecord;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\View;
use Filament\Schemas\Schema;

class ViewChamado extends ViewRecord
{
    protected static string $resource = ChamadoResource::class;

    public function infolist(Schema $schema): Schema
    {
        return $schema->components([
            Section::make('Detalhes')->schema([
                TextEntry::make('titulo')
                    ->label('Título')
                    ->columnSpanFull(),
                TextEntry::make('descricao')
                    ->label('Descrição')
                    ->columnSpanFull(),
                TextEntry::make('categoria.nome')
                    ->label('Categoria')
                    ->placeholder('—'),
                TextEntry::make('prioridade')
                    ->label('Prioridade')
                    ->badge()
                    ->color(fn ($state) => match ($state) {
                        'baixa'   => 'success',
                        'media'   => 'warning',
                        'alta'    => 'danger',
                        'critica' => 'danger',
                        default   => 'gray',
                    })
                    ->formatStateUsing(fn ($state) => ucfirst($state)),
                TextEntry::make('status')
                    ->label('Status')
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
                TextEntry::make('cliente.name')
                    ->label('Cliente'),
                TextEntry::make('tecnico.name')
                    ->label('Técnico')
                    ->placeholder('Não atribuído'),
                TextEntry::make('solucao')
                    ->label('Solução Aplicada')
                    ->columnSpanFull()
                    ->visible(fn () => filled($this->record->solucao)),
            ])->columns(2),

            Section::make('Histórico de Interações')->schema([
                View::make('filament.chamado-timeline')
                    ->viewData(fn () => ['record' => $this->record->load('comentarios.autor')]),
            ]),
        ]);
    }

    protected function getHeaderActions(): array
    {
        return [
            EditAction::make(),
            Action::make('comentar')
                ->label('Adicionar Comentário')
                ->icon('heroicon-o-chat-bubble-left-ellipsis')
                ->form([
                    Textarea::make('conteudo')
                        ->label('Comentário')
                        ->required()
                        ->rows(3),
                ])
                ->action(function (array $data): void {
                    Comentario::create([
                        'chamado_id' => $this->record->id,
                        'user_id'    => auth()->id(),
                        'conteudo'   => $data['conteudo'],
                    ]);
                    Notification::make()
                        ->title('Comentário adicionado!')
                        ->success()
                        ->send();
                    $this->refreshFormData([]);
                }),
        ];
    }
}
