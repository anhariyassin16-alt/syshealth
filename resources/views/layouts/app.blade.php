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
        <div class="container-fluid px-4">
            <a class="navbar-brand" href="{{ url('/') }}">Sys<span>Health</span></a>
            @auth
                <div class="d-flex align-items-center gap-3">
                    <span class="text-secondary">{{ auth()->user()->name }} ({{ auth()->user()->role ?? 'technicien' }})</span>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button class="btn btn-outline-light btn-sm">Déconnexion</button>
                    </form>
                </div>
            @endauth
        </div>
    </nav>

    <div class="container-fluid px-4 pb-5">
        <div class="row g-4">
            @auth
                <aside class="col-md-3 col-lg-2">
                    <div class="card p-3 mb-3">
                        <a class="btn btn-link text-start text-decoration-none" href="{{ route('machines.index') }}">📊 Tableau de bord</a>
                        @can('admin')
                            <a class="btn btn-link text-start text-decoration-none" href="{{ route('machines.create') }}">➕ Ajouter machine</a>
                        @endcan
                        <a class="btn btn-link text-start text-decoration-none" href="{{ route('alerts.index') }}">🔔 Alertes</a>
                    </div>
                    <div class="card p-3">
                        <h6 class="text-secondary">Machines</h6>
                        @foreach (\App\Models\Machine::orderBy('name')->get() as $pc)
                            @php $online = $pc->metrics()->latest('id')->first()?->created_at->gt(now()->subSeconds(30)); @endphp
                            <a href="{{ route('machines.show', $pc) }}" class="d-block text-decoration-none py-1">
                                {{ $online ? '🟢' : '⚪' }} {{ $pc->name }}
                            </a>
                        @endforeach
                    </div>
                </aside>
            @endauth

            <main class="col">
                @yield('content')
            </main>
        </div>
    </div>
</body>
</html>