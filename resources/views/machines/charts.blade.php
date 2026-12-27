@php
    $on = 0; $off = 0; $crit = 0;

    foreach (\App\Models\Machine::all() as $pc) {
        $last = $pc->metrics()->latest('id')->first();

        if (! $last || $last->created_at->lte(now()->subSeconds(30))) {
            $off++;
        } elseif ($pc->score() < 50) {
            $crit++;
        } else {
            $on++;
        }
    }

    $history = \App\Models\Metric::latest('id')->take(200)->get()->reverse()
        ->groupBy(fn ($m) => $m->created_at->format('H:i'));
    $labels = $history->keys();
    $cpu = $history->map(fn ($g) => round($g->avg('cpu')))->values();
    $ram = $history->map(fn ($g) => round($g->avg('ram')))->values();
@endphp

<div class="row g-3 mb-4">
    <div class="col-lg-4"><div class="card p-3"><h6>État du parc</h6>
        <div style="height: 250px;"><canvas id="etat"></canvas></div>
    </div></div>
    <div class="col-lg-8"><div class="card p-3"><h6>Moyenne CPU / RAM</h6>
        <div style="height: 250px;"><canvas id="moyenne"></canvas></div>
    </div></div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js"></script>
<script>
    Chart.defaults.color = '#9aa7c7';

    new Chart(document.getElementById('etat'), {
        type: 'doughnut',
        data: {
            labels: ['En ligne', 'Critique', 'Hors ligne'],
            datasets: [{ data: [{{ $on }}, {{ $crit }}, {{ $off }}], backgroundColor: ['#4ade80', '#f87171', '#64748b'], borderWidth: 0 }]
        },
        options: { maintainAspectRatio: false }
    });

    new Chart(document.getElementById('moyenne'), {
        type: 'line',
        data: {
            labels: @json($labels),
            datasets: [
                { label: 'CPU %', data: @json($cpu), borderColor: '#38bdf8', backgroundColor: '#38bdf833', fill: true, tension: .35 },
                { label: 'RAM %', data: @json($ram), borderColor: '#f87171', backgroundColor: '#f8717133', fill: true, tension: .35 }
            ]
        },
        options: { maintainAspectRatio: false, scales: { y: { min: 0, max: 100 } } }
    });
</script>