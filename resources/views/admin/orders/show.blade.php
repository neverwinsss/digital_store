@extends('layouts.app')

@section('title', 'Заказ ' . $order->order_number)

@section('content')
    <h1>Заказ {{ $order->order_number }}</h1>

    <div class="card">
        <p><strong>Клиент:</strong> {{ $order->user->name }} / {{ $order->user->email }}</p>
        <p><strong>Сумма:</strong> {{ number_format($order->total, 2, '.', ' ') }} ₽</p>
        <p><strong>Комментарий:</strong> {{ $order->customer_comment ?: '—' }}</p>
        <p><strong>Статус:</strong> <span class="status">{{ $order->status_label }}</span></p>

        <form method="post" action="{{ route('admin.orders.status', $order) }}" class="actions">
            @csrf
            @method('patch')
            <select name="status" style="max-width:240px;">
                @foreach($statuses as $key => $label)
                    <option value="{{ $key }}" @selected($order->status === $key)>{{ $label }}</option>
                @endforeach
            </select>
            <button class="btn success" type="submit">Сменить статус</button>
        </form>
    </div>

    <h2>Товары в заказе</h2>
    <table class="table">
        <thead>
        <tr>
            <th>Товар</th>
            <th>Цена</th>
            <th>Кол-во</th>
            <th>Данные выдачи</th>
        </tr>
        </thead>
        <tbody>
        @foreach($order->items as $item)
            <tr>
                <td>{{ $item->product_title }}</td>
                <td>{{ number_format($item->price, 2, '.', ' ') }} ₽</td>
                <td>{{ $item->quantity }}</td>
                <td><pre style="white-space:pre-wrap; margin:0;">{{ $item->delivery_text ?: 'Не заполнено' }}</pre></td>
            </tr>
        @endforeach
        </tbody>
    </table>
@endsection
