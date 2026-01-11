@extends('layouts.app')

@section('content')
<div class="container-fluid mt-3">
    <div class="card">

        <div class="card-header d-flex justify-content-between align-items-center">
            <h5 class="mb-0">Gerenciar Stock</h5>
            <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#createStockModal">
                Adicionar Stock
            </button>
        </div>

        <div class="card-body table-responsive">
            <table class="table table-striped table-hover">
                <thead class="table-dark">
                    <tr>
                        <th>#</th>
                        <th>Produto</th>
                        <th>Lote</th>
                        <th>Quantidade</th>
                        <th>Tipo</th>
                        <th>Data</th>
                        <th>Ações</th>
                    </tr>
                </thead>
                <tbody>
                @foreach($stocks as $stock)
                    <tr>
                        <td>{{ $stock->id }}</td>
                        <td>{{ $stock->product->name }}</td>
                        <td>{{ $stock->lote }}</td>
                        <td>{{ $stock->quantity }}</td>
                        <td>{{ ucfirst($stock->type) }}</td>
                        <td>{{ $stock->created_at->format('d/m/Y H:i') }}</td>
                        <td>
                            <button class="btn btn-sm btn-warning"
                                    data-bs-toggle="modal"
                                    data-bs-target="#editStockModal{{ $stock->id }}">
                                Editar
                            </button>
                        </td>
                    </tr>

                    {{-- MODAL EDITAR --}}
                    <div class="modal fade" id="editStockModal{{ $stock->id }}" tabindex="-1">
                        <div class="modal-dialog">
                            <form action="{{ route('admin.stock.update', $stock) }}" method="POST">
                                @csrf
                                @method('PUT')
                                <div class="modal-content">
                                    <div class="modal-header">
                                        <h5 class="modal-title">Editar Stock</h5>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                    </div>

                                    <div class="modal-body">
                                        <div class="mb-3">
                                            <label class="form-label">Produto</label>
                                            <select class="form-select product-edit"
                                                    data-target="lote_edit_{{ $stock->id }}"
                                                    required>
                                                @foreach($products as $product)
                                                    <option value="{{ $product->id }}"
                                                        data-lote="{{ $product->lote }}"
                                                        {{ $product->id == $stock->product_id ? 'selected' : '' }}>
                                                        {{ $product->name }}
                                                    </option>
                                                @endforeach
                                            </select>
                                        </div>

                                        <div class="mb-3">
                                            <label class="form-label">Lote</label>
                                            <select name="lote" id="lote_edit_{{ $stock->id }}"
                                                    class="form-select" required>
                                                <option value="{{ $stock->lote }}">
                                                    {{ $stock->lote }}
                                                </option>
                                            </select>
                                        </div>

                                        <div class="mb-3">
                                            <label class="form-label">Quantidade</label>
                                            <input type="number" name="quantity"
                                                   class="form-control"
                                                   value="{{ $stock->quantity }}"
                                                   min="1" required>
                                        </div>

                                        <div class="mb-3">
                                            <label class="form-label">Tipo</label>
                                            <select name="type" class="form-select" required>
                                                <option value="entrada" {{ $stock->type=='entrada'?'selected':'' }}>Entrada</option>
                                                <option value="saida"   {{ $stock->type=='saida'?'selected':'' }}>Saída</option>
                                            </select>
                                        </div>
                                    </div>

                                    <div class="modal-footer">
                                        <button class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                                        <button class="btn btn-primary">Salvar</button>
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

{{-- MODAL CRIAR --}}
<div class="modal fade" id="createStockModal" tabindex="-1">
    <div class="modal-dialog">
        <form action="{{ route('admin.stock.store') }}" method="POST">
            @csrf
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Adicionar Stock</h5>
                    <button class="btn-close" data-bs-dismiss="modal"></button>
                </div>

                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">Produto</label>
                        <select id="product_new" name="product_id" class="form-select" required>
                            <option value="">-- Selecione --</option>
                            @foreach($products as $product)
                                <option value="{{ $product->id }}"
                                        data-lote="{{ $product->lote }}">
                                    {{ $product->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Lote</label>
                        <select id="lote_new" name="lote" class="form-select" required>
                            <option value="">-- Selecione o produto primeiro --</option>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Quantidade</label>
                        <input type="number" name="quantity" class="form-control" min="1" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Tipo</label>
                        <select name="type" class="form-select" required>
                            <option value="entrada">Entrada</option>
                            <option value="saida">Saída</option>
                        </select>
                    </div>
                </div>

                <div class="modal-footer">
                    <button class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                    <button class="btn btn-success">Adicionar</button>
                </div>
            </div>
        </form>
    </div>
</div>
@endsection

@section('scripts')
<script>
function atualizarLote(selectProduto, selectLote) {
    const option = selectProduto.selectedOptions[0];
    const lote = option.dataset.lote || '';
    selectLote.innerHTML = lote ? `<option value="${lote}">${lote}</option>` : '<option value="">-- Selecione o produto primeiro --</option>';
}

// Criar stock
document.getElementById('product_new').addEventListener('change', function () {
    atualizarLote(this, document.getElementById('lote_new'));
});

// Editar stock
document.querySelectorAll('.product-edit').forEach(select => {
    select.addEventListener('change', function () {
        const target = document.getElementById(this.dataset.target);
        atualizarLote(this, target);
    });
});
</script>
@endsection
