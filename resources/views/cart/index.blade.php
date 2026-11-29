@extends('layouts.app')

@section('title', 'Carrito | Multiverse Comics')

@section('content')
    <div class="container">
        <div class="section-head">
            <h1>Carrito</h1>
            @if($items->isNotEmpty())
                <a href="{{ route('comics.index') }}" class="link-ink">Seguir comprando</a>
            @endif
        </div>

        @if($items->isEmpty())
            <div class="empty">
                <h2>Tu carrito está vacío</h2>
                <p class="text-muted-ink">Elegí un cómic en la tienda y tocá «Agregar».</p>
                <a href="{{ route('comics.index') }}" class="btn btn-ink">Ir a la tienda</a>
            </div>
        @else
            <div class="row g-4 align-items-start">
                <div class="col-lg-8">
                    <div class="panel">
                        @foreach($items as $item)
                            @php $comic = $item['comic']; @endphp
                            <div class="cart-row">
                                <a href="{{ route('comics.show', $comic) }}" class="cart-row__cover" tabindex="-1" aria-hidden="true">
                                    <img src="{{ $comic->cover_image_url }}" alt="">
                                </a>
                                <div>
                                    <div class="d-flex justify-content-between align-items-start gap-3">
                                        <div>
                                            <x-universe :universe="$comic->universe" class="mb-1" />
                                            <h2 class="h3 mb-1">
                                                <a href="{{ route('comics.show', $comic) }}" class="text-body text-decoration-none">{{ $comic->title }}</a>
                                            </h2>
                                            <p class="small-print mb-0">{{ $comic->formatted_price }} c/u</p>
                                        </div>
                                        <p class="fw-bold fs-5 mb-0 text-nowrap">${{ number_format($item['subtotal'], 0, ',', '.') }}</p>
                                    </div>

                                    <div class="d-flex flex-wrap align-items-end gap-3 mt-3">
                                        <form action="{{ route('cart.update', $comic) }}" method="post" class="d-flex align-items-end gap-2">
                                            @csrf
                                            @method('patch')
                                            <div>
                                                <label class="form-label small mb-1" for="quantity-{{ $comic->id }}">Cantidad</label>
                                                <input id="quantity-{{ $comic->id }}" type="number" name="quantity" value="{{ $item['quantity'] }}" min="1" max="{{ $comic->stock }}" class="form-control form-control-sm qty">
                                            </div>
                                            <button type="submit" class="btn btn-line btn-sm">Actualizar</button>
                                        </form>
                                        <form action="{{ route('cart.destroy', $comic) }}" method="post">
                                            @csrf
                                            @method('delete')
                                            <button type="submit" class="btn btn-quiet btn-sm">
                                                Quitar<span class="visually-hidden"> {{ $comic->title }}</span>
                                            </button>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>

                <aside class="col-lg-4" aria-labelledby="summary-title">
                    <div class="panel">
                        <h2 id="summary-title" class="h3">Resumen</h2>
                        <div class="summary-line">
                            <span>Subtotal</span>
                            <span>${{ number_format($total, 0, ',', '.') }}</span>
                        </div>
                        <div class="summary-line text-muted-ink">
                            <span>Envío</span>
                            <span>Se calcula al pagar</span>
                        </div>
                        <div class="summary-line align-items-center border-top border-2 border-dark mt-2 pt-3 mb-3">
                            <span class="fw-bold">Total</span>
                            <span class="price price--lg">${{ number_format($total, 0, ',', '.') }}</span>
                        </div>
                        <button type="button" class="btn btn-ink btn-lg w-100 mb-1" disabled aria-describedby="checkout-note">Pagar</button>
                        <p id="checkout-note" class="small-print text-center mb-3">El pago online todavía no está habilitado.</p>
                        <form action="{{ route('cart.clear') }}" method="post" onsubmit="return confirm('¿Vaciar el carrito? Se quitan todos los cómics.');">
                            @csrf
                            @method('delete')
                            <button type="submit" class="btn btn-quiet w-100">Vaciar carrito</button>
                        </form>
                    </div>
                </aside>
            </div>
        @endif
    </div>
@endsection
