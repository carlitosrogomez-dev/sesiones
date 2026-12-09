<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Sesiones')</title>
    <style>
        *, *::before, *::after {
            box-sizing: border-box;
        }
        body {
            margin: 0;
            font-family: system-ui, -apple-system, "Segoe UI", Roboto, sans-serif;
            background-color: #f8fafc;
            color: #0f172a;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }
        header {
            background-color: #ffffff;
            border-bottom: 1px solid #e2e8f0;
            padding: 1rem 2rem;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 1rem;
        }
        .brand {
            font-size: 1.125rem;
            font-weight: 700;
            color: #0f172a;
            text-decoration: none;
        }
        nav {
            display: flex;
            align-items: center;
            gap: 0.75rem;
        }
        .greeting {
            font-weight: 500;
            color: #334155;
            margin-right: 0.25rem;
        }
        .btn {
            display: inline-block;
            padding: 0.5rem 1rem;
            border-radius: 0.375rem;
            font-size: 0.875rem;
            font-weight: 500;
            text-decoration: none;
            cursor: pointer;
            border: 1px solid transparent;
            transition: background-color 0.15s ease, border-color 0.15s ease;
        }
        .btn-outline {
            background-color: #ffffff;
            color: #0f172a;
            border-color: #cbd5e1;
        }
        .btn-outline:hover {
            background-color: #f1f5f9;
        }
        .btn-primary {
            background-color: #2563eb;
            color: #ffffff;
        }
        .btn-primary:hover {
            background-color: #1d4ed8;
        }
        .btn-danger {
            background-color: #dc2626;
            color: #ffffff;
        }
        .btn-danger:hover {
            background-color: #b91c1c;
        }
        main {
            flex: 1;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 2rem 1rem;
        }
        .card {
            background-color: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: 0.5rem;
            padding: 2rem;
            width: 100%;
            max-width: 420px;
            box-shadow: 0 1px 3px rgba(15, 23, 42, 0.06);
        }
        .card h1 {
            margin: 0 0 1.25rem 0;
            font-size: 1.5rem;
            font-weight: 700;
        }
        .form-group {
            margin-bottom: 1rem;
        }
        .form-group label {
            display: block;
            margin-bottom: 0.375rem;
            font-size: 0.875rem;
            font-weight: 500;
            color: #334155;
        }
        .form-group input {
            width: 100%;
            padding: 0.5rem 0.75rem;
            border: 1px solid #cbd5e1;
            border-radius: 0.375rem;
            font-size: 0.95rem;
        }
        .form-group input:focus {
            outline: 2px solid #93c5fd;
            border-color: #2563eb;
        }
        .error-box {
            background-color: #fef2f2;
            border: 1px solid #fecaca;
            color: #b91c1c;
            padding: 0.75rem 1rem;
            border-radius: 0.375rem;
            margin-bottom: 1rem;
            font-size: 0.875rem;
        }
        .error-box ul {
            margin: 0;
            padding-left: 1.15rem;
        }
        .form-footer {
            margin-top: 1rem;
            font-size: 0.875rem;
            color: #475569;
            text-align: center;
        }
        .form-footer a {
            color: #2563eb;
            text-decoration: none;
            font-weight: 500;
        }
        .form-footer a:hover {
            text-decoration: underline;
        }
        .full-width {
            width: 100%;
        }
    </style>
</head>
<body>
    <header>
        <a href="{{ route('home') }}" class="brand">Sesiones App</a>

        <nav>
            @if (! session()->has('token'))
                <a href="{{ route('login') }}" class="btn btn-outline">Iniciar sesión</a>
                <a href="{{ route('register') }}" class="btn btn-primary">Crear cuenta</a>
            @else
                <span class="greeting">Hola, {{ session('name') }}</span>
                <form method="POST" action="{{ route('logout') }}" style="margin: 0;">
                    @csrf
                    <button type="submit" class="btn btn-danger">Cerrar sesión</button>
                </form>
            @endif
        </nav>
    </header>

    <main>
        @yield('content')
    </main>
</body>
</html>
