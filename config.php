<?php
session_start();

// Данные для Beget.com
$host = 'localhost'; // Всегда localhost на Beget
$dbname = 'zane55uf_projektor'; // Имя БД из панели
$username = 'zane55uf_project_mysqluser'; // Пользователь БД
$password = 'Red21gik554'; // Пароль БД

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("Ошибка подключения к БД: " . $e->getMessage());
}

function sanitize_input($data) {
    return htmlspecialchars(trim($data));
}

// Функция для создания папок
function create_upload_dirs() {
    $upload_dirs = ['uploads/photos', 'uploads/music'];
    foreach ($upload_dirs as $dir) {
        if (!is_dir($dir)) {
            if (!mkdir($dir, 0755, true)) {
                die("Не удалось создать папку: $dir");
            }
        }
    }
}

// Создаем папки при подключении
create_upload_dirs();
?>