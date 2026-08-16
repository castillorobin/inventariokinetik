@extends('layouts.app')

@section('content')
<div class="row justify-content-center mt-5">
    <div class="col-md-4">
        <div class="card border-0 shadow-sm">
            <div class="card-body p-4">
                <div class="text-center mb-4">
                    <i class="bi bi-box-seam text-primary" style="font-size: 2.5rem;"></i>
                    <h4 class="fw-bold mt-2">Iniciar Sesión</h4>
                    <p class="text-muted small">Ingresa a tu sistema de inventario</p>
                </div>

                <form action="{{ route('login') }}" method="POST">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label">Correo Electrónico</label>
                        <input type="email" name="email" class="form-control" value="{{ old('email') }}" required autofocus>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Contraseña</label>
                        <input type="password" name="password" class="form-control" required>
                    </div>

                    <div class="mb-3 form-check">
                        <input type="checkbox" name="remember" class="form-check-input" id="remember">
                        <label class="form-check-label small text-muted" for="remember">Recordar sesión</label>
                    </div>

                    <button type="submit" class="btn btn-primary w-100 py-2 fw-semibold">Ingresar</button>
                </form>

                <div class="text-center mt-3">
                    <small class="text-muted">¿No tienes cuenta? <a href="{{ route('register') }}" class="text-decoration-none">Regístrate</a></small>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection