<?php

namespace App\Http\Controllers\Cliente;

use App\Http\Controllers\Controller;
use App\Models\Categoria;
use App\Models\Chamado;
use Illuminate\Http\Request;

class ChamadoController extends Controller
{
    public function index()
    {
        $chamados = Chamado::with(['categoria', 'tecnico'])
            ->where('cliente_id', auth()->id())
            ->latest()
            ->paginate(10);

        return view('cliente.chamados.index', compact('chamados'));
    }

    public function create()
    {
        $categorias = Categoria::orderBy('nome')->get();
        return view('cliente.chamados.create', compact('categorias'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'titulo'      => 'required|max:255',
            'descricao'   => 'required',
            'categoria_id'=> 'nullable|exists:categorias,id',
            'prioridade'  => 'required|in:baixa,media,alta,critica',
        ]);

        Chamado::create([
            'titulo'       => $request->titulo,
            'descricao'    => $request->descricao,
            'categoria_id' => $request->categoria_id,
            'prioridade'   => $request->prioridade,
            'status'       => 'aberto',
            'cliente_id'   => auth()->id(),
        ]);

        return redirect()->route('cliente.chamados.index')
            ->with('success', 'Chamado aberto com sucesso!');
    }

    public function show(Chamado $chamado)
    {
        abort_if($chamado->cliente_id !== auth()->id(), 403);

        $chamado->load(['categoria', 'tecnico', 'comentarios.autor']);
        return view('cliente.chamados.show', compact('chamado'));
    }
}
