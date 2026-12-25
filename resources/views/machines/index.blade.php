@extends('layouts.app')

@section('content')
<meta http-equiv="refresh" content="10">

<a href="{{ route('machines.create') }}" class="btn btn-primary mb-3">Ajouter une machine</a>

<table class="table table-bordered bg-white">
    <tr><th>Nom</th><th>IP</th><th>OS</th><th>CPU</th><th>RAM</th><th>Disque</th><th>Alertes</th><th>Action</th></tr>
    @forelse ($machines as $machine)
        @php $m = $machine->metrics()->latest('id')->first(); @endphp
        <tr>
            <td><a href="{{ route('machines.show', $machine) }}">{{ $machine->name }}</a></td>
            <td>{{ $machine->ip_address }}</td>
            <td>{{ $machine->os }}</td>
            <td>{{ $m ? $m->cpu.' %' : '-' }}</td>
            <td>{{ $m ? $m->ram.' %' : '-' }}</td>
            <td>{{ $m ? $m->disk.' %' : '-' }}</td>
            <td>
                @forelse ($machine->alerts()->where('resolved', false)->get() as $alert)
                    <div class="text-danger">{{ $alert->message }}</div>
                    <small>{{ $alert->diagnostic }}</small>
                    <form method="POST" action="{{ route('alerts.resolve', $alert) }}" class="mb-2">
                        @csrf
                        @method('PATCH')
                        <button class="btn btn-outline-success btn-sm">Résolue</button>
                    </form>
                @empty
                    <span class="text-success">OK</span>
                @endforelse
            </td>
            <td>
                <form method="POST" action="{{ route('machines.destroy', $machine) }}">
                    @csrf
                    @method('DELETE')
                    <button class="btn btn-danger btn-sm">Supprimer</button>
                </form>
            </td>
        </tr>
    @empty
        <tr><td colspan="8">Aucune machine</td></tr>
    @endforelse
</table>
@endsection