@extends('layouts.app')

@section('title', $product->title)

@section('content')
    <div class="card">
        @if($product->image_url)
            <img src="{{ $product->image_url }}" alt="{{ $product->title }}" style="height: 320px;">
        @endif
        <h1>{{ $product->title }}</h1>
        <p>{{ $product->description }}</p>
        <p class="muted">Остаток: {{ $product->stock }}</p>
        <p class="price">{{ number_format($product->price, 2, '.', ' ') }} ₽</p>

        @auth
            <form action="{{ route('cart.add', $product) }}" method="post">
                @csrf
                <button class="btn success" type="submit">Добавить в корзину</button>
            </form>
        @else
            <a class="btn" href="{{ route('login') }}">Войти для покупки</a>
        @endauth
    </div>
@endsection
