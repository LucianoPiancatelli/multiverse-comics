@extends('layouts.app')

@section('title', $comic->title . ' | Multiverse Comics')
@section('description', \Illuminate\Support\Str::limit($comic->description, 155))

@section('content')
    <div class="container">
        <nav aria-label="Ruta de navegación" class="mb-4">
            <a href="{{ route('comics.index') }}" class="link-ink">Tienda</a>
            <span aria-hidden="true" class="mx-1">/</span>
            <a href="{{ route('comics.index', ['universe' => $comic->universe]) }}" class="link-ink">{{ $comic->universe === 'dc' ? 'DC' : 'Marvel' }}</a>
        </nav>

        <div class="row g-4 g-lg-5 align-items-start">
            <div class="col-md-5 col-lg-4">
                <figure class="cover-frame sticky-cover mb-0">
                    <img src="{{ $comic->cover_image_url }}" alt="Portada de {{ $comic->title }}">
                </figure>
            </div>

            <div class="col-md-7 col-lg-8">
                <x-universe :universe="$comic->universe" class="mb-3" />
                <h1 class="display mb-3">{{ $comic->title }}</h1>
                <p class="lede measure mb-4" style="max-width: 60ch;">{{ $comic->description }}</p>

                <dl class="credits mb-4">
                    @if($comic->series)
                        <dt>Serie</dt><dd>{{ $comic->series }}</dd>
                    @endif
                    @if($comic->writer)
                        <dt>Guion</dt><dd>{{ $comic->writer }}</dd>
                    @endif
                    @if($comic->artist)
                        <dt>Arte</dt><dd>{{ $comic->artist }}</dd>
                    @endif
                    @if($comic->release_date)
                        <dt>Publicado</dt><dd>{{ $comic->release_date->translatedFormat('F \d\e Y') }}</dd>
                    @endif
                </dl>

                <div class="panel">
                    <div class="d-flex flex-wrap align-items-center justify-content-between gap-3 mb-3">
                        <span class="price price--lg">{{ $comic->formatted_price }}</span>
                        <span class="small-print">
                            @if($comic->stock > 0)
                                {{ $comic->stock }} {{ $comic->stock === 1 ? 'ejemplar disponible' : 'ejemplares disponibles' }}
                            @else
                                Sin stock por ahora
                            @endif
                        </span>
                    </div>

                    @if($comic->stock > 0)
                        <form action="{{ route('cart.store') }}" method="post" class="d-flex flex-wrap align-items-end gap-3">
                            @csrf
                            <input type="hidden" name="comic_id" value="{{ $comic->id }}">
                            <div>
                                <label for="quantity" class="form-label">Cantidad</label>
                                <input id="quantity" type="number" name="quantity" value="1" min="1" max="{{ $comic->stock }}" class="form-control qty">
                            </div>
                            <button type="submit" class="btn btn-ink btn-lg flex-grow-1 flex-sm-grow-0">Agregar al carrito</button>
                        </form>
                    @endif
                </div>
            </div>
        </div>

        @if($related->isNotEmpty())
            <section class="mt-5 pt-3" aria-labelledby="related-title">
                <div class="section-head">
                    <h2 id="related-title">Más de {{ $comic->universe === 'dc' ? 'DC' : 'Marvel' }}</h2>
                </div>
                <div class="row row-cols-2 row-cols-lg-4 g-3 g-md-4">
                    @foreach($related as $other)
                        <div class="col"><x-comic-card :comic="$other" /></div>
                    @endforeach
                </div>
            </section>
        @endif
    </div>
@endsection
