<?php

// Запуск: php database/create_tables_mysqli.php
// Лучше использовать php artisan migrate, но этот файл оставлен как пример создания таблиц через mysqli.

$host = '127.0.0.1';
$user = 'root';
$password = '';
$database = 'your_db';
$port = 3306;

$mysqli = new mysqli($host, $user, $password, $database, $port);

if ($mysqli->connect_error) {
    die('Ошибка подключения: ' . $mysqli->connect_error . PHP_EOL);
}

$mysqli->set_charset('utf8mb4');

$columnCheck = $mysqli->query("SHOW COLUMNS FROM users LIKE 'is_admin'");
if ($columnCheck && $columnCheck->num_rows === 0) {
    $mysqli->query("ALTER TABLE users ADD COLUMN is_admin TINYINT(1) NOT NULL DEFAULT 0 AFTER password");
}

$sql = file_get_contents(__DIR__ . '/store_schema.sql');

if ($mysqli->multi_query($sql)) {
    do {
        if ($result = $mysqli->store_result()) {
            $result->free();
        }
    } while ($mysqli->more_results() && $mysqli->next_result());
}

if ($mysqli->error) {
    die('Ошибка SQL: ' . $mysqli->error . PHP_EOL);
}

echo 'Таблицы успешно созданы/обновлены.' . PHP_EOL;
