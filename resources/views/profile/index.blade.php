@extends('layouts.app')

@section('title', 'Личный кабинет')

@section('content')
    <h1>Личный кабинет</h1>

    <div class="card">
        <p><strong>Имя:</strong> {{ auth()->user()->name }}</p>
        <p><strong>Email:</strong> {{ auth()->user()->email }}</p>
        @if(auth()->user()->is_admin)
            <p><a class="btn" href="{{ route('admin.products.index') }}">Перейти в админку</a></p>
        @endif
    </div>

    <h2>Мои заказы</h2>
    @if($orders->isEmpty())
        <div class="card">Заказов пока нет.</div>
    @else
        <table class="table">
            <thead>
            <tr>
                <th>Номер</th>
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
                    <td><span class="status">{{ $order->status_label }}</span></td>
                    <td>{{ number_format($order->total, 2, '.', ' ') }} ₽</td>
                    <td>{{ $order->created_at->format('d.m.Y H:i') }}</td>
                    <td><a class="btn small" href="{{ route('orders.show', $order) }}">Открыть</a></td>
                </tr>
            @endforeach
            </tbody>
        </table>
        <div class="pagination">{{ $orders->links() }}</div>
    @endif
@endsection
