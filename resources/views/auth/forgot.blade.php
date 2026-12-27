@extends('layouts.app')

@section('content')
<div class="card mx-auto mt-5" style="max-width: 420px;">
    <div class="card-body p-4">
        <h4 class="mb-3">Mot de passe oublié</h4>

        @if (session('status'))
            <div class="alert alert-success">{{ session('status') }}</div>
        @endif

        <form method="POST" action="{{ route('password.email') }}">
            @csrf
            <input type="email" name="email" class="form-control mb-3" placeholder="Email" required>
            <button class="btn btn-primary w-100">Envoyer le lien</button>
        </form>
        <a href="{{ route('login') }}" class="d-block text-center mt-3">Retour</a>
    </div>
</div>
@endsection