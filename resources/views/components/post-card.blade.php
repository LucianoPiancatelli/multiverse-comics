@props(['post', 'lead' => false, 'row' => false])

<article @class(['post-card', 'post-card--lead' => $lead, 'post-card--row' => $row])>
    <a href="{{ route('posts.show', $post) }}" class="post-card__image" tabindex="-1" aria-hidden="true">
        <img src="{{ $post->cover_image_url }}" alt="" loading="lazy">
    </a>
    <div class="post-card__body">
        <p class="small-print mb-0">
            <strong class="text-body">{{ $post->category }}</strong>
            @if($post->published_at)
                <span aria-hidden="true">/</span>
                <time datetime="{{ $post->published_at->toDateString() }}">{{ $post->published_at->translatedFormat('j \d\e F, Y') }}</time>
            @endif
        </p>
        <h3 class="post-card__title">
            <a href="{{ route('posts.show', $post) }}">{{ $post->title }}</a>
        </h3>
        <p class="text-muted-ink mb-0">{{ \Illuminate\Support\Str::limit(strip_tags($post->excerpt), $lead ? 200 : ($row ? 80 : 110)) }}</p>
    </div>
</article>
