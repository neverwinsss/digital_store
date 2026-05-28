@extends('layouts.app')

@section('title', 'Админка: товары')

@section('content')
    <h1>Админка: товары</h1>
    <p class="actions">
        <a class="btn success" href="{{ route('admin.products.create') }}">Добавить товар</a>
        <a class="btn secondary" href="{{ route('admin.orders.index') }}">Заказы</a>
    </p>

    <table class="table">
        <thead>
        <tr>
            <th>ID</th>
            <th>Название</th>
            <th>Цена</th>
            <th>Остаток</th>
            <th>Активен</th>
            <th></th>
        </tr>
        </thead>
        <tbody>
        @foreach($products as $product)
            <tr>
                <td>{{ $product->id }}</td>
                <td>{{ $product->title }}</td>
                <td>{{ number_format($product->price, 2, '.', ' ') }} ₽</td>
                <td>{{ $product->stock }}</td>
                <td>{{ $product->is_active ? 'Да' : 'Нет' }}</td>
                <td class="actions">
                    <a class="btn small" href="{{ route('admin.products.edit', $product) }}">Редактировать</a>
                    <form method="post" action="{{ route('admin.products.destroy', $product) }}" onsubmit="return confirm('Удалить товар?')">
                        @csrf
                        @method('delete')
                        <button class="btn danger small" type="submit">Удалить</button>
                    </form>
                </td>
            </tr>
        @endforeach
        </tbody>
    </table>
    <div class="pagination">{{ $products->links() }}</div>
@endsection
