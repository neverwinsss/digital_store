<!doctype html>
<html lang="ru">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Digital Store')</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700;800;900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/store.css') }}">
    @stack('styles')
</head>
<body>
<nav class="nav">
    <div class="container nav-row">
        <a class="brand" href="{{ route('home') }}">Digital Store</a>
        <div class="menu">
            <a class="{{ request()->routeIs('home') ? 'active' : '' }}" href="{{ route('home') }}">Главная</a>
            <a class="{{ request()->routeIs('products.*') ? 'active' : '' }}" href="{{ route('products.index') }}">Товары</a>
            <a class="{{ request()->routeIs('contacts') ? 'active' : '' }}" href="{{ route('contacts') }}">Контакты</a>
            @auth
                <a class="{{ request()->routeIs('cart.*') ? 'active' : '' }}" href="{{ route('cart.index') }}">Корзина</a>
                <a class="{{ request()->routeIs('profile') || request()->routeIs('orders.*') ? 'active' : '' }}" href="{{ route('profile') }}">Личный кабинет</a>
                @if(auth()->user()->is_admin)
                    <a class="{{ request()->routeIs('admin.*') ? 'active' : '' }}" href="{{ route('admin.products.index') }}">Админка</a>
                @endif
                <form action="{{ route('logout') }}" method="post">
                    @csrf
                    <button type="submit">Выйти</button>
                </form>
            @else
                <a class="{{ request()->routeIs('login') ? 'active' : '' }}" href="{{ route('login') }}">Вход</a>
                <a class="{{ request()->routeIs('register') ? 'active' : '' }}" href="{{ route('register') }}">Регистрация</a>
            @endauth
        </div>
    </div>
</nav>

<main class="main">
    <div class="container">
        @if(session('success'))
            <div class="alert success">{{ session('success') }}</div>
        @endif
        @if(session('error'))
            <div class="alert error">{{ session('error') }}</div>
        @endif
        @if($errors->any())
            <div class="alert error">
                @foreach($errors->all() as $error)
                    <div>{{ $error }}</div>
                @endforeach
            </div>
        @endif

        @yield('content')
    </div>
</main>

<footer class="footer">
    <div class="container">© {{ date('Y') }} Digital Store. Магазин цифровых товаров.</div>
</footer>
</body>
</html>
