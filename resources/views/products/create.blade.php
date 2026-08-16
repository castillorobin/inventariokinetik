@extends('layouts.app')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-6">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white py-3">
                <h5 class="mb-0 fw-bold">Registrar Nuevo Producto</h5>
            </div>
            <div class="card-body">
                <form action="{{ route('products.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label">Nombre del Producto</label>
                        <input type="text" name="name" class="form-control" placeholder="Ej. Micrófono inalámbrico doble Tipo C" value="{{ old('name') }}" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Código / SKU (Opcional)</label>
                        <input type="text" name="sku" class="form-control" placeholder="Ej. MIC-K8-C" value="{{ old('sku') }}">
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Precio de Venta Sugerido ($)</label>
                        <input type="number" step="0.01" name="suggested_price" class="form-control" placeholder="0.00" value="{{ old('suggested_price') }}">
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Foto del Producto (Opcional)</label>
                        <input type="file" name="image" class="form-control" accept="image/*">
                        <div class="form-text">Formatos admitidos: JPG, PNG, WEBP (Máx. 2MB).</div>
                    </div>

                    <div class="d-flex justify-content-end gap-2">
                        <a href="{{ route('products.index') }}" class="btn btn-light">Cancelar</a>
                        <button type="submit" class="btn btn-primary">Guardar Producto</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection