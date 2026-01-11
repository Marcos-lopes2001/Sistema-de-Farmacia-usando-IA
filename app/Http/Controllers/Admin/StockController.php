<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\Stock;

class StockController extends Controller
{
    // Listagem
    public function index()
    {
        // Carrega produtos COM os seus stocks (lotes)
        $products = Product::with('stocks')->get();

        // Lista de movimentos de stock
        $stocks = Stock::with('product')
            ->orderBy('created_at', 'desc')
            ->get();

        return view('admin.stock', compact('products', 'stocks'));
    }

    // Criar movimento de stock
    public function store(Request $request)
    {
        $request->validate([
            'product_id' => 'required|exists:products,id',
            'lote'       => 'required|string|max:100',
            'quantity'   => 'required|integer|min:1',
            'type'       => 'required|in:entrada,saida',
        ]);

        // Confirma se o lote pertence ao produto
        $exists = Stock::where('product_id', $request->product_id)
            ->where('lote', $request->lote)
            ->exists();

        if (!$exists && $request->type === 'saida') {
            return back()->with('error', 'Lote inválido para este produto.');
        }

        Stock::create([
            'product_id' => $request->product_id,
            'lote'       => $request->lote,
            'quantity'   => $request->quantity,
            'type'       => $request->type,
        ]);

        return back()->with('success', 'Stock registado com sucesso!');
    }

    // Atualizar movimento
    public function update(Request $request, Stock $stock)
    {
        $request->validate([
            'product_id' => 'required|exists:products,id',
            'lote'       => 'required|string|max:100',
            'quantity'   => 'required|integer|min:1',
            'type'       => 'required|in:entrada,saida',
        ]);

        // Confirma se o lote pertence ao produto
        $exists = Stock::where('product_id', $request->product_id)
            ->where('lote', $request->lote)
            ->exists();

        if (!$exists && $request->type === 'saida') {
            return back()->with('error', 'Lote inválido para este produto.');
        }

        $stock->update([
            'product_id' => $request->product_id,
            'lote'       => $request->lote,
            'quantity'   => $request->quantity,
            'type'       => $request->type,
        ]);

        return back()->with('success', 'Stock atualizado com sucesso!');
    }

    // Remover movimento
    public function destroy(Stock $stock)
    {
        $stock->delete();

        return back()->with('success', 'Stock removido com sucesso!');
    }
}
