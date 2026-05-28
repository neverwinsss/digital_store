@extends('layouts.app')

@section('title', 'Добавить товар')

@section('content')
    <h1>Добавить товар</h1>
    <form class="card form" method="post" action="{{ route('admin.products.store') }}">
        @csrf
        @include('admin.products._form')
    </form>
@endsection



<header>
    <h1>Digital Store</h1>
</header>

<main>
    <section>
        <h2>Каталог товаров</h2>
        <article>
            <h3>Windows 11 Pro Key</h3>
            <p>Ключ активации Windows.</p>
        </article>
    </section>
</main>

<footer>
    <p>© Digital Store</p>
</footer>

