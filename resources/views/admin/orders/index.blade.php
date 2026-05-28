@extends('layouts.app')

@section('title', 'Админка: заказы')

@section('content')
    <h1>Админка: заказы</h1>
    <p class="actions">
        <a class="btn secondary" href="{{ route('admin.products.index') }}">Товары</a>
    </p>

    <form class="card" method="get" style="margin-bottom:20px;">
        <div class="field">
            <label for="status">Фильтр по статусу</label>
            <select id="status" name="status">
                <option value="">Все</option>
                @foreach($statuses as $key => $label)
                    <option value="{{ $key }}" @selected(request('status') === $key)>{{ $label }}</option>
                @endforeach
            </select>
        </div>
        <button class="btn" type="submit">Показать</button>
    </form>

    <table class="table">
        <thead>
        <tr>
            <th>Номер</th>
            <th>Клиент</th>
            <th>Статус</th>
            <th>Сумма</th>
            <th>Дата</th>
            <th></th>
        </tr>
        </thead>
        <tbody>
        @foreach($orders as $order)
            <tr>
                <td>{{ $order->order_number }}</td>
                <td>{{ $order->user->name }}<br><span class="muted">{{ $order->user->email }}</span></td>
                <td><span class="status">{{ $order->status_label }}</span></td>
                <td>{{ number_format($order->total, 2, '.', ' ') }} ₽</td>
                <td>{{ $order->created_at->format('d.m.Y H:i') }}</td>
                <td><a class="btn small" href="{{ route('admin.orders.show', $order) }}">Открыть</a></td>
            </tr>
        @endforeach
        </tbody>
    </table>
    <div class="pagination">{{ $orders->links() }}</div>
@endsection
