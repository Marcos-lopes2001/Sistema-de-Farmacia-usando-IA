{{-- resources/views/admin/products.blade.php --}}
@extends('layouts.app')

@section('content')
<div class="container-fluid mt-3">
    <div class="row">
        <div class="col-12">

            {{-- Mensagens --}}
            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif

            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h5 class="mb-0">Gerenciar Produtos</h5>
                    <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#createProductModal">
                        Criar Produto
                    </button>
                </div>

                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-striped table-hover">
                            <thead class="table-dark">
                                <tr>
                                    <th>#</th>
                                    <th>Produto</th>
                                    <th>Código</th>
                                    <th>Lote</th>
                                    <th>Fornecedor</th>
                                    <th>Categoria</th>
                                    <th>Preço Unit.</th>
                                    <th>Preço Caixa</th>
                                    <th>Unid/Caixa</th>
                                    <th>Ativo</th>
                                    <th>Ações</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($products as $product)
                                    <tr>
                                        <td>{{ $product->getKey() }}</td>
                                        <td>{{ $product->name }}</td>
                                        <td>{{ $product->barcode }}</td>
                                        <td>{{ $product->lote }}</td>
                                        <td>{{ $product->supplier->name }}</td>
                                        <td>{{ $product->category->name }}</td>
                                        <td>{{ number_format($product->unit_price,2) }}</td>
                                        <td>{{ number_format($product->box_price,2) }}</td>
                                        <td>{{ $product->units_per_box }}</td>
                                        <td>
                                            @if($product->active)
                                                <span class="badge bg-success">Sim</span>
                                            @else
                                                <span class="badge bg-secondary">Não</span>
                                            @endif
                                        </td>
                                        <td>
                                            <button class="btn btn-sm btn-warning" data-bs-toggle="modal" data-bs-target="#editProductModal{{ $product->getKey() }}">Editar</button>

                                            <form action="{{ route('admin.products.destroy', $product) }}" method="POST" class="d-inline-block" onsubmit="return confirm('Deseja realmente excluir este produto?');">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-sm btn-danger">Excluir</button>
                                            </form>
                                        </td>
                                    </tr>

                                    {{-- Modal Editar Produto --}}
                                    <div class="modal fade" id="editProductModal{{ $product->getKey() }}" tabindex="-1" aria-hidden="true">
                                        <div class="modal-dialog">
                                            <form action="{{ route('admin.products.update', $product) }}" method="POST">
                                                @csrf
                                                @method('PUT')
                                                <div class="modal-content">
                                                    <div class="modal-header">
                                                        <h5 class="modal-title">Editar Produto</h5>
                                                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                                    </div>
                                                    <div class="modal-body">
                                                        <div class="mb-3">
                                                            <label class="form-label">Produto</label>
                                                            <input type="text" name="name" class="form-control" value="{{ $product->name }}" required>
                                                        </div>
                                                        <div class="mb-3">
                                                            <label class="form-label">Código de Barras</label>
                                                            <input type="text" name="barcode" class="form-control" value="{{ $product->barcode }}" required>
                                                        </div>
                                                        <div class="mb-3">
                                                            <label class="form-label">Lote</label>
                                                            <input type="text" name="lote" class="form-control" value="{{ $product->lote }}" required>
                                                        </div>
                                                        <div class="mb-3">
                                                            <label class="form-label">Fornecedor</label>
                                                            <select name="supplier_id" class="form-select" required>
                                                                @foreach($suppliers as $supplier)
                                                                    <option value="{{ $supplier->id }}" @if($product->supplier_id === $supplier->id) selected @endif>{{ $supplier->name }}</option>
                                                                @endforeach
                                                            </select>
                                                        </div>
                                                        <div class="mb-3">
                                                            <label class="form-label">Categoria</label>
                                                            <select name="category_id" class="form-select" required>
                                                                @foreach($categories as $category)
                                                                    <option value="{{ $category->id }}" @if($product->category_id === $category->id) selected @endif>{{ $category->name }}</option>
                                                                @endforeach
                                                            </select>
                                                        </div>
                                                        <div class="mb-3">
                                                            <label class="form-label">Preço Unitário</label>
                                                            <input type="number" name="unit_price" class="form-control" step="0.01" value="{{ $product->unit_price }}" required>
                                                        </div>
                                                        <div class="mb-3">
                                                            <label class="form-label">Preço Caixa</label>
                                                            <input type="number" name="box_price" class="form-control" step="0.01" value="{{ $product->box_price }}" required>
                                                        </div>
                                                        <div class="mb-3">
                                                            <label class="form-label">Unidades por Caixa</label>
                                                            <input type="number" name="units_per_box" class="form-control" value="{{ $product->units_per_box }}" required>
                                                        </div>
                                                        <div class="form-check form-switch">
                                                            <input type="checkbox" class="form-check-input" name="active" value="1" @if($product->active) checked @endif>
                                                            <label class="form-check-label">Ativo</label>
                                                        </div>
                                                    </div>
                                                    <div class="modal-footer">
                                                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                                                        <button type="submit" class="btn btn-primary">Salvar Alterações</button>
                                                    </div>
                                                </div>
                                            </form>
                                        </div>
                                    </div>

                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- Modal Criar Produto --}}
<div class="modal fade" id="createProductModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <form action="{{ route('admin.products.store') }}" method="POST">
            @csrf
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Criar Produto</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">Produto</label>
                        <input type="text" name="name" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Código de Barras</label>
                        <input type="text" name="barcode" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Lote</label>
                        <input type="text" name="lote" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Fornecedor</label>
                        <select name="supplier_id" class="form-select" required>
                            @foreach($suppliers as $supplier)
                                <option value="{{ $supplier->id }}">{{ $supplier->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Categoria</label>
                        <select name="category_id" class="form-select" required>
                            @foreach($categories as $category)
                                <option value="{{ $category->id }}">{{ $category->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Preço Unitário</label>
                        <input type="number" name="unit_price" class="form-control" step="0.01" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Preço Caixa</label>
                        <input type="number" name="box_price" class="form-control" step="0.01" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Unidades por Caixa</label>
                        <input type="number" name="units_per_box" class="form-control" required>
                    </div>
                    <div class="form-check form-switch mb-3">
                        <input type="checkbox" class="form-check-input" name="active" checked>
                        <label class="form-check-label">Ativo</label>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                    <button type="submit" class="btn btn-success">Criar Produto</button>
                </div>
            </div>
        </form>
    </div>
</div>
@endsection

@section('scripts')
<script>
    // JS opcional
</script>
@endsection
