<!DOCTYPE html>
<html lang="fr" data-bs-theme="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>SysHealth</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="{{ asset('css/style.css') }}" rel="stylesheet">
</head>
<body>
    <nav class="navbar sticky-top mb-4">
        <div class="container">
            <a class="navbar-brand" href="{{ route('machines.index') }}">Sys<span>Health</span></a>
            @auth
                <div class="d-flex align-items-center gap-3">
                    <span class="text-secondary">{{ auth()->user()->name }}</span>
                    <a href="{{ route('alerts.index') }}" class="btn btn-link btn-sm text-decoration-none">Alertes</a>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button class="btn btn-outline-light btn-sm">Déconnexion</button>
                    </form>
                </div>
            @endauth
        </div>
    </nav>

    <main class="container pb-5">
        @yield('content')
    </main>
</body>
</html>