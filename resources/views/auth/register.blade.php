@extends('layouts.app')

@section('title', 'Crear cuenta | Multiverse Comics')

@section('content')
<div class="container" style="max-width: 560px;">
    <div class="panel">
        <h1 class="mb-1">Crear cuenta</h1>
        <p class="text-muted-ink mb-4">¿Ya tenés una? <a href="{{ route('login') }}" class="link-ink">Ingresá</a>.</p>

        <form method="POST" action="{{ route('register.store') }}" class="row g-3" novalidate>
            @csrf

            <div class="col-12">
                <label for="name" class="form-label">Nombre</label>
                <input id="name" name="name" type="text" value="{{ old('name') }}"
                    class="form-control @error('name') is-invalid @enderror"
                    required autocomplete="name"
                    @error('name') aria-invalid="true" aria-describedby="name-error" @enderror>
                @error('name')
                    <div id="name-error" class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="col-12">
                <label for="email" class="form-label">Email</label>
                <input id="email" name="email" type="email" value="{{ old('email') }}"
                    class="form-control @error('email') is-invalid @enderror"
                    required autocomplete="email"
                    @error('email') aria-invalid="true" aria-describedby="email-error" @enderror>
                @error('email')
                    <div id="email-error" class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="col-md-6">
                <label for="password" class="form-label">Contraseña</label>
                <input id="password" name="password" type="password"
                    class="form-control @error('password') is-invalid @enderror"
                    required autocomplete="new-password"
                    aria-describedby="password-hint @error('password') password-error @enderror"
                    @error('password') aria-invalid="true" @enderror>
                <div id="password-hint" class="form-text">8 caracteres o más, con letras y números.</div>
                @error('password')
                    <div id="password-error" class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="col-md-6">
                <label for="password_confirmation" class="form-label">Repetir contraseña</label>
                <input id="password_confirmation" name="password_confirmation" type="password"
                    class="form-control" required autocomplete="new-password">
            </div>

            <div class="col-12 mt-4">
                <button class="btn btn-ink btn-lg w-100" type="submit">Crear cuenta</button>
            </div>
        </form>
    </div>
</div>
@endsection
