@extends('layouts.app')

@section('title', 'Tienda | Multiverse Comics')

@section('content')
    @php
        $universe = $filters['universe'] ?? '';
        $hasFilters = filled($filters['search'] ?? null) || filled($universe) || filled(request('sort'));
    @endphp

    <div class="container">
        <div class="section-head">
            <h1>Tienda</h1>
            <p class="small-print mb-0" aria-live="polite">
                {{ $comics->total() }} {{ $comics->total() === 1 ? 'cómic' : 'cómics' }}
            </p>
        </div>

        <form class="panel panel--wash filters mb-4" method="get" action="{{ route('comics.index') }}" role="search">
            <div class="grow">
                <label for="search" class="form-label">Buscar</label>
                <input type="search" name="search" id="search" value="{{ $filters['search'] ?? '' }}" class="form-control" placeholder="Título, serie o palabra clave">
            </div>

            <fieldset>
                <legend class="form-label">Universo</legend>
                <div class="segmented">
                    <input type="radio" name="universe" id="u-all" value="" @checked($universe === '')>
                    <label for="u-all">Todos</label>
                    <input type="radio" name="universe" id="u-dc" value="dc" @checked($universe === 'dc')>
                    <label for="u-dc" class="is-dc">DC</label>
                    <input type="radio" name="universe" id="u-marvel" value="marvel" @checked($universe === 'marvel')>
                    <label for="u-marvel" class="is-marvel">Marvel</label>
                </div>
            </fieldset>

            <div>
                <label for="sort" class="form-label">Ordenar por</label>
                <select name="sort" id="sort" class="form-select">
                    <option value="">Título (A-Z)</option>
                    <option value="release" @selected(request('sort') === 'release')>Más recientes</option>
                    <option value="price_low" @selected(request('sort') === 'price_low')>Menor precio</option>
                    <option value="price_high" @selected(request('sort') === 'price_high')>Mayor precio</option>
                </select>
            </div>

            <div class="d-flex align-items-center gap-3">
                <button type="submit" class="btn btn-ink">Aplicar</button>
                @if($hasFilters)
                    <a href="{{ route('comics.index') }}" class="btn btn-quiet">Limpiar</a>
                @endif
            </div>
        </form>

        @if($comics->isEmpty())
            <div class="empty">
                <h2>No hay cómics que coincidan</h2>
                <p class="text-muted-ink">Probá con otro título o quitá algún filtro.</p>
                <a href="{{ route('comics.index') }}" class="btn btn-line">Ver todo el catálogo</a>
            </div>
        @else
            <div class="row row-cols-2 row-cols-md-3 row-cols-lg-4 g-3 g-md-4">
                @foreach($comics as $comic)
                    <div class="col"><x-comic-card :comic="$comic" /></div>
                @endforeach
            </div>

            <nav class="mt-5 d-flex justify-content-center" aria-label="Páginas del catálogo">
                {{ $comics->onEachSide(1)->links() }}
            </nav>
        @endif
    </div>
@endsection
