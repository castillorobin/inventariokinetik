@extends('layouts.app')

@section('content')
<div class="card border-0 shadow-sm">
    <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
        <h5 class="mb-0 fw-bold">Historial de Compras</h5>
        <a href="{{ route('purchases.create') }}" class="btn btn-primary btn-sm">+ Nueva Compra</a>
    </div>
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th>Fecha</th>
                    <th>Proveedor</th>
                    <th>Detalle de Productos</th>
                    <th class="text-end">Costo de Envío</th>
                </tr>
            </thead>
            <tbody>
                @forelse($purchases as $purchase)
                    <tr>
                        <td>{{ \Carbon\Carbon::parse($purchase->purchase_date)->format('d/m/Y') }}</td>
                        <td><span class="badge bg-light text-dark border">{{ $purchase->supplier }}</span></td>
                        <td>
                            @foreach($purchase->items as $item)
                                <div class="small">
                                    <strong>{{ $item->product->name }}</strong>: {{ $item->quantity }} unids a ${{ number_format($item->unit_cost, 2) }}
                                    <span class="text-muted">(Restantes: {{ $item->quantity_remaining }})</span>
                                </div>
                            @endforeach
                        </td>
                        <td class="text-end">${{ number_format($purchase->shipping_cost, 2) }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" class="text-center text-muted py-3">No hay compras registradas.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection