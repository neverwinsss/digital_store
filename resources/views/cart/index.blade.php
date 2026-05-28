@extends('layouts.app')

@section('title', 'Корзина')

@section('content')
    <h1>Корзина</h1>

    @if($items->isEmpty())
        <div class="card">Корзина пустая. <a href="{{ route('products.index') }}">Перейти к товарам</a></div>
    @else
        <table class="table">
            <thead>
            <tr>
                <th>Товар</th>
                <th>Цена</th>
                <th>Количество</th>
                <th>Сумма</th>
                <th></th>
            </tr>
            </thead>
            <tbody>
            @foreach($items as $item)
                <tr>
                    <td><a href="{{ route('products.show', $item->product) }}">{{ $item->product->title }}</a></td>
                    <td>{{ number_format($item->product->price, 2, '.', ' ') }} ₽</td>
                    <td>
                        <form class="actions" method="post" action="{{ route('cart.update', $item) }}">
                            @csrf
                            @method('patch')
                            <input style="width:90px" type="number" min="1" max="99" name="quantity" value="{{ $item->quantity }}">
                            <button class="btn small" type="submit">OK</button>
                        </form>
                    </td>
                    <td>{{ number_format($item->subtotal, 2, '.', ' ') }} ₽</td>
                    <td>
                        <form method="post" action="{{ route('cart.destroy', $item) }}">
                            @csrf
                            @method('delete')
                            <button class="btn danger small" type="submit">Удалить</button>
                        </form>
                    </td>
                </tr>
            @endforeach
            </tbody>
        </table>

        <div class="card" style="margin-top:20px;">
            <h2>Итого: {{ number_format($total, 2, '.', ' ') }} ₽</h2>
            <a class="btn success" href="{{ route('checkout') }}">Оформить заказ</a>
        </div>
    @endif
@endsection
