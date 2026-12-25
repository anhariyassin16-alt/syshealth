@extends('layouts.app')

@section('content')
<div class="card mx-auto" style="max-width: 400px;">
    <div class="card-body">
        <h4 class="mb-3">Connexion</h4>

        @if ($errors->any())
            <div class="alert alert-danger">{{ $errors->first() }}</div>
        @endif

        <form method="POST" action="{{ route('login') }}">
            @csrf
            <input type="email" name="email" class="form-control mb-2" placeholder="Email" value="{{ old('email') }}">
            <input type="password" name="password" class="form-control mb-3" placeholder="Mot de passe">
            <button class="btn btn-primary w-100">Se connecter</button>
        </form>
    </div>
</div>
@endsection