@extends('layouts.cliente')

@section('title', 'Chamado #' . $chamado->id . ' — Solva')

@section('content')
@php
    $coresStatus = ['aberto'=>'info','em_andamento'=>'warning','resolvido'=>'success','encerrado'=>'secondary'];
    $labelStatus = ['aberto'=>'Aberto','em_andamento'=>'Em Andamento','resolvido'=>'Resolvido','encerrado'=>'Encerrado'];
    $coresPrio   = ['baixa'=>'success','media'=>'warning','alta'=>'danger','critica'=>'danger'];
@endphp

<div class="d-flex align-items-center gap-3 mb-4">
    <a href="{{ route('cliente.chamados.index') }}" class="btn btn-sm btn-outline-secondary">
        <i class="bi bi-arrow-left"></i>
    </a>
    <div>
        <h4 class="mb-0">Chamado #{{ $chamado->id }}</h4>
        <small class="text-muted">Aberto em {{ $chamado->created_at->format('d/m/Y \à\s H:i') }}</small>
    </div>
</div>

<div class="row g-4">
    {{-- Detalhes do chamado --}}
    <div class="col-md-8">
        <div class="card shadow-sm border-0 mb-4">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-start mb-3">
                    <h5 class="card-title mb-0">{{ $chamado->titulo }}</h5>
                    <span class="badge bg-{{ $coresStatus[$chamado->status] ?? 'secondary' }} fs-6">
                        {{ $labelStatus[$chamado->status] ?? $chamado->status }}
                    </span>
                </div>
                <p class="text-muted" style="white-space: pre-line">{{ $chamado->descricao }}</p>

                @if($chamado->solucao)
                    <div class="alert alert-success mt-3">
                        <strong><i class="bi bi-check-circle me-1"></i>Solução aplicada:</strong>
                        <p class="mb-0 mt-1" style="white-space: pre-line">{{ $chamado->solucao }}</p>
                    </div>
                @endif
            </div>
        </div>

        {{-- Timeline de comentários --}}
        <div class="card shadow-sm border-0">
            <div class="card-header bg-white fw-semibold">
                <i class="bi bi-chat-dots me-1"></i> Histórico de Interações
            </div>
            <div class="card-body">
                @forelse($chamado->comentarios as $comentario)
                    @php $isMeu = $comentario->user_id === auth()->id(); @endphp
                    <div class="d-flex gap-3 mb-4 {{ $isMeu ? 'flex-row-reverse' : '' }}">
                        <div class="flex-shrink-0">
                            <div class="rounded-circle d-flex align-items-center justify-content-center text-white fw-bold"
                                style="width:40px;height:40px;background:{{ $isMeu ? '#0d6efd' : '#6c757d' }}">
                                {{ strtoupper(substr($comentario->autor->name, 0, 1)) }}
                            </div>
                        </div>
                        <div class="{{ $isMeu ? 'text-end' : '' }}" style="max-width: 80%">
                            <div class="small text-muted mb-1">
                                <strong>{{ $comentario->autor->name }}</strong>
                                · {{ $comentario->created_at->format('d/m/Y H:i') }}
                            </div>
                            <div class="p-3 rounded-3 {{ $isMeu ? 'bg-primary text-white' : 'bg-light' }}"
                                style="white-space: pre-line">{{ $comentario->conteudo }}</div>
                        </div>
                    </div>
                @empty
                    <p class="text-muted text-center py-3">Nenhuma interação ainda.</p>
                @endforelse

                {{-- Formulário de comentário --}}
                @if(!in_array($chamado->status, ['encerrado']))
                    <hr>
                    <form method="POST" action="{{ route('cliente.comentarios.store', $chamado) }}">
                        @csrf
                        <div class="mb-2">
                            <textarea name="conteudo" rows="3" class="form-control @error('conteudo') is-invalid @enderror"
                                placeholder="Adicionar comentário ou informação..."></textarea>
                            @error('conteudo')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <button type="submit" class="btn btn-primary btn-sm">
                            <i class="bi bi-send me-1"></i> Enviar
                        </button>
                    </form>
                @endif
            </div>
        </div>
    </div>

    {{-- Painel lateral --}}
    <div class="col-md-4">
        <div class="card shadow-sm border-0 mb-3">
            <div class="card-body">
                <h6 class="fw-semibold mb-3">Informações</h6>
                <dl class="row mb-0 small">
                    <dt class="col-5 text-muted">Prioridade</dt>
                    <dd class="col-7">
                        <span class="badge bg-{{ $coresPrio[$chamado->prioridade] ?? 'secondary' }}">
                            {{ ucfirst($chamado->prioridade) }}
                        </span>
                    </dd>
                    <dt class="col-5 text-muted">Categoria</dt>
                    <dd class="col-7">{{ $chamado->categoria?->nome ?? '—' }}</dd>
                    <dt class="col-5 text-muted">Técnico</dt>
                    <dd class="col-7">{{ $chamado->tecnico?->name ?? 'Não atribuído' }}</dd>
                    <dt class="col-5 text-muted">Última atualização</dt>
                    <dd class="col-7">{{ $chamado->updated_at->format('d/m/Y H:i') }}</dd>
                </dl>
            </div>
        </div>
    </div>
</div>
@endsection
