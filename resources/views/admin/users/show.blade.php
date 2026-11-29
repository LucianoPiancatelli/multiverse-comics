@extends('layouts.app')

@section('title', $user->name . ' | Admin Multiverse Comics')

@section('content')
<div class="container" style="max-width: 960px;">
    <div class="section-head">
        <h1>{{ $user->name }}</h1>
        <a href="{{ route('admin.users.index') }}" class="link-ink">Volver a usuarios</a>
    </div>

    <div class="row g-4 align-items-start">
        <div class="col-md-5">
            <div class="panel">
                <dl class="credits mb-0">
                    <dt>Email</dt><dd class="text-break">{{ $user->email }}</dd>
                    <dt>Rol</dt><dd><span @class(['chip', 'chip--admin' => $user->isAdmin()])>{{ $user->isAdmin() ? 'Admin' : 'Cliente' }}</span></dd>
                    <dt>Alta</dt><dd>{{ $user->created_at?->translatedFormat('j \d\e F \d\e Y') }}</dd>
                </dl>
            </div>
        </div>

        <div class="col-md-7">
            <section class="panel" aria-labelledby="user-posts">
                <h2 id="user-posts" class="h3 mb-3">Últimas entradas que escribió</h2>
                @if($recentPosts->isEmpty())
                    <p class="text-muted-ink mb-0">No escribió entradas.</p>
                @else
                    <ul class="list-ink">
                        @foreach($recentPosts as $post)
                            <li>
                                <div>
                                    <a href="{{ route('admin.posts.edit', $post) }}" class="text-body fw-bold text-decoration-none">{{ $post->title }}</a>
                                    <div class="small-print">{{ $post->category }}</div>
                                </div>
                                @include('admin.partials.status', ['post' => $post])
                            </li>
                        @endforeach
                    </ul>
                @endif
            </section>
        </div>
    </div>
</div>
@endsection
