@extends('layouts.app')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h3 class="mb-0">{{ $machine->name }}</h3>
        <small class="text-secondary">{{ $machine->ip_address }} · {{ $machine->os }}</small>
    </div>
    <a href="{{ route('machines.pdf', $machine) }}" class="btn btn-primary btn-sm ms-auto me-2">Exporter PDF</a>
    <a href="{{ route('machines.index') }}" class="btn btn-outline-light btn-sm">← Retour</a>
</div>

<form method="POST" action="{{ route('machines.ping', $machine) }}" class="d-flex align-items-center gap-3 mb-4">
    @csrf
    <button class="btn btn-outline-info btn-sm">Tester la connexion (Ping)</button>
    @if (session('ping'))
        <span>{{ session('ping') }}</span>
    @endif
</form>

@can('admin')
    <div class="card p-3 mb-4">
        <span class="text-secondary mb-2">Commande de l'agent pour cette machine :</span>
        <code>powershell -ExecutionPolicy Bypass -File agent.ps1 -Token {{ $machine->token }} -Server {{ url('/') }}</code>
        <a href="{{ asset('agent.ps1') }}" download class="mt-2">Télécharger l'agent</a>
    </div>
@endcan

<div class="row g-3 mb-4">
    @foreach (['cpu' => ['CPU', 'text-info'], 'ram' => ['RAM', 'text-danger'], 'disk' => ['Disque', 'text-success']] as $key => [$label, $color])
        <div class="col-md-4">
            <div class="card p-3">
                <span class="text-secondary">{{ $label }}</span>
                <span class="stat-number {{ $color }}" id="{{ $key }}">-</span>
            </div>
        </div>
    @endforeach
</div>

<div class="card p-3 mb-4">
    <div style="position: relative; height: 380px;">
        <canvas id="chart"></canvas>
    </div>
</div>

<div class="card p-3 mb-4">
    <h5>Top 5 des processus (RAM)</h5>
    <table class="table mb-0">
        <thead><tr><th>Processus</th><th>Mémoire</th></tr></thead>
        <tbody id="processes"></tbody>
    </table>
</div>

<div class="card p-3">
    <h5>Applications ouvertes</h5>
    <p class="mb-0" id="apps">-</p>
</div>

<div id="data" data-metrics="{{ json_encode($metrics) }}"></div>

<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js"></script>
<script>
    Chart.defaults.color = '#9aa7c7';
    Chart.defaults.borderColor = '#26304d';

    const series = [['cpu', 'CPU %', '#38bdf8'], ['ram', 'RAM %', '#f87171'], ['disk', 'Disque %', '#4ade80']];

    const chart = new Chart(document.getElementById('chart'), {
        type: 'line',
        data: {
            labels: [],
            datasets: series.map(([, label, color]) => ({
                label, data: [], borderColor: color, backgroundColor: color, tension: .35, pointRadius: 2
            }))
        },
        options: { animation: false, maintainAspectRatio: false, scales: { y: { min: 0, max: 100 } } }
    });

    function draw(metrics) {
        const last = metrics.at(-1);
        chart.data.labels = metrics.map(m => new Date(m.created_at).toLocaleTimeString());

        series.forEach(([key], i) => {
            chart.data.datasets[i].data = metrics.map(m => m[key]);
            document.getElementById(key).textContent = last ? last[key] + ' %' : '-';
        });
        chart.update();

        const body = document.getElementById('processes');
        body.replaceChildren();
        (last?.processes ?? []).forEach(p => {
            const row = body.insertRow();
            row.insertCell().textContent = p.name;
            row.insertCell().textContent = p.ram + ' Mo';
        });

        document.getElementById('apps').textContent = (last?.apps ?? []).join(' · ') || 'Aucune';
    }

    const read = page => JSON.parse(page.getElementById('data').dataset.metrics);

    draw(read(document));

    setInterval(async () => {
        const response = await fetch(window.location.href);
        if (response.redirected) return window.location.reload();
        if (!response.ok) return;

        draw(read(new DOMParser().parseFromString(await response.text(), 'text/html')));
    }, 5000);
</script>
@endsection