@extends('layouts.app')

@section('title', 'Blog | Multiverse Comics')

@section('content')
    @php $hasFilters = filled($filters['search'] ?? null) || filled($filters['category'] ?? null); @endphp

    <div class="container">
        <div class="section-head">
            <h1>Blog</h1>
            <p class="small-print mb-0">Noticias, reseñas y guías de lectura</p>
        </div>

        <form class="panel panel--wash filters mb-4" method="get" action="{{ route('posts.index') }}" role="search">
            <div class="grow">
                <label for="post-search" class="form-label">Buscar</label>
                <input type="search" name="search" id="post-search" value="{{ $filters['search'] ?? '' }}" class="form-control" placeholder="Secret Wars, Batman, cuidado de cómics…">
            </div>
            <div>
                <label for="category" class="form-label">Categoría</label>
                <select name="category" id="category" class="form-select">
                    <option value="">Todas</option>
                    @foreach($categories as $category)
                        <option value="{{ $category }}" @selected(($filters['category'] ?? null) === $category)>{{ $category }}</option>
                    @endforeach
                </select>
            </div>
            <div class="d-flex align-items-center gap-3">
                <button type="submit" class="btn btn-ink">Aplicar</button>
                @if($hasFilters)
                    <a href="{{ route('posts.index') }}" class="btn btn-quiet">Limpiar</a>
                @endif
            </div>
        </form>

        @if($posts->isEmpty())
            <div class="empty">
                <h2>No hay artículos con esos filtros</h2>
                <p class="text-muted-ink">Probá con otra palabra o elegí otra categoría.</p>
                <a href="{{ route('posts.index') }}" class="btn btn-line">Ver todos los artículos</a>
            </div>
        @else
            <div class="row row-cols-1 row-cols-md-2 row-cols-lg-3 g-4">
                @foreach($posts as $post)
                    <div class="col"><x-post-card :post="$post" /></div>
                @endforeach
            </div>

            <nav class="mt-5 d-flex justify-content-center" aria-label="Páginas del blog">
                {{ $posts->onEachSide(1)->links() }}
            </nav>
        @endif
    </div>
@endsection
