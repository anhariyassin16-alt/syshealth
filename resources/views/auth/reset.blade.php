@extends('layouts.app')

@section('content')
<div class="card mx-auto mt-5" style="max-width: 420px;">
    <div class="card-body p-4">
        <h4 class="mb-3">Nouveau mot de passe</h4>

        @if ($errors->any())
            <div class="alert alert-danger">{{ $errors->first() }}</div>
        @endif

        <form method="POST" action="{{ route('password.update') }}">
            @csrf
            <input type="hidden" name="token" value="{{ $token }}">
            <input type="email" name="email" class="form-control mb-3" value="{{ $email }}" required>
            <input type="password" name="password" class="form-control mb-3" placeholder="Nouveau mot de passe" required>
            <input type="password" name="password_confirmation" class="form-control mb-3" placeholder="Confirmer" required>
            <button class="btn btn-primary w-100">Modifier</button>
        </form>
    </div>
</div>
@endsection