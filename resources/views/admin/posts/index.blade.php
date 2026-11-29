@extends('layouts.app')

@section('title', 'Entradas | Admin Multiverse Comics')

@section('content')
<div class="container">
    <div class="section-head">
        <h1>Entradas</h1>
        <p class="small-print mb-0">{{ $posts->total() }} {{ $posts->total() === 1 ? 'entrada' : 'entradas' }}</p>
    </div>

    <form method="GET" class="panel panel--wash filters mb-4" role="search">
        <div class="grow">
            <label for="search" class="form-label">Buscar</label>
            <input type="search" id="search" name="search" value="{{ request('search') }}" class="form-control" placeholder="Título, categoría o resumen">
        </div>
        <div class="d-flex align-items-center gap-3">
            <button class="btn btn-ink" type="submit">Buscar</button>
            @if(request()->filled('search'))
                <a href="{{ route('admin.posts.index') }}" class="btn btn-quiet">Limpiar</a>
            @endif
        </div>
    </form>

    @if($posts->isEmpty())
        <div class="empty">
            @if(request()->filled('search'))
                <h2>Ninguna entrada coincide con «{{ request('search') }}»</h2>
                <p class="text-muted-ink">Probá con otra palabra.</p>
                <a href="{{ route('admin.posts.index') }}" class="btn btn-line">Ver todas</a>
            @else
                <h2>Todavía no hay entradas</h2>
                <p class="text-muted-ink">Las entradas aparecen en el blog y en el inicio del sitio.</p>
                <a href="{{ route('admin.posts.create') }}" class="btn btn-ink">Escribir la primera</a>
            @endif
        </div>
    @else
        <div class="panel">
            <table class="table table-ink table-stack align-middle">
                    <thead>
                        <tr>
                            <th scope="col">Título</th>
                            <th scope="col">Categoría</th>
                            <th scope="col">Estado</th>
                            <th scope="col">Autor</th>
                            <th scope="col" class="text-end"><span class="visually-hidden">Acciones</span></th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($posts as $post)
                            <tr>
                                <td class="cell-title">
                                    <a href="{{ route('admin.posts.edit', $post) }}" class="row-title">{{ $post->title }}</a>
                                    @if($post->is_featured)<div class="small-print">Destacada</div>@endif
                                </td>
                                <td data-label="Categoría">{{ $post->category }}</td>
                                <td>
                                    @include('admin.partials.status', ['post' => $post])
                                    @if($post->published_at)
                                        <div class="small-print mt-1">{{ $post->published_at->format('d/m/Y') }}</div>
                                    @endif
                                </td>
                                <td data-label="Autor">{{ $post->author?->name ?? 'Sin autor' }}</td>
                                <td class="text-end cell-actions">
                                    <div class="d-inline-flex flex-wrap flex-md-nowrap align-items-center gap-1">
                                        <a href="{{ route('posts.show', $post) }}" class="btn btn-sm btn-line" target="_blank" rel="noopener">
                                            {{ $post->isPublished() ? 'Ver' : 'Vista previa' }}<span class="visually-hidden"> {{ $post->title }} (se abre en otra pestaña)</span>
                                        </a>
                                        <a href="{{ route('admin.posts.edit', $post) }}" class="btn btn-sm btn-ink">
                                            Editar<span class="visually-hidden"> {{ $post->title }}</span>
                                        </a>
                                        <form method="POST" action="{{ route('admin.posts.destroy', $post) }}" onsubmit="return confirm('¿Eliminar «{{ addslashes($post->title) }}»? No se puede deshacer.');">
                                            @csrf
                                            @method('DELETE')
                                            <button class="btn btn-sm btn-danger-quiet" type="submit">
                                                Eliminar<span class="visually-hidden"> {{ $post->title }}</span>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
            </table>
        </div>

        <nav class="mt-4 d-flex justify-content-center" aria-label="Páginas de entradas">
            {{ $posts->onEachSide(1)->links() }}
        </nav>
    @endif
</div>
@endsection
