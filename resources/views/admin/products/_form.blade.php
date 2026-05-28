<div class="field">
    <label for="title">Название</label>
    <input id="title" name="title" value="{{ old('title', $product->title ?? '') }}" required>
</div>
<div class="field">
    <label for="description">Описание</label>
    <textarea id="description" name="description" required>{{ old('description', $product->description ?? '') }}</textarea>
</div>
<div class="field">
    <label for="price">Цена</label>
    <input id="price" type="number" step="0.01" min="0" name="price" value="{{ old('price', $product->price ?? '') }}" required>
</div>
<div class="field">
    <label for="image_url">Ссылка на изображение</label>
    <input id="image_url" name="image_url" value="{{ old('image_url', $product->image_url ?? '') }}" placeholder="https://example.com/image.jpg">
</div>
<div class="field">
    <label for="delivery_text">Данные выдачи цифрового товара</label>
    <textarea id="delivery_text" name="delivery_text" placeholder="Ключ, ссылка на скачивание, инструкция">{{ old('delivery_text', $product->delivery_text ?? '') }}</textarea>
</div>
<div class="field">
    <label for="stock">Остаток</label>
    <input id="stock" type="number" min="0" name="stock" value="{{ old('stock', $product->stock ?? 0) }}" required>
</div>
<label style="display:flex; gap:8px; align-items:center; margin-bottom:14px;">
    <input style="width:auto" type="checkbox" name="is_active" value="1" @checked(old('is_active', $product->is_active ?? true))>
    Активен на сайте
</label>
<button class="btn success" type="submit">Сохранить</button>
<a class="btn secondary" href="{{ route('admin.products.index') }}">Назад</a>
