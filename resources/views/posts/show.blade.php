@extends('layouts.app')

@section('title', $post->title . ' | Multiverse Comics')
@section('description', \Illuminate\Support\Str::limit(strip_tags($post->excerpt), 155))

@section('content')
    <div class="container">
        <article class="mx-auto" style="max-width: 860px;">
            <header class="mb-4">
                <nav aria-label="Ruta de navegación" class="mb-3">
                    <a href="{{ route('posts.index') }}" class="link-ink">Blog</a>
                    <span aria-hidden="true" class="mx-1">/</span>
                    <a href="{{ route('posts.index', ['category' => $post->category]) }}" class="link-ink">{{ $post->category }}</a>
                </nav>
                <h1 class="display mb-3">{{ $post->title }}</h1>
                <p class="lede mb-3" style="max-width: 60ch;">{{ strip_tags($post->excerpt) }}</p>
                <p class="small-print mb-0">
                    @if($post->author)
                        Por <strong class="text-body">{{ $post->author->name }}</strong>
                    @endif
                    @if($post->published_at)
                        el <time datetime="{{ $post->published_at->toDateString() }}">{{ $post->published_at->translatedFormat('j \d\e F \d\e Y') }}</time>
                    @endif
                </p>
            </header>

            <figure class="cover-frame mb-4">
                <img src="{{ $post->cover_image_url }}" alt="">
            </figure>

            {{-- Content is HTML written by admins in the panel (trusted source). --}}
            <div class="article-body">
                {!! $post->content !!}
            </div>
        </article>

        @if($related->isNotEmpty())
            <section class="mt-5 pt-3" aria-labelledby="related-title">
                <div class="section-head">
                    <h2 id="related-title">Más en {{ $post->category }}</h2>
                </div>
                <div class="row row-cols-1 row-cols-md-3 g-4">
                    @foreach($related as $other)
                        <div class="col"><x-post-card :post="$other" /></div>
                    @endforeach
                </div>
            </section>
        @endif
    </div>
@endsection
