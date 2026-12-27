@extends('layouts.app')

@section('content')
<div class="card mx-auto mt-5" style="max-width: 420px;">
    <div class="card-body p-4">
        <div class="text-center mb-4">
            <div style="font-size: 3rem;">🖥️</div>
            <h3 class="mb-1">Sys<span style="color: var(--accent)">Health</span></h3>
            <small class="text-secondary">Surveillance et diagnostic des systèmes</small>
        </div>

        @if (session('status'))
            <div class="alert alert-success">{{ session('status') }}</div>
        @endif

        @if ($errors->any())
            <div class="alert alert-danger">{{ $errors->first() }}</div>
        @endif

        <form method="POST" action="{{ route('login') }}">
            @csrf
            <label class="form-label">Email</label>
            <input type="email" name="email" class="form-control mb-3" value="{{ old('email') }}" required autofocus>

            <label class="form-label">Mot de passe</label>
            <input type="password" name="password" class="form-control mb-4" required>

            <button class="btn btn-primary w-100 py-2">Se connecter</button>
        </form>

        <a href="{{ route('register') }}" class="d-block text-center mt-3">Créer un compte</a>
        <a href="{{ route('password.request') }}" class="d-block text-center mt-2">Mot de passe oublié ?</a>
    </div>
</div>
@endsection