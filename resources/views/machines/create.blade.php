@extends('layouts.app')

@section('content')
<h4>Nouvelle machine</h4>

@if ($errors->any())
    <div class="alert alert-danger">{{ $errors->first() }}</div>
@endif

<form method="POST" action="{{ route('machines.store') }}">
    @csrf
    <input name="name" class="form-control mb-2" placeholder="Nom" value="{{ old('name') }}">
    <input name="ip_address" class="form-control mb-2" placeholder="Adresse IP" value="{{ old('ip_address') }}">
    <input name="os" class="form-control mb-2" placeholder="Système (Windows, Linux...)" value="{{ old('os') }}">
    <button class="btn btn-success">Enregistrer</button>
</form>
@endsection