@extends('layouts.app')

@section('title', 'Ingresar | Multiverse Comics')

@section('content')
<div class="container" style="max-width: 480px;">
    <div class="panel">
        <h1 class="mb-1">Ingresar</h1>
        <p class="text-muted-ink mb-4">¿No tenés cuenta? <a href="{{ route('register') }}" class="link-ink">Creá una</a>.</p>

        <form method="POST" action="{{ route('login.store') }}" class="d-grid gap-3" novalidate>
            @csrf

            <div>
                <label for="email" class="form-label">Email</label>
                <input id="email" name="email" type="email" value="{{ old('email') }}"
                    class="form-control @error('email') is-invalid @enderror"
                    required autocomplete="email" autofocus
                    @error('email') aria-invalid="true" aria-describedby="email-error" @enderror>
                @error('email')
                    <div id="email-error" class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div>
                <label for="password" class="form-label">Contraseña</label>
                <input id="password" name="password" type="password"
                    class="form-control @error('password') is-invalid @enderror"
                    required autocomplete="current-password"
                    @error('password') aria-invalid="true" aria-describedby="password-error" @enderror>
                @error('password')
                    <div id="password-error" class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-check">
                <input type="checkbox" class="form-check-input" id="remember" name="remember" value="1">
                <label for="remember" class="form-check-label">Mantener la sesión iniciada</label>
            </div>

            <button class="btn btn-ink btn-lg" type="submit">Ingresar</button>
        </form>
    </div>
</div>
@endsection
