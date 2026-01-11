<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Supplier;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;

class SupplierController extends Controller
{
    /**
     * Lista todos os fornecedores
     */
    public function index()
    {
        $suppliers = Supplier::orderBy('name')->get();
        return view('admin.suppliers', compact('suppliers'));
    }

    /**
     * Cria um novo fornecedor
     */
    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'name'    => 'required|string|max:255',
            'email'   => 'nullable|email',
            'phone'   => 'nullable|string|max:50',
            'address' => 'nullable|string|max:255',
        ]);

        Supplier::create([
            'name'    => $request->name,
            'email'   => $request->email,
            'phone'   => $request->phone,
            'address' => $request->address,
            'active'  => $request->has('active') ? true : false,
        ]);

        return redirect()->route('admin.suppliers')
                         ->with('success', 'Fornecedor criado com sucesso!');
    }

    /**
     * Atualiza um fornecedor existente
     */
    public function update(Request $request, Supplier $supplier): RedirectResponse
    {
        $request->validate([
            'name'    => 'required|string|max:255',
            'email'   => 'nullable|email',
            'phone'   => 'nullable|string|max:50',
            'address' => 'nullable|string|max:255',
        ]);

        $data = $request->only('name', 'email', 'phone', 'address');
        $data['active'] = $request->has('active') ? true : false;

        $supplier->update($data);

        return redirect()->route('admin.suppliers')
                         ->with('success', 'Fornecedor atualizado com sucesso!');
    }

    /**
     * Exclui um fornecedor
     */
    public function destroy(Supplier $supplier): RedirectResponse
    {
        $supplier->delete();

        return redirect()->route('admin.suppliers')
                         ->with('success', 'Fornecedor removido com sucesso!');
    }
}
