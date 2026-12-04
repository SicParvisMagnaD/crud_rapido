<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Laravel - Laboratorio MVC UTP</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    <nav class="navbar navbar-expand-lg navbar-light bg-white shadow-sm">
        <div class="container">
            <a class="navbar-brand fw-bold" href="{{ url('/') }}">Laravel MVC - UTP</a>
            <div class="ms-auto">
                @if (Route::has('login'))
                    @auth
                        <a href="{{ url('/home') }}" class="btn btn-outline-primary btn-sm">Dashboard</a>
                    @else
                        <a href="{{ route('login') }}" class="btn btn-outline-primary btn-sm me-2">Login</a>
                        @if (Route::has('register'))
                            <a href="{{ route('register') }}" class="btn btn-primary btn-sm">Register</a>
                        @endif
                    @endauth
                @endif
            </div>
        </div>
    </nav>

    <div class="container py-5">
        <div class="row justify-content-center">
            <div class="col-md-8 text-center">
                <div class="card shadow-sm border-0 p-5">
                    <h1 class="display-6 fw-bold mb-3">Bienvenido a Laravel</h1>
                    <p class="text-muted mb-4">
                        Universidad Tecnológica de Panamá - Facultad de Ingeniería de Sistemas Computacionales<br>
                        Desarrollo Web | Patrón Modelo-Vista-Controlador (MVC)
                    </p>
                    <div>
                        @auth
                            <a href="{{ url('/home') }}" class="btn btn-primary">Ir al Panel</a>
                            <a href="{{ url('/products') }}" class="btn btn-success ms-2">Ir a Productos (CRUD)</a>
                        @else
                            <a href="{{ route('login') }}" class="btn btn-primary me-2">Iniciar Sesión</a>
                            <a href="{{ route('register') }}" class="btn btn-outline-secondary">Registrarse</a>
                        @endauth
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
