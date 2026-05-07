<?php

namespace App\Http\Controllers\Cliente;

use App\Http\Controllers\Controller;
use App\Models\Chamado;
use App\Models\Comentario;
use Illuminate\Http\Request;

class ComentarioController extends Controller
{
    public function store(Request $request, Chamado $chamado)
    {
        abort_if($chamado->cliente_id !== auth()->id(), 403);

        $request->validate(['conteudo' => 'required|max:2000']);

        Comentario::create([
            'chamado_id' => $chamado->id,
            'user_id'    => auth()->id(),
            'conteudo'   => $request->conteudo,
        ]);

        return back()->with('success', 'Comentário adicionado.');
    }
}
