# Интернет-магазин цифровых товаров на Laravel 10

Готовый минимальный модуль для Laravel 10: авторизация/регистрация, витрина, товары из БД, корзина, оформление заказа, личный кабинет, контакты и админка для товаров и заказов.

В этой версии добавлены:

- отдельный файл стилей `public/css/store.css`;
- подключение стилей в `resources/views/layouts/app.blade.php`;
- полный SQL-дамп для phpMyAdmin: `database/digital_store_phpmyadmin.sql`;
- обновлённый `database/store_schema.sql`, теперь он тоже содержит полную структуру БД.

## Установка через phpMyAdmin

1. Скопируй файлы архива в корень Laravel-проекта с заменой/добавлением.
2. Зайди в phpMyAdmin.
3. Импортируй файл:

```text
database/digital_store_phpmyadmin.sql
```

SQL создаёт базу `digital_store`, таблицы Laravel и таблицы магазина.

Если хостинг не разрешает `CREATE DATABASE`, создай базу вручную в панели хостинга, выбери её в phpMyAdmin и удали/закомментируй в SQL строки:

```sql
CREATE DATABASE IF NOT EXISTS `digital_store` ...;
USE `digital_store`;
```

4. В `.env` укажи доступы к базе:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=digital_store
DB_USERNAME=root
DB_PASSWORD=
```

На хостинге `DB_USERNAME`, `DB_PASSWORD` и иногда `DB_HOST` будут другими — бери их из панели управления хостингом.

5. Очисти кэш Laravel:

```bash
php artisan optimize:clear
```

## Установка через миграции Laravel

Если хочешь использовать миграции вместо SQL-импорта:

```bash
php artisan migrate --seed
```

## Доступ администратора

После импорта SQL или запуска сидеров будет создан администратор:

- Email: `admin@example.com`
- Пароль: `password`

Также есть демо-покупатель:

- Email: `user@example.com`
- Пароль: `password`

После установки обязательно поменяй пароли.

## Логика статусов заказа

- Товар в корзине — пользователь просто добавил товар, заказа еще нет.
- `paid` / `Оплачено` — пользователь нажал кнопку “Оплатить”, заказ создан и корзина очищена.
- `ready` / `Можно забирать` — администратор в админке подтвердил выдачу цифрового товара.
- `completed` / `Завершён` — заказ закрыт.
- `cancelled` / `Отменён` — заказ отменён.

## Структура

- `routes/web.php` — все маршруты.
- `app/Http/Controllers` — публичная часть, авторизация, корзина, заказ, профиль.
- `app/Http/Controllers/Admin` — админка товаров и заказов.
- `app/Models` — модели Product, CartItem, Order, OrderItem, User.
- `database/migrations` — таблицы БД для варианта с `php artisan migrate`.
- `database/seeders` — тестовые товары и админ для варианта с `php artisan db:seed`.
- `database/digital_store_phpmyadmin.sql` — полный SQL для импорта в phpMyAdmin.
- `public/css/store.css` — стили сайта.
- `resources/views` — Blade-шаблоны.

## Важно

Оплата здесь сделана как имитация: при нажатии “Оплатить” заказ сразу получает статус `paid`. Для реальной оплаты нужно подключать платежный шлюз и менять статус только после webhook от платежной системы.
