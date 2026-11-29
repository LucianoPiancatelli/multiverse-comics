@extends('layouts.app')

@section('title', 'Usuarios | Admin Multiverse Comics')

@section('content')
<div class="container">
    <div class="section-head">
        <h1>Usuarios</h1>
        <p class="small-print mb-0">{{ $users->total() }} {{ $users->total() === 1 ? 'usuario' : 'usuarios' }}</p>
    </div>

    <form method="GET" class="panel panel--wash filters mb-4" role="search">
        <div class="grow">
            <label for="search" class="form-label">Buscar</label>
            <input type="search" id="search" name="search" value="{{ request('search') }}" class="form-control" placeholder="Nombre, email o rol">
        </div>
        <div class="d-flex align-items-center gap-3">
            <button class="btn btn-ink" type="submit">Buscar</button>
            @if(request()->filled('search'))
                <a href="{{ route('admin.users.index') }}" class="btn btn-quiet">Limpiar</a>
            @endif
        </div>
    </form>

    @if($users->isEmpty())
        <div class="empty">
            <h2>Ningún usuario coincide con «{{ request('search') }}»</h2>
            <p class="text-muted-ink">Probá con parte del nombre o del email.</p>
            <a href="{{ route('admin.users.index') }}" class="btn btn-line">Ver todos</a>
        </div>
    @else
        <div class="panel">
            <table class="table table-ink table-stack align-middle">
                    <thead>
                        <tr>
                            <th scope="col">Nombre</th>
                            <th scope="col">Email</th>
                            <th scope="col">Rol</th>
                            <th scope="col">Alta</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($users as $user)
                            <tr>
                                <td class="cell-title"><a href="{{ route('admin.users.show', $user) }}" class="row-title">{{ $user->name }}</a></td>
                                <td class="text-muted-ink text-break">{{ $user->email }}</td>
                                <td><span @class(['chip', 'chip--admin' => $user->isAdmin()])>{{ $user->isAdmin() ? 'Admin' : 'Cliente' }}</span></td>
                                <td class="text-muted-ink text-nowrap" data-label="Alta">{{ $user->created_at?->format('d/m/Y') }}</td>
                            </tr>
                        @endforeach
                    </tbody>
            </table>
        </div>

        <nav class="mt-4 d-flex justify-content-center" aria-label="Páginas de usuarios">
            {{ $users->onEachSide(1)->links() }}
        </nav>
    @endif
</div>
@endsection
