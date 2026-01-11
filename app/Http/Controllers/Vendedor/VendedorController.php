<?php

namespace App\Http\Controllers\Vendedor;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\Venda;
use Illuminate\Support\Facades\Auth;

class VendedorController extends Controller
{
    // Dashboard principal do vendedor
    public function dashboard()
    {
        // Exemplo de dados para os cards
        $totalSalesToday = Venda::whereDate('created_at', now())->count();
        $totalProductsSold = Venda::sum('total_products'); // ajuste conforme seu campo
        $totalSalesWeek = Venda::whereBetween('created_at', [now()->startOfWeek(), now()->endOfWeek()])->count();
        $lowStockProducts = Product::whereHas('stocks', function ($q) {
            $q->where('quantity', '<', 5); // quantidade mínima para alerta
        })->count();

        return view('vendedor.dashboard', compact(
            'totalSalesToday',
            'totalProductsSold',
            'totalSalesWeek',
            'lowStockProducts'
        ));
    }

    // Lista de produtos disponíveis
    public function produtosIndex()
    {
        $products = Product::all();
        return view('vendedor.produtos.index', compact('products'));
    }

    // Detalhes de um produto
    public function produtosShow(Product $produto)
    {
        return view('vendedor.produtos.show', compact('produto'));
    }

    // Lista de vendas do vendedor
    public function vendasIndex()
    {
        $vendas = Venda::where('vendedor_id', Auth::id())->get();
        return view('vendedor.vendas.index', compact('vendas'));
    }

    // Formulário para criar nova venda
    public function vendasCreate()
    {
        $products = Product::all();
        return view('vendedor.vendas.create', compact('products'));
    }

    // Detalhes de uma venda
    public function vendasShow(Venda $venda)
    {
        return view('vendedor.vendas.show', compact('venda'));
    }

    // Registrar nova venda
    public function vendasStore(Request $request)
    {
        // Lógica para salvar venda
        // ...
        return redirect()->route('vendedor.vendas.index')->with('success', 'Venda registrada com sucesso!');
    }
}
