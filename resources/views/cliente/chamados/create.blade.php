@extends('layouts.cliente')

@section('title', 'Abrir Chamado — Solva')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="d-flex align-items-center gap-3 mb-4">
            <a href="{{ route('cliente.chamados.index') }}" class="btn btn-sm btn-outline-secondary">
                <i class="bi bi-arrow-left"></i>
            </a>
            <h4 class="mb-0"><i class="bi bi-plus-circle me-2"></i>Abrir Novo Chamado</h4>
        </div>

        <div class="card shadow-sm border-0">
            <div class="card-body p-4">
                @if($errors->any())
                    <div class="alert alert-danger">
                        <ul class="mb-0">
                            @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form method="POST" action="{{ route('cliente.chamados.store') }}">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Título <span class="text-danger">*</span></label>
                        <input type="text" name="titulo" class="form-control @error('titulo') is-invalid @enderror"
                            value="{{ old('titulo') }}" placeholder="Descreva brevemente o problema" required>
                        @error('titulo')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold">Descrição detalhada <span class="text-danger">*</span></label>
                        <textarea name="descricao" rows="5" class="form-control @error('descricao') is-invalid @enderror"
                            placeholder="Descreva o problema com o máximo de detalhes possível..." required>{{ old('descricao') }}</textarea>
                        @error('descricao')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="row g-3 mb-4">
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Categoria</label>
                            <select name="categoria_id" class="form-select">
                                <option value="">Selecione...</option>
                                @foreach($categorias as $cat)
                                    <option value="{{ $cat->id }}" {{ old('categoria_id') == $cat->id ? 'selected' : '' }}>
                                        {{ $cat->nome }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Prioridade <span class="text-danger">*</span></label>
                            <select name="prioridade" class="form-select @error('prioridade') is-invalid @enderror" required>
                                <option value="baixa"   {{ old('prioridade') == 'baixa'   ? 'selected' : '' }}>Baixa</option>
                                <option value="media"   {{ old('prioridade', 'media') == 'media'   ? 'selected' : '' }}>Média</option>
                                <option value="alta"    {{ old('prioridade') == 'alta'    ? 'selected' : '' }}>Alta</option>
                                <option value="critica" {{ old('prioridade') == 'critica' ? 'selected' : '' }}>Crítica</option>
                            </select>
                        </div>
                    </div>

                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-send me-1"></i> Abrir Chamado
                        </button>
                        <a href="{{ route('cliente.chamados.index') }}" class="btn btn-outline-secondary">Cancelar</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
