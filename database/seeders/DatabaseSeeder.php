<?php

namespace Database\Seeders;

use App\Models\Categoria;
use App\Models\Chamado;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Usuários
        $admin = User::create([
            'name'     => 'Carlos Mendes',
            'email'    => 'admin@solva.com',
            'password' => Hash::make('password'),
            'role'     => 'admin',
            'status'   => 'ativo',
        ]);

        $tecnico = User::create([
            'name'         => 'João Silva',
            'email'        => 'joao@solva.com',
            'password'     => Hash::make('password'),
            'role'         => 'tecnico',
            'status'       => 'ativo',
            'especialidade'=> 'Redes e Infraestrutura',
        ]);

        $cliente = User::create([
            'name'    => 'Maria Costa',
            'email'   => 'maria@empresa.com',
            'password'=> Hash::make('password'),
            'role'    => 'cliente',
            'status'  => 'ativo',
            'empresa' => 'Empresa ABC Ltda',
            'telefone'=> '(84) 99999-0001',
        ]);

        // Categorias
        $cats = collect(['Hardware', 'Software', 'Rede', 'Acesso', 'Outro'])
            ->map(fn ($n) => Categoria::create(['nome' => $n]));

        // Chamados de exemplo
        Chamado::create([
            'titulo'       => 'Computador não liga',
            'descricao'    => 'O computador da recepção não está ligando desde esta manhã.',
            'categoria_id' => $cats[0]->id,
            'prioridade'   => 'alta',
            'status'       => 'em_andamento',
            'cliente_id'   => $cliente->id,
            'tecnico_id'   => $tecnico->id,
        ]);

        Chamado::create([
            'titulo'       => 'Sem acesso ao sistema ERP',
            'descricao'    => 'Usuário não consegue fazer login no ERP após troca de senha.',
            'categoria_id' => $cats[3]->id,
            'prioridade'   => 'media',
            'status'       => 'aberto',
            'cliente_id'   => $cliente->id,
        ]);
    }
}
