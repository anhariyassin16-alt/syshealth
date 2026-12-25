@extends('layouts.app')

@section('content')
<div class="card mx-auto" style="max-width: 520px;">
    <div class="card-body p-4">
        <h3 class="mb-1">Nouvelle machine</h3>
        <p class="text-secondary mb-4">Ajoutez un système à surveiller.</p>

        @if ($errors->any())
            <div class="alert alert-danger">{{ $errors->first() }}</div>
        @endif

        <form method="POST" action="{{ route('machines.store') }}">
            @csrf
            <label class="form-label">Nom</label>
            <input name="name" class="form-control mb-3" placeholder="PC-Bureau" value="{{ old('name') }}" required>

            <label class="form-label">Adresse IP</label>
            <input name="ip_address" class="form-control mb-3" placeholder="192.168.1.10" value="{{ old('ip_address') }}" required>

            <label class="form-label">Système d'exploitation</label>
            <select name="os" class="form-select mb-4">
                @foreach (['Windows', 'Linux', 'macOS'] as $os)
                    <option @selected(old('os') === $os)>{{ $os }}</option>
                @endforeach
            </select>

            <div class="d-flex gap-2">
                <button class="btn btn-primary flex-fill">Enregistrer</button>
                <a href="{{ route('machines.index') }}" class="btn btn-outline-light">Annuler</a>
            </div>
        </form>
    </div>
</div>
@endsection