@extends('layouts.app')

@section('content')
<div class="card border-0 shadow-sm">
    <div class="card-header bg-white py-3">
        <h5 class="mb-0 fw-bold">Registrar Venta</h5>
    </div>
    <div class="card-body">
        <form action="{{ route('sales.store') }}" method="POST">
            @csrf
            <div class="row g-3 mb-4">
                <div class="col-md-6">
                    <label class="form-label">Canal de Venta</label>
                    <input type="text" name="channel" class="form-control" value="Facebook Marketplace" required>
                </div>
                <div class="col-md-6">
                    <label class="form-label">Fecha de Venta</label>
                    <input type="date" name="sale_date" class="form-control" value="{{ date('Y-m-d') }}" required>
                </div>
            </div>

            <h6 class="fw-bold mb-3">Artículos Vendidos</h6>
            
            <div id="sale-items-container">
                <div class="row g-2 mb-2 item-row align-items-end">
                    <div class="col-md-5">
                        <label class="form-label small">Producto</label>
                        <select name="items[0][product_id]" class="form-select product-select" required>
                            <option value="">Selecciona un producto disponible...</option>
                            @foreach($products as $product)
                                <option value="{{ $product->id }}" data-price="{{ $product->suggested_price }}">
                                    {{ $product->name }} (Stock: {{ $product->stock }})
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label small">Cantidad</label>
                        <input type="number" name="items[0][quantity]" class="form-control" min="1" value="1" required>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label small">Precio de Venta Unitario ($)</label>
                        <input type="number" step="0.01" name="items[0][unit_price]" class="form-control price-input" placeholder="0.00" required>
                    </div>
                    <div class="col-md-1">
                        <button type="button" class="btn btn-outline-danger w-100 remove-row" disabled>
                            <i class="bi bi-trash"></i>
                        </button>
                    </div>
                </div>
            </div>

            <button type="button" class="btn btn-sm btn-outline-secondary mt-2 mb-4" id="add-sale-row">
                <i class="bi bi-plus-lg"></i> Agregar otro artículo
            </button>

            <div class="d-flex justify-content-end gap-2 border-top pt-3">
                <a href="{{ route('sales.index') }}" class="btn btn-light">Cancelar</a>
                <button type="submit" class="btn btn-success">Confirmar Venta</button>
            </div>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script>
    let saleRowIndex = 1;

    function attachSelectListener(row) {
        const select = row.querySelector('.product-select');
        const priceInput = row.querySelector('.price-input');
        select.addEventListener('change', function() {
            const selectedOption = this.options[this.selectedIndex];
            const price = selectedOption.getAttribute('data-price');
            if (price) {
                priceInput.value = price;
            }
        });
    }

    attachSelectListener(document.querySelector('.item-row'));

    document.getElementById('add-sale-row').addEventListener('click', function() {
        const container = document.getElementById('sale-items-container');
        const firstRow = container.querySelector('.item-row');
        const newRow = firstRow.cloneNode(true);

        newRow.querySelectorAll('input, select').forEach(input => {
            input.name = input.name.replace(/\[\d+\]/, `[${saleRowIndex}]`);
            if (input.tagName === 'INPUT') {
                input.value = input.type === 'number' && input.name.includes('quantity') ? '1' : '';
            } else {
                input.selectedIndex = 0;
            }
        });

        const deleteBtn = newRow.querySelector('.remove-row');
        deleteBtn.disabled = false;
        deleteBtn.addEventListener('click', () => newRow.remove());

        attachSelectListener(newRow);
        container.appendChild(newRow);
        saleRowIndex++;
    });
</script>
@endpush