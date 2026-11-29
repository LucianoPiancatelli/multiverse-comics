@extends('layouts.app')

@section('title', ($mode === 'edit' ? 'Editar entrada' : 'Nueva entrada') . ' | Admin Multiverse Comics')

@section('content')
@php
    $submitLabel = $mode === 'edit' ? 'Guardar cambios' : 'Crear entrada';
    $describedBy = fn (string $field, ?string $hint = null) => trim(($hint ?? '') . ($errors->has($field) ? " {$field}-error" : ''));
@endphp
<div class="container">
    <div class="section-head">
        <h1>{{ $mode === 'edit' ? 'Editar entrada' : 'Nueva entrada' }}</h1>
        <a href="{{ route('admin.posts.index') }}" class="link-ink">Volver a entradas</a>
    </div>

    @if($errors->any())
        <div class="alert flash flash--error" role="alert">
            Revisá {{ $errors->count() === 1 ? 'el campo marcado' : 'los ' . $errors->count() . ' campos marcados' }} antes de guardar.
        </div>
    @endif

    <form method="POST" action="{{ $mode === 'edit' ? route('admin.posts.update', $post) : route('admin.posts.store') }}" enctype="multipart/form-data" novalidate>
        @csrf
        @if($mode === 'edit')
            @method('PUT')
        @endif

        <div class="row g-4 align-items-start">
            {{-- Writing --}}
            <div class="col-lg-8">
                <div class="panel d-grid gap-3">
                    <div>
                        <label for="title" class="form-label">Título</label>
                        <input type="text" id="title" name="title" maxlength="255" required
                            class="form-control form-control-lg @error('title') is-invalid @enderror @error('slug') is-invalid @enderror"
                            value="{{ old('title', $post->title) }}"
                            @if($errors->has('title') || $errors->has('slug')) aria-invalid="true" aria-describedby="title-error" @endif>
                        @if($errors->has('title') || $errors->has('slug'))
                            <div id="title-error" class="invalid-feedback">{{ $errors->first('title') ?: $errors->first('slug') }}</div>
                        @endif
                    </div>

                    <div>
                        <label for="excerpt" class="form-label">Resumen</label>
                        <textarea id="excerpt" name="excerpt" rows="3" maxlength="600" required
                            class="form-control @error('excerpt') is-invalid @enderror"
                            aria-describedby="{{ $describedBy('excerpt', 'excerpt-hint') }}">{{ old('excerpt', $post->excerpt) }}</textarea>
                        <div id="excerpt-hint" class="form-text">Se muestra en el listado del blog y debajo del título. Hasta 600 caracteres.</div>
                        @error('excerpt') <div id="excerpt-error" class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <div>
                        <label for="content" class="form-label">Contenido</label>
                        <textarea id="content" name="content" rows="16" required
                            class="form-control code @error('content') is-invalid @enderror"
                            aria-describedby="{{ $describedBy('content', 'content-hint') }}">{{ old('content', $post->content) }}</textarea>
                        <div id="content-hint" class="form-text">Acepta HTML: &lt;p&gt;, &lt;strong&gt;, &lt;em&gt;, &lt;ol&gt;, &lt;ul&gt; y &lt;li&gt;.</div>
                        @error('content') <div id="content-error" class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                </div>
            </div>

            {{-- Publishing --}}
            <div class="col-lg-4">
                <div class="panel d-grid gap-3 sticky-cover">
                    @if($mode === 'edit')
                        <div class="d-flex justify-content-between align-items-center">
                            <span class="fw-bold">Estado</span>
                            @include('admin.partials.status', ['post' => $post])
                        </div>
                    @endif

                    <div>
                        <label for="published_at" class="form-label">Fecha de publicación</label>
                        <input type="datetime-local" id="published_at" name="published_at"
                            class="form-control @error('published_at') is-invalid @enderror"
                            value="{{ old('published_at', optional($post->published_at)->format('Y-m-d\TH:i')) }}"
                            aria-describedby="{{ $describedBy('published_at', 'published-hint') }}">
                        <div id="published-hint" class="form-text">Vacía: queda como borrador. Futura: se publica sola ese día.</div>
                        @error('published_at') <div id="published_at-error" class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <div>
                        <label for="category" class="form-label">Categoría</label>
                        <input type="text" id="category" name="category" list="category-options" maxlength="80" required
                            class="form-control @error('category') is-invalid @enderror"
                            value="{{ old('category', $post->category) }}"
                            @error('category') aria-invalid="true" aria-describedby="category-error" @enderror>
                        <datalist id="category-options">
                            @foreach($categories as $category)
                                <option value="{{ $category }}">
                            @endforeach
                        </datalist>
                        @error('category') <div id="category-error" class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <div>
                        <label for="cover_image" class="form-label">Portada</label>
                        @if($post->cover_image)
                            <img src="{{ $post->cover_image_url }}" alt="Portada actual" class="img-fluid cover-preview d-block mb-2">
                        @endif
                        <input type="file" id="cover_image" name="cover_image" accept="image/*"
                            class="form-control @error('cover_image') is-invalid @enderror"
                            aria-describedby="{{ $describedBy('cover_image', 'cover-hint') }}">
                        <div id="cover-hint" class="form-text">
                            {{ $post->cover_image ? 'Subí una imagen solo si querés reemplazarla.' : 'Opcional.' }} JPG, PNG o WebP, hasta 2 MB.
                        </div>
                        @error('cover_image') <div id="cover_image-error" class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" value="1" id="is_featured" name="is_featured" @checked(old('is_featured', $post->is_featured))>
                        <label class="form-check-label" for="is_featured">Destacar en el inicio</label>
                    </div>

                    <div class="d-grid gap-2 pt-2">
                        <button type="submit" class="btn btn-ink btn-lg">{{ $submitLabel }}</button>
                        <a href="{{ route('admin.posts.index') }}" class="btn btn-quiet">Cancelar</a>
                    </div>
                </div>
            </div>
        </div>
    </form>
</div>
@endsection
