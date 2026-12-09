@extends('layouts.app')

@section('title', 'Iniciar sesión')

@section('content')
    <div class="card">
        <h1>Iniciar sesión</h1>

        @if ($errors->any())
            <div class="error-box">
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="{{ route('login.submit') }}">
            @csrf

            <div class="form-group">
                <label for="email">Correo electrónico</label>
                <input
                    id="email"
                    type="email"
                    name="email"
                    value="{{ old('email') }}"
                    required
                    autofocus
                >
            </div>

            <div class="form-group">
                <label for="password">Contraseña</label>
                <input
                    id="password"
                    type="password"
                    name="password"
                    required
                >
            </div>

            <button type="submit" class="btn btn-primary full-width">Entrar</button>
        </form>

        <div class="form-footer">
            ¿No tienes cuenta? <a href="{{ route('register') }}">Crear cuenta</a>
        </div>
    </div>
@endsection
