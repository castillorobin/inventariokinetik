@extends('layouts.app')

@section('content')
<div class="card border-0 shadow-sm">
    <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
        <h5 class="mb-0 fw-bold">Historial de Ventas</h5>
        <a href="{{ route('sales.create') }}" class="btn btn-success btn-sm">+ Registrar Venta</a>
    </div>
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th>Fecha</th>
                    <th>Canal</th>
                    <th>Artículos Vendidos</th>
                    <th class="text-end">Total Venta</th>
                    <th class="text-end">Ganancia Neta</th>
                </tr>
            </thead>
            <tbody>
                @forelse($sales as $sale)
                    <tr>
                        <td>{{ \Carbon\Carbon::parse($sale->sale_date)->format('d/m/Y') }}</td>
                        <td><span class="badge bg-info text-dark">{{ $sale->channel }}</span></td>
                        <td>
                            @foreach($sale->items as $item)
                                <div class="small">
                                    {{ $item->quantity }}x {{ $item->product->name }} (Costo base: ${{ number_format($item->unit_cost, 2) }})
                                </div>
                            @endforeach
                        </td>
                        <td class="text-end fw-semibold">
                            ${{ number_format($sale->items->sum(fn($i) => $i->unit_price * $i->quantity), 2) }}
                        </td>
                        <td class="text-end fw-bold text-success">
                            +${{ number_format($sale->items->sum('profit'), 2) }}
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="text-center text-muted py-3">No hay ventas registradas.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection