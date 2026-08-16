@extends('layouts.app')

@section('content')
<div class="card border-0 shadow-sm">
    <div class="card-header bg-white py-3">
        <h5 class="mb-0 fw-bold">Registrar Compra de Lote</h5>
    </div>
    <div class="card-body">
        <form action="{{ route('purchases.store') }}" method="POST">
            @csrf
            <div class="row g-3 mb-4">
                <div class="col-md-4">
                    <label class="form-label">Proveedor / Tienda</label>
                    <input type="text" name="supplier" class="form-control" value="Temu" required>
                </div>
                <div class="col-md-4">
                    <label class="form-label">Fecha de Compra</label>
                    <input type="date" name="purchase_date" class="form-control" value="{{ date('Y-m-d') }}" required>
                </div>
                <div class="col-md-4">
                    <label class="form-label">Costo de Envío ($)</label>
                    <input type="number" step="0.01" name="shipping_cost" class="form-control" value="0.00">
                </div>
            </div>

            <h6 class="fw-bold mb-3">Detalle de Productos Comprados</h6>
            
            <div id="items-container">
                <div class="row g-2 mb-2 item-row align-items-end">
                    <div class="col-md-5">
                        <label class="form-label small">Producto</label>
                        <select name="items[0][product_id]" class="form-select" required>
                            <option value="">Selecciona un producto...</option>
                            @foreach($products as $product)
                                <option value="{{ $product->id }}">{{ $product->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label small">Cantidad</label>
                        <input type="number" name="items[0][quantity]" class="form-control" min="1" value="1" required>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label small">Costo Unitario ($)</label>
                        <input type="number" step="0.01" name="items[0][unit_cost]" class="form-control" placeholder="0.00" required>
                    </div>
                    <div class="col-md-1">
                        <button type="button" class="btn btn-outline-danger w-100 remove-row" disabled>
                            <i class="bi bi-trash"></i>
                        </button>
                    </div>
                </div>
            </div>

            <button type="button" class="btn btn-sm btn-outline-secondary mt-2 mb-4" id="add-row">
                <i class="bi bi-plus-lg"></i> Agregar otra fila
            </button>

            <div class="d-flex justify-content-end gap-2 border-top pt-3">
                <a href="{{ route('purchases.index') }}" class="btn btn-light">Cancelar</a>
                <button type="submit" class="btn btn-primary">Registrar Compra</button>
            </div>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script>
    let rowIndex = 1;
    document.getElementById('add-row').addEventListener('click', function() {
        const container = document.getElementById('items-container');
        const firstRow = container.querySelector('.item-row');
        const newRow = firstRow.cloneNode(true);

        newRow.querySelectorAll('input, select').forEach(input => {
            input.name = input.name.replace(/\[\d+\]/, `[${rowIndex}]`);
            if (input.tagName === 'INPUT') {
                input.value = input.type === 'number' && input.name.includes('quantity') ? '1' : '';
            } else {
                input.selectedIndex = 0;
            }
        });

        const deleteBtn = newRow.querySelector('.remove-row');
        deleteBtn.disabled = false;
        deleteBtn.addEventListener('click', () => newRow.remove());

        container.appendChild(newRow);
        rowIndex++;
    });
</script>
@endpush