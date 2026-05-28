@extends('layouts.app')

@section('title', 'Все товары')

@section('content')
    <h1>Все товары</h1>

    <form method="get" class="card" style="margin-bottom: 20px;">
        <div class="field">
            <label for="q">Поиск</label>
            <input id="q" name="q" value="{{ request('q') }}" placeholder="Название или описание">
        </div>
        <button class="btn" type="submit">Найти</button>
        <a class="btn secondary" href="{{ route('products.index') }}">Сбросить</a>
    </form>

    <div class="grid">
        @forelse($products as $product)
            @include('products.partials.card', ['product' => $product])
        @empty
            <div class="card">Товары не найдены.</div>
        @endforelse
    </div>

    <div class="pagination">
        {{ $products->links() }}
    </div>
@endsection

