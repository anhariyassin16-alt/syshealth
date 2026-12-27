@extends('layouts.app')

@section('content')
<h3 class="mb-3">Historique des alertes</h3>

<div class="d-flex gap-2 mb-3">
    @foreach (['' => 'Toutes', 'actives' => 'Actives', 'resolues' => 'Résolues'] as $key => $label)
        <a href="{{ route('alerts.index', ['filtre' => $key]) }}"
           class="btn btn-sm {{ $filtre == $key ? 'btn-primary' : 'btn-outline-light' }}">{{ $label }}</a>
    @endforeach
</div>

<div class="card p-3 table-responsive">
    <table class="table mb-0">
        <tr><th>Date</th><th>Machine</th><th>Message</th><th>Diagnostic</th><th>État</th></tr>
        @forelse ($alerts as $alert)
            <tr>
                <td>{{ $alert->created_at->format('d/m/Y H:i') }}</td>
                <td>{{ $alert->machine->name }}</td>
               <td>
    <span class="badge {{ $alert->critique() ? 'text-bg-danger' : 'text-bg-warning' }}">
        {{ $alert->critique() ? 'Critique' : 'Avertissement' }}
    </span>
    {{ $alert->message }}
</td>
                <td>{{ $alert->diagnostic }}</td>
                <td>
                    <span class="badge {{ $alert->resolved ? 'text-bg-success' : 'text-bg-danger' }}">
                        {{ $alert->resolved ? 'Résolue' : 'Active' }}
                    </span>
                </td>
            </tr>
        @empty
            <tr><td colspan="5" class="text-center">Aucune alerte</td></tr>
        @endforelse
    </table>
</div>
@endsection