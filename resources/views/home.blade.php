@extends('layouts.app')

@section('title', 'Inicio - Sesiones')

@section('content')
    <div class="card">
        <h1>Bienvenido</h1>

        @if (session()->has('token'))
            <p style="margin: 0 0 0.75rem 0; color: #334155;">
                Has iniciado sesión correctamente como <strong>{{ session('name') }}</strong>.
            </p>
            <p style="margin: 0; font-size: 0.875rem; color: #64748b; word-break: break-all;">
                <strong>Token de sesión:</strong> {{ session('token') }}
            </p>
        @else
            <p style="margin: 0 0 1rem 0; color: #475569;">
                No hay ninguna sesión activa en este momento.
            </p>
            <a href="{{ route('login') }}" class="btn btn-primary full-width" style="text-align: center;">
                Ir a iniciar sesión
            </a>
        @endif
    </div>
@endsection
