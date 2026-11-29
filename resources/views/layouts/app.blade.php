<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="@yield('description', 'Multiverse Comics: tienda y blog de cómics de DC y Marvel.')">
    <title>@yield('title', 'Multiverse Comics')</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Archivo:wdth,wght@62..125,400..900&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
@php
    $isAdmin = request()->routeIs('admin.*');
    $cartCount = collect(session('cart', []))->sum('quantity');
@endphp
<body>
    <a href="#contenido" class="visually-hidden-focusable btn btn-ink position-absolute m-2" style="z-index: 1100;">Saltar al contenido</a>

    <header class="site-header">
        <nav class="navbar navbar-expand-lg" aria-label="Principal">
            <div class="container">
                <a class="wordmark" href="{{ route('home') }}" aria-label="Multiverse Comics, inicio">
                    <span class="wordmark__main">Multiverse</span>
                    <span class="wordmark__sub">Comics</span>
                </a>

                <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNav" aria-controls="mainNav" aria-expanded="false" aria-label="Abrir menú">
                    <span class="navbar-toggler-icon"></span>
                </button>

                <div class="collapse navbar-collapse" id="mainNav">
                    <ul class="navbar-nav ms-auto align-items-lg-center gap-2 gap-lg-4 pt-3 pt-lg-0">
                        <li class="nav-item">
                            <a class="nav-link @if(request()->routeIs('comics.*')) active @endif" href="{{ route('comics.index') }}" @if(request()->routeIs('comics.*')) aria-current="page" @endif>Tienda</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link @if(request()->routeIs('posts.*')) active @endif" href="{{ route('posts.index') }}" @if(request()->routeIs('posts.*')) aria-current="page" @endif>Blog</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link @if(request()->routeIs('cart.*')) active @endif" href="{{ route('cart.index') }}" @if(request()->routeIs('cart.*')) aria-current="page" @endif>
                                Carrito
                                <span class="cart-count @if($cartCount === 0) is-empty @endif">
                                    {{ $cartCount }}<span class="visually-hidden"> {{ $cartCount === 1 ? 'cómic' : 'cómics' }}</span>
                                </span>
                            </a>
                        </li>

                        @auth
                            <li class="nav-item dropdown">
                                <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                                    {{ auth()->user()->name }}
                                </a>
                                <ul class="dropdown-menu dropdown-menu-end">
                                    @if(auth()->user()->isAdmin())
                                        <li><a class="dropdown-item" href="{{ route('admin.dashboard') }}">Panel de administración</a></li>
                                    @endif
                                    <li>
                                        <form method="POST" action="{{ route('logout') }}">
                                            @csrf
                                            <button class="dropdown-item" type="submit">Cerrar sesión</button>
                                        </form>
                                    </li>
                                </ul>
                            </li>
                        @else
                            <li class="nav-item d-flex gap-2 pb-3 pb-lg-0">
                                <a class="btn btn-line btn-sm" href="{{ route('login') }}">Ingresar</a>
                                <a class="btn btn-ink btn-sm" href="{{ route('register') }}">Crear cuenta</a>
                            </li>
                        @endauth
                    </ul>
                </div>
            </div>
        </nav>
    </header>

    @if($isAdmin)
        @include('admin.partials.bar')
    @endif

    <main id="contenido" class="py-4 py-md-5">
        @if(session('status'))
            <div class="container">
                <div class="alert flash alert-dismissible fade show" role="status">
                    {{ session('status') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Cerrar aviso"></button>
                </div>
            </div>
        @endif

        @if(session('error'))
            <div class="container">
                <div class="alert flash flash--error alert-dismissible fade show" role="alert">
                    {{ session('error') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Cerrar aviso"></button>
                </div>
            </div>
        @endif

        @yield('content')
    </main>

    <footer class="site-footer">
        <div class="container d-flex flex-column flex-md-row justify-content-between gap-3">
            <div>
                <a class="wordmark" href="{{ route('home') }}">
                    <span class="wordmark__main">Multiverse</span>
                    <span class="wordmark__sub">Comics</span>
                </a>
                <p class="small-print mt-2 mb-0">&copy; {{ now()->year }} Multiverse Comics</p>
            </div>
            <p class="small-print mb-0 measure">
                Piancatelli Luciano, Gonzalez Brisa y Martinez Tomas.<br>
                Parcial 2, Portales y Comercio Electrónico (DWT4AP).
            </p>
        </div>
    </footer>
</body>
</html>
