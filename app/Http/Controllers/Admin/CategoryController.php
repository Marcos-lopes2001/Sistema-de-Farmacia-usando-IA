<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CategoryController extends Controller
{
    // Lista todas as categorias
    public function index()
    {
        $categories = Category::orderBy('name')->get();
        return view('admin.categories', compact('categories'));
    }

    // Cria uma nova categoria
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255|unique:categories,name',
            'description' => 'nullable|string|max:500',
        ]);

        Category::create([
            'name' => $request->name,
            'description' => $request->description,
            'active' => $request->has('active') ? true : false,
        ]);

        return redirect()->route('admin.categories')->with('success', 'Categoria criada com sucesso.');
    }

    // Atualiza uma categoria existente
    public function update(Request $request, Category $category)
    {
        $request->validate([
            'name' => 'required|string|max:255|unique:categories,name,' . $category->getKey(),
            'description' => 'nullable|string|max:500',
        ]);

        $category->update([
            'name' => $request->name,
            'description' => $request->description,
            'active' => $request->has('active') ? true : false,
        ]);

        return redirect()->route('admin.categories')->with('success', 'Categoria atualizada com sucesso.');
    }

    // Exclui uma categoria
    public function destroy(Category $category)
    {
        $category->delete();
        return redirect()->route('admin.categories')->with('success', 'Categoria removida com sucesso.');
    }
}
