@extends('layouts.app')

@section('content')
<div class="card mx-auto mt-4" style="max-width: 420px;">
    <div class="card-body p-4">
        <h3 class="mb-3 text-center">Créer un compte</h3>

        @if ($errors->any())
            <div class="alert alert-danger">{{ $errors->first() }}</div>
        @endif

        <form method="POST" action="{{ route('register') }}">
            @csrf
            <input name="name" class="form-control mb-3" placeholder="Nom" value="{{ old('name') }}" required>
            <input type="email" name="email" class="form-control mb-3" placeholder="Email" value="{{ old('email') }}" required>
            <input type="password" name="password" class="form-control mb-3" placeholder="Mot de passe (8 caractères min.)" required>
            <input type="password" name="password_confirmation" class="form-control mb-3" placeholder="Confirmer le mot de passe" required>
            <input type="text" name="code" autocomplete="off" class="form-control mb-3" placeholder="Code d'inscription" required>
            <button class="btn btn-primary w-100">Créer le compte</button>
        </form>

        <a href="{{ route('login') }}" class="d-block text-center mt-3">J'ai déjà un compte</a>
    </div>
</div>
@endsection