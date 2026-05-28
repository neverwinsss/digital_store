<div class="card">
    @if($product->image_url)
        <img src="{{ $product->image_url }}" alt="{{ $product->title }}">
    @endif
    <h3>{{ $product->title }}</h3>
    <p class="muted">{{ \Illuminate\Support\Str::limit($product->description, 95) }}</p>
    <p class="price">{{ number_format($product->price, 2, '.', ' ') }} ₽</p>
    <div class="actions">
        <a class="btn small" href="{{ route('products.show', $product) }}">Подробнее</a>
        @auth
            <form action="{{ route('cart.add', $product) }}" method="post">
                @csrf
                <button class="btn success small" type="submit">В корзину</button>
            </form>
        @else
            <a class="btn success small" href="{{ route('login') }}">Войти для покупки</a>
        @endauth
    </div>
</div>
