<?php

namespace App\Http\Controllers;

use App\Models\Produto;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ProdutoController extends Controller
{
    public function index()
    {
        return Produto::with('estoque', 'reviews')->get();
    }

    public function show($id)
    {
        return Produto::with('estoque', 'reviews')->findOrFail($id);
    }

    public function store(Request $request)
    {
        $dadosProduto = $request->only(['nome', 'descricao', 'preco']);
        $dadosEstoque = ['quantidade' => $request->input('quantidade_estoque', 0)];

        $produto = DB::transaction(function () use ($dadosProduto, $dadosEstoque) {

            $produto = Produto::create($dadosProduto);
            $produto->estoque()->create($dadosEstoque);

            return $produto;
        });

        return response()->json($produto->load('estoque'), 201);
    }

    public function update(Request $request, $id)
    {
        $produto = Produto::findOrFail($id);
        $produto->update($request->only(['nome', 'descricao', 'preco']));

        if ($request->has('quantidade_estoque')) {
            $produto->estoque()->update([
                'quantidade' => $request->input('quantidade_estoque')
            ]);
        }

        return $produto->load('estoque');
    }

    public function destroy($id)
    {
        $produto = Produto::findOrFail($id);
        $produto->delete();
        return response(null, 204);
    }
}
