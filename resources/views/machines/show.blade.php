@extends('layouts.app')

@section('content')
<meta http-equiv="refresh" content="10">

<a href="{{ route('machines.index') }}" class="btn btn-secondary btn-sm mb-3">Retour</a>
<h4>{{ $machine->name }} ({{ $machine->ip_address }})</h4>

<div class="card"><div class="card-body">
    <canvas id="chart" height="100"></canvas>
</div></div>

<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js"></script>
<script>
    const data = @json($metrics);

    new Chart(document.getElementById('chart'), {
        type: 'line',
        data: {
            labels: data.map(m => new Date(m.created_at).toLocaleTimeString()),
            datasets: [
                { label: 'CPU %', data: data.map(m => m.cpu), borderColor: 'blue' },
                { label: 'RAM %', data: data.map(m => m.ram), borderColor: 'red' },
                { label: 'Disque %', data: data.map(m => m.disk), borderColor: 'green' }
            ]
        },
        options: {
            animation: false,
            scales: { y: { min: 0, max: 100 } }
        }
    });
</script>
@endsection