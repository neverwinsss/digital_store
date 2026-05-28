@extends('layouts.app')

@section('title', 'Оформление заказа')

@section('content')
    <h1>Оформление заказа</h1>
    <div class="card">
        <h2>Ваш заказ</h2>
        <table class="table">
            <thead>
            <tr>
                <th>Товар</th>
                <th>Количество</th>
                <th>Сумма</th>
            </tr>
            </thead>
            <tbody>
            @foreach($items as $item)
                <tr>
                    <td>{{ $item->product->title }}</td>
                    <td>{{ $item->quantity }}</td>
                    <td>{{ number_format($item->subtotal, 2, '.', ' ') }} ₽</td>
                </tr>
            @endforeach
            </tbody>
        </table>
        <h2>Итого: {{ number_format($total, 2, '.', ' ') }} ₽</h2>

        <form method="post" action="{{ route('orders.store') }}">
            @csrf
            <div class="field">
                <label for="customer_comment">Комментарий к заказу</label>
                <textarea id="customer_comment" name="customer_comment" placeholder="Например, ваш Telegram для связи">{{ old('customer_comment') }}</textarea>
            </div>
            <button class="btn success" type="submit">Оплатить</button>
        </form>
        <p class="muted">В демо-версии кнопка “Оплатить” сразу создаёт оплаченный заказ.</p>
    </div>
@endsection
