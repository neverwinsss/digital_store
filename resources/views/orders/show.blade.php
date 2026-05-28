@extends('layouts.app')

@section('title', 'Заказ ' . $order->order_number)

@section('content')
    <h1>Заказ {{ $order->order_number }}</h1>

    <div class="card">
        <p>Статус: <span class="status">{{ $order->status_label }}</span></p>
        <p>Сумма: <strong>{{ number_format($order->total, 2, '.', ' ') }} ₽</strong></p>
        <p class="muted">Создан: {{ $order->created_at->format('d.m.Y H:i') }}</p>
    </div>

    <h2>Товары</h2>
    <table class="table">
        <thead>
        <tr>
            <th>Товар</th>
            <th>Цена</th>
            <th>Кол-во</th>
            <th>Выдача</th>
        </tr>
        </thead>
        <tbody>
        @foreach($order->items as $item)
            <tr>
                <td>{{ $item->product_title }}</td>
                <td>{{ number_format($item->price, 2, '.', ' ') }} ₽</td>
                <td>{{ $item->quantity }}</td>
                <td>
                    @if($order->status === \App\Models\Order::STATUS_READY || $order->status === \App\Models\Order::STATUS_COMPLETED)
                        <pre style="white-space:pre-wrap; margin:0;">{{ $item->delivery_text ?: 'Администратор не добавил данные выдачи.' }}</pre>
                    @else
                        <span class="muted">Данные появятся после подтверждения администратором.</span>
                    @endif
                </td>
            </tr>
        @endforeach
        </tbody>
    </table>
@endsection
