<?php

namespace App\Http\Controllers;


use App\Models\Produto;
use App\Models\Sugestoes;
use Illuminate\Http\Request;

class ProdutoController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Sugestoes $sugestaoService)
    {
        $produtos = \App\Models\Produto::all();
        

        $sugestoes = \App\Models\Sugestoes::all();

        $totalGeral = $produtos->sum('preco');

        $totalComprado = $produtos->where('comprado', true)->sum('preco');

        return view('produtos.index', compact('produtos', 'sugestoes', 'totalGeral', 'totalComprado'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'nome' => 'required|min:3|max:255',
            'preco' => 'required|numeric|min:0',
            'descricao' => 'nullable|string|max:255'
        ], [
            'nome.required' => 'É necessário informar um nome para o produto!',
            'nome.min' => 'O nome está muito curto. Use no mínimo 3 caracteres!',
            'preco' => 'O preco não pode ser negativo!'
        ]);

        // 1. Pegamos todos os dados do formulário (nome, preço, descrição)
        $dados = $request->all();

// 2. Adicionamos manualmente o ID do usuário que está logado agora
        $dados['user_id'] = 1; 

// 3. Agora sim, criamos o produto com o "dono" identificado
        Produto::create($dados);

        return redirect()->route('produtos.index');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $produto = \App\Models\Produto::FindOrFail($id);
        
       

        return view('produtos.edit', compact('produto'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $request->validate([
            'nome' => 'required|min:3',
            'preco' => 'required|numeric|min:0'
        ]);

        $produto = \App\Models\Produto::FindOrFail($id);

        $this->authorize('update', $produto);

        $produto->update($request->all());

        return redirect()->route('produtos.index')->with('success', 'Produto atualizado com sucesso!');

    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $produto = Produto::FindOrFail($id);
        $produto -> delete();

        return redirect()->route('produtos.index');
    }

    public function check($id)
    {
        $produto = \App\Models\Produto::FindOrFail($id);
        $produto->comprado = !$produto->comprado;
        $produto->save();

        return back();
    }

}
