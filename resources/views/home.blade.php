@extends('layouts.app')

@section('title', 'Multiverse Comics | Cómics de DC y Marvel')

@section('content')
    <div class="container">
        {{-- Hero: a comic page of four panels, read left to right. --}}
        <section class="page-grid mb-5" aria-labelledby="hero-title">
            <div class="panel hero-copy">
                <span class="caption">Mientras tanto, en Buenos Aires…</span>
                <h1 id="hero-title" class="display mb-0">Cómics de DC y Marvel para tu estante</h1>
                <p class="lede mb-0">Clásicos, lanzamientos y guías de lectura para saber por dónde empezar cada saga.</p>
                <div class="d-flex flex-wrap gap-2">
                    <a href="{{ route('comics.index') }}" class="btn btn-ink btn-lg">Ver la tienda</a>
                    <a href="{{ route('posts.index') }}" class="btn btn-line btn-lg">Leer el blog</a>
                </div>
            </div>

            @if($heroComic)
                <a href="{{ route('comics.show', $heroComic) }}" class="panel panel--flush hero-cover text-decoration-none text-body">
                    <img src="{{ $heroComic->cover_image_url }}" alt="Portada de {{ $heroComic->title }}">
                    <div class="hero-cover__caption d-flex justify-content-between align-items-end gap-3">
                        <div>
                            <p class="small-print mb-1">Destacado de la semana</p>
                            <p class="h3 mb-0">{{ $heroComic->title }}</p>
                        </div>
                        <span class="price">{{ $heroComic->formatted_price }}</span>
                    </div>
                </a>
            @endif

            <a href="{{ route('comics.index', ['universe' => 'dc']) }}" class="panel door door--dc">
                <span class="door__name">DC</span>
                <span class="door__meta">{{ $universeCounts['dc'] ?? 0 }} títulos de Batman, Superman y compañía</span>
            </a>
            <a href="{{ route('comics.index', ['universe' => 'marvel']) }}" class="panel door door--marvel">
                <span class="door__name">Marvel</span>
                <span class="door__meta">{{ $universeCounts['marvel'] ?? 0 }} títulos de Spider-Man, Avengers y más</span>
            </a>
        </section>

        <section class="mb-5" aria-labelledby="releases-title">
            <div class="section-head">
                <h2 id="releases-title">Recién llegados</h2>
                <a href="{{ route('comics.index') }}" class="link-ink">Ver todo el catálogo</a>
            </div>

            @if($newReleases->isEmpty())
                <div class="empty">
                    <h3>Todavía no hay cómics cargados</h3>
                    <p class="text-muted-ink mb-0">Cuando el equipo sume títulos, van a aparecer acá.</p>
                </div>
            @else
                <div class="row row-cols-2 row-cols-lg-4 g-3 g-md-4">
                    @foreach($newReleases as $comic)
                        <div class="col"><x-comic-card :comic="$comic" /></div>
                    @endforeach
                </div>
            @endif
        </section>

        <section aria-labelledby="blog-title">
            <div class="section-head">
                <h2 id="blog-title">Del blog</h2>
                <a href="{{ route('posts.index') }}" class="link-ink">Todos los artículos</a>
            </div>

            @if($latestPosts->isEmpty())
                <div class="empty">
                    <h3>Todavía no hay artículos</h3>
                    <p class="text-muted-ink mb-0">Las guías y noticias se publican desde el panel de administración.</p>
                </div>
            @else
                <div class="row g-4">
                    <div class="col-lg-7">
                        <x-post-card :post="$latestPosts->first()" lead />
                    </div>
                    <div class="col-lg-5 d-flex flex-column gap-4">
                        @foreach($latestPosts->skip(1) as $post)
                            <x-post-card :post="$post" row />
                        @endforeach
                    </div>
                </div>
            @endif
        </section>
    </div>
@endsection
