<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\Supplier;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;

class ProductController extends Controller
{
    /**
     * Exibe todos os produtos.
     */
    public function index()
    {
        $products   = Product::with(['supplier', 'category'])->orderBy('name')->get();
        $suppliers  = Supplier::where('active', true)->orderBy('name')->get();
        $categories = Category::where('active', true)->orderBy('name')->get();

        return view('admin.products', compact('products', 'suppliers', 'categories'));
    }

    /**
     * Cria um novo produto.
     */
    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'name'          => 'required|string|max:255',
            'barcode'       => 'required|string|unique:products,barcode',
            'lote'          => 'required|string|max:50',
            'supplier_id'   => 'required|exists:suppliers,id',
            'category_id'   => 'required|exists:categories,id',
            'unit_price'    => 'required|numeric|min:0',
            'box_price'     => 'required|numeric|min:0',
            'units_per_box' => 'required|integer|min:1',
        ]);

        Product::create([
            'name'          => $request->name,
            'barcode'       => $request->barcode,
            'lote'          => $request->lote,
            'supplier_id'   => $request->supplier_id,
            'category_id'   => $request->category_id,
            'unit_price'    => $request->unit_price,
            'box_price'     => $request->box_price,
            'units_per_box' => $request->units_per_box,
            'active'        => $request->has('active') ? true : false,
        ]);

        return redirect()->route('admin.products')->with('success', 'Produto criado com sucesso!');
    }

    /**
     * Atualiza um produto existente.
     */
    public function update(Request $request, Product $product): RedirectResponse
    {
        $request->validate([
            'name'          => 'required|string|max:255',
            'barcode'       => 'required|string|unique:products,barcode,' . $product->getKey(),
            'lote'          => 'required|string|max:50',
            'supplier_id'   => 'required|exists:suppliers,id',
            'category_id'   => 'required|exists:categories,id',
            'unit_price'    => 'required|numeric|min:0',
            'box_price'     => 'required|numeric|min:0',
            'units_per_box' => 'required|integer|min:1',
            'active'        => 'sometimes|boolean',
        ]);

        $product->update($request->only([
            'name', 'barcode', 'lote', 'supplier_id', 'category_id', 'unit_price', 'box_price', 'units_per_box', 'active'
        ]));

        return redirect()->route('admin.products')->with('success', 'Produto atualizado com sucesso!');
    }

    /**
     * Exclui um produto.
     */
    public function destroy(Product $product): RedirectResponse
    {
        $product->delete();

        return redirect()->route('admin.products')->with('success', 'Produto excluído com sucesso!');
    }
}
