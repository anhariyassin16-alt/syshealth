@extends('layouts.app')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h3 class="mb-0">Tableau de bord</h3>
    @can('admin')
        <a href="{{ route('machines.create') }}" class="btn btn-primary">+ Ajouter une machine</a>
    @endcan
</div>

@include('machines.charts')

<div id="dashboard">
    <div class="row g-3 mb-4">
        @foreach ([['Machines', $stats['total'], 'text-info'], ['En ligne', $stats['online'], 'text-success'], ['Alertes actives', $stats['alerts'], 'text-danger']] as [$label, $value, $color])
            <div class="col-md-4">
                <div class="card p-3">
                    <span class="text-secondary">{{ $label }}</span>
                    <span class="stat-number {{ $color }}">{{ $value }}</span>
                </div>
            </div>
        @endforeach
    </div>

    <div class="row g-3">
        @forelse ($machines as $machine)
            <div class="col-md-6">
                <div class="card machine-card p-4 h-100">
                    <div class="d-flex justify-content-between">
                        <h5><a href="{{ route('machines.show', $machine) }}" class="text-decoration-none">{{ $machine->name }}</a></h5>
                        <span class="badge align-self-start {{ $machine->online ? 'text-bg-success' : 'text-bg-secondary' }}">
                            {{ $machine->online ? 'En ligne' : 'Hors ligne' }}
                        </span>
                    </div>
                    <small class="text-secondary mb-3">{{ $machine->ip_address }} · {{ $machine->os }}</small>

                    @php $score = $machine->score(); @endphp
                    @if ($score !== null)
                        <div class="mb-3">
                            <span class="stat-number {{ $score >= 75 ? 'text-success' : ($score >= 50 ? 'text-warning' : 'text-danger') }}">{{ $score }}/100</span>
                            <span class="text-secondary ms-2">{{ $score >= 75 ? 'Bon' : ($score >= 50 ? 'Moyen' : 'Critique') }}</span>
                        </div>
                    @endif

                    @foreach (['cpu' => ['CPU', 90], 'ram' => ['RAM', 85], 'disk' => ['Disque', 90]] as $key => [$label, $seuil])
                        @php $value = $machine->last?->$key ?? 0; @endphp
                        <div class="d-flex justify-content-between small">
                            <span>{{ $label }}</span><span>{{ $value }} %</span>
                        </div>
                        <div class="progress mb-3">
                            <div class="progress-bar {{ $value > $seuil ? 'bg-danger' : 'bg-success' }}" style="width: {{ $value }}%"></div>
                        </div>
                    @endforeach

                    @foreach ($machine->openAlerts as $alert)
                        <div class="alert alert-danger d-flex justify-content-between align-items-center py-2">
                            <div>
                                <strong>{{ $alert->message }}</strong><br>
                                <small>{{ $alert->diagnostic }}</small>
                            </div>
                            <form method="POST" action="{{ route('alerts.resolve', $alert) }}">
                                @csrf
                                @method('PATCH')
                                <button class="btn btn-outline-light btn-sm">Résolue</button>
                            </form>
                        </div>
                    @endforeach

                    @can('admin')
                        <form method="POST" action="{{ route('machines.destroy', $machine) }}" class="mt-auto text-end"
                              onsubmit="return confirm('Supprimer cette machine ?')">
                            @csrf
                            @method('DELETE')
                            <button class="btn btn-link btn-sm text-danger">Supprimer</button>
                        </form>
                    @endcan
                </div>
            </div>
        @empty
            <div class="col-12"><div class="card p-4 text-center">Aucune machine</div></div>
        @endforelse
    </div>
</div>

<script>
    setInterval(async () => {
        const response = await fetch(window.location.href);
        if (response.redirected) return window.location.reload();
        if (!response.ok) return;

        const page = new DOMParser().parseFromString(await response.text(), 'text/html');
        document.getElementById('dashboard').innerHTML = page.getElementById('dashboard').innerHTML;
    }, 5000);
</script>
@endsection