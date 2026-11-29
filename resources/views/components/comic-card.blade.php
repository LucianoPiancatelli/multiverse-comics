@props(['comic', 'withCart' => true])

<article class="comic-card">
    <a href="{{ route('comics.show', $comic) }}" class="comic-card__cover" tabindex="-1" aria-hidden="true">
        <img src="{{ $comic->cover_image_url }}" alt="" loading="lazy">
        <x-universe :universe="$comic->universe" />
    </a>
    <div class="comic-card__body">
        <h3 class="comic-card__title">
            <a href="{{ route('comics.show', $comic) }}">{{ $comic->title }}</a>
        </h3>
        @if($comic->writer)
            <p class="small-print mb-0">{{ $comic->writer }}@if($comic->artist) y {{ $comic->artist }}@endif</p>
        @endif
        <div class="comic-card__foot">
            <span class="price">{{ $comic->formatted_price }}</span>
            @if($withCart)
                @if($comic->stock > 0)
                    <form action="{{ route('cart.store') }}" method="post">
                        @csrf
                        <input type="hidden" name="comic_id" value="{{ $comic->id }}">
                        <button type="submit" class="btn btn-ink btn-sm">
                            Agregar<span class="visually-hidden"> {{ $comic->title }} al carrito</span>
                        </button>
                    </form>
                @else
                    <span class="small-print">Sin stock</span>
                @endif
            @endif
        </div>
    </div>
</article>
