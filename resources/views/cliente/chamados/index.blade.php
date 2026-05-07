@extends('layouts.cliente')

@section('title', 'Meus Chamados — Solva')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h4 class="mb-0"><i class="bi bi-list-ul me-2"></i>Meus Chamados</h4>
    <a href="{{ route('cliente.chamados.create') }}" class="btn btn-primary">
        <i class="bi bi-plus-lg me-1"></i> Abrir Chamado
    </a>
</div>

@if($chamados->isEmpty())
    <div class="text-center py-5 text-muted">
        <i class="bi bi-inbox display-4"></i>
        <p class="mt-2">Você não possui chamados ainda.</p>
        <a href="{{ route('cliente.chamados.create') }}" class="btn btn-primary">Abrir primeiro chamado</a>
    </div>
@else
    <div class="card shadow-sm border-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th>#</th>
                        <th>Título</th>
                        <th>Categoria</th>
                        <th>Prioridade</th>
                        <th>Status</th>
                        <th>Técnico</th>
                        <th>Aberto em</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($chamados as $chamado)
                    <tr>
                        <td class="text-muted small">{{ $chamado->id }}</td>
                        <td>{{ Str::limit($chamado->titulo, 45) }}</td>
                        <td>{{ $chamado->categoria?->nome ?? '—' }}</td>
                        <td>
                            @php
                                $cores = ['baixa'=>'success','media'=>'warning','alta'=>'danger','critica'=>'danger'];
                            @endphp
                            <span class="badge bg-{{ $cores[$chamado->prioridade] ?? 'secondary' }}">
                                {{ ucfirst($chamado->prioridade) }}
                            </span>
                        </td>
                        <td>
                            @php
                                $coresStatus = ['aberto'=>'info','em_andamento'=>'warning','resolvido'=>'success','encerrado'=>'secondary'];
                                $labelStatus = ['aberto'=>'Aberto','em_andamento'=>'Em Andamento','resolvido'=>'Resolvido','encerrado'=>'Encerrado'];
                            @endphp
                            <span class="badge bg-{{ $coresStatus[$chamado->status] ?? 'secondary' }}">
                                {{ $labelStatus[$chamado->status] ?? $chamado->status }}
                            </span>
                        </td>
                        <td>
                            @if($chamado->tecnico)
                                {{ $chamado->tecnico->name }}
                            @else
                                <span class="text-muted">Não atribuído</span>
                            @endif
                        </td>
                        <td class="small text-muted">{{ $chamado->created_at->format('d/m/Y H:i') }}</td>
                        <td>
                            <a href="{{ route('cliente.chamados.show', $chamado) }}" class="btn btn-sm btn-outline-primary">
                                Ver
                            </a>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    <div class="mt-3">
        {{ $chamados->links() }}
    </div>
@endif
@endsection
