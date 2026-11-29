@switch($post->status())
    @case('published')
        <span class="chip chip--published">Publicada</span>
        @break
    @case('scheduled')
        <span class="chip chip--scheduled" title="Se publica el {{ $post->published_at->translatedFormat('j \d\e F, H:i') }}">Programada</span>
        @break
    @default
        <span class="chip chip--draft">Borrador</span>
@endswitch
