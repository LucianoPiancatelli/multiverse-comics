@extends('layouts.app')

@section('title', 'Resumen | Admin Multiverse Comics')

@section('content')
<div class="container">
    <div class="section-head">
        <h1>Resumen</h1>
        <a class="link-ink" href="{{ route('home') }}">Ver el sitio</a>
    </div>

    <div class="panel panel--flush stats mb-4">
        <div>
            <span class="small-print">Entradas publicadas</span>
            <span class="stat__value">{{ $stats['published'] }}</span>
            <span class="small-print">de {{ $stats['posts'] }} en total</span>
        </div>
        <div>
            <span class="small-print">Cómics en el catálogo</span>
            <span class="stat__value">{{ $stats['comics'] }}</span>
            <span class="small-print">{{ number_format($stats['stock'], 0, ',', '.') }} ejemplares en stock</span>
        </div>
        <div>
            <span class="small-print">Usuarios</span>
            <span class="stat__value">{{ $stats['users'] }}</span>
            <span class="small-print">{{ $stats['admins'] }} {{ $stats['admins'] === 1 ? 'administrador' : 'administradores' }}</span>
        </div>
    </div>

    <div class="row g-4">
        <div class="col-lg-7">
            <section class="panel h-100" aria-labelledby="latest-posts">
                <div class="d-flex justify-content-between align-items-baseline mb-3">
                    <h2 id="latest-posts" class="h3 mb-0">Últimas entradas editadas</h2>
                    <a href="{{ route('admin.posts.index') }}" class="link-ink">Ver todas</a>
                </div>
                @if($latestPosts->isEmpty())
                    <p class="text-muted-ink mb-0">Todavía no hay entradas. <a href="{{ route('admin.posts.create') }}" class="link-ink">Escribí la primera</a>.</p>
                @else
                    <ul class="list-ink">
                        @foreach($latestPosts as $post)
                            <li>
                                <div>
                                    <a href="{{ route('admin.posts.edit', $post) }}" class="text-body fw-bold text-decoration-none">{{ $post->title }}</a>
                                    <div class="small-print">{{ $post->category }} / editada {{ $post->updated_at->diffForHumans() }}</div>
                                </div>
                                @include('admin.partials.status', ['post' => $post])
                            </li>
                        @endforeach
                    </ul>
                @endif
            </section>
        </div>

        <div class="col-lg-5 d-flex flex-column gap-4">
            <section class="panel" aria-labelledby="latest-users">
                <div class="d-flex justify-content-between align-items-baseline mb-3">
                    <h2 id="latest-users" class="h3 mb-0">Nuevos usuarios</h2>
                    <a href="{{ route('admin.users.index') }}" class="link-ink">Ver todos</a>
                </div>
                <ul class="list-ink">
                    @forelse($latestUsers as $user)
                        <li>
                            <div>
                                <a href="{{ route('admin.users.show', $user) }}" class="text-body fw-bold text-decoration-none">{{ $user->name }}</a>
                                <div class="small-print">se registró {{ $user->created_at?->diffForHumans() }}</div>
                            </div>
                            @if($user->isAdmin())<span class="chip chip--admin">Admin</span>@endif
                        </li>
                    @empty
                        <li class="text-muted-ink">Todavía no hay usuarios.</li>
                    @endforelse
                </ul>
            </section>

            @if($topCategories->isNotEmpty())
                <section class="panel" aria-labelledby="categories">
                    <h2 id="categories" class="h3 mb-3">Entradas por categoría</h2>
                    <ul class="list-ink">
                        @foreach($topCategories as $category)
                            <li>
                                <a href="{{ route('admin.posts.index', ['search' => $category->category]) }}" class="text-body text-decoration-none">{{ $category->category }}</a>
                                <span class="fw-bold">{{ $category->total }}</span>
                            </li>
                        @endforeach
                    </ul>
                </section>
            @endif
        </div>
    </div>
</div>
@endsection
