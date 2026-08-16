@extends('layouts.app')

@section('content')
<div class="row g-3 mb-4">
    <!-- Tarjetas de Métricas -->
    <div class="col-md-3">
        <div class="card border-0 shadow-sm bg-primary text-white">
            <div class="card-body">
                <h6 class="text-white-50 text-uppercase fw-semibold mb-1">Ingresos Totales</h6>
                <h3 class="mb-0">${{ number_format($totalRevenue, 2) }}</h3>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card border-0 shadow-sm bg-secondary text-white">
            <div class="card-body">
                <h6 class="text-white-50 text-uppercase fw-semibold mb-1">Costo Vendido</h6>
                <h3 class="mb-0">${{ number_format($totalCostSold, 2) }}</h3>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card border-0 shadow-sm bg-success text-white">
            <div class="card-body">
                <h6 class="text-white-50 text-uppercase fw-semibold mb-1">Ganancia Neta</h6>
                <h3 class="mb-0">${{ number_format($totalProfit, 2) }}</h3>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card border-0 shadow-sm bg-info text-white">
            <div class="card-body">
                <h6 class="text-white-50 text-uppercase fw-semibold mb-1">Stock Valorizado</h6>
                <h3 class="mb-0">${{ number_format($inventoryValue, 2) }}</h3>
            </div>
        </div>
    </div>
</div>

<div class="row g-4">
    <!-- Estado de Stock de Productos -->
    <div class="col-lg-6">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
                <h5 class="mb-0 fw-bold">Stock Actual</h5>
                <a href="{{ route('products.create') }}" class="btn btn-sm btn-outline-primary">+ Producto</a>
            </div>
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>Producto</th>
                            <th class="text-center">Stock Disp.</th>
                            <th class="text-end">Precio Sugerido</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($products as $product)
                            <tr>
                                <td class="fw-semibold">{{ $product->name }}</td>
                                <td class="text-center">
                                    <span class="badge {{ $product->stock > 0 ? 'bg-success' : 'bg-danger' }}">
                                        {{ $product->stock }} unids
                                    </span>
                                </td>
                                <td class="text-end">${{ number_format($product->suggested_price, 2) }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="3" class="text-center text-muted py-3">No hay productos registrados.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Últimas Ventas -->
    <div class="col-lg-6">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white py-3">
                <h5 class="mb-0 fw-bold">Últimas Ventas</h5>
            </div>
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>Fecha</th>
                            <th>Artículos</th>
                            <th class="text-end">Ganancia</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($recentSales as $sale)
                            <tr>
                                <td>{{ \Carbon\Carbon::parse($sale->sale_date)->format('d/m/Y') }}</td>
                                <td>
                                    @foreach($sale->items as $item)
                                        <small class="d-block text-muted">
                                            {{ $item->quantity }}x {{ $item->product->name }} (@ ${{ number_format($item->unit_price, 2) }})
                                        </small>
                                    @endforeach
                                </td>
                                <td class="text-end fw-bold text-success">
                                    +${{ number_format($sale->items->sum('profit'), 2) }}
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="3" class="text-center text-muted py-3">Aún no hay ventas registradas.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection