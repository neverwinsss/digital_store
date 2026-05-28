@extends('layouts.app')

@section('title', 'Главная')

@section('content')
    <section class="hero">
        <h1>Интернет-магазин цифровых товаров</h1>
        <p>Ключи, подарочные карты, курсы, пресеты и другие цифровые продукты с выдачей через личный кабинет.</p>
        <a class="btn success" href="{{ route('products.index') }}">Смотреть товары</a>
    </section>

    <h2>Новинки</h2>
    <p class="muted">Эти товары подгружаются из БД по последним добавлениям.</p>

    <div class="grid">
        @forelse($newProducts as $product)
            @include('products.partials.card', ['product' => $product])
        @empty
            <div class="card">Пока нет товаров.</div>
        @endforelse
    </div>
@endsection
