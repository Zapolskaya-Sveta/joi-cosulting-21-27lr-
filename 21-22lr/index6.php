<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Задание 6</title>
    <style>
        .block { margin-bottom: 10px; padding: 10px; border: 1px solid #ccc; }
    </style>
</head>
<body>
    <h2>Примеры предопределенных констант и переменных</h2>

    <?php
    // Задание 6: Пример использования предопределенных констант и суперглобальных массивов.

    echo "<div class='block'>";
    echo "<h3>Магические константы:</h3>";
    
    // __FILE__ содержит полный путь и имя текущего файла
    echo "Полный путь к этому файлу (constant __FILE__): <b>" . __FILE__ . "</b><br>";
    
    // __LINE__ содержит номер текущей строки кода
    echo "Номер текущей строки кода (constant __LINE__): <b>" . __LINE__ . "</b><br>";
    
    // __DIR__ содержит директорию файла
    echo "Директория файла (constant __DIR__): <b>" . __DIR__ . "</b><br>";
    echo "</div>";


    echo "<div class='block'>";
    echo "<h3>Стандартные константы PHP:</h3>";
    
    // PHP_VERSION - версия интерпретатора PHP
    echo "Версия PHP (PHP_VERSION): <b>" . PHP_VERSION . "</b><br>";
    
    // PHP_OS - операционная система, на которой запущен PHP
    echo "Операционная система сервера (PHP_OS): <b>" . PHP_OS . "</b><br>";
    echo "</div>";


    echo "<div class='block'>";
    echo "<h3>Суперглобальный массив \$_SERVER:</h3>";
    // $_SERVER содержит информацию о заголовках, путях и местоположениях скриптов.
    
    // Получаем информацию о браузере пользователя
    if(isset($_SERVER['HTTP_USER_AGENT'])) {
        echo "Ваш браузер (User Agent): <b>" . $_SERVER['HTTP_USER_AGENT'] . "</b><br>";
    }

    // IP адрес сервера
    if(isset($_SERVER['SERVER_ADDR'])) {
        echo "IP адрес сервера: <b>" . $_SERVER['SERVER_ADDR'] . "</b><br>";
    }
    
    // Имя хоста
    if(isset($_SERVER['HTTP_HOST'])) {
        echo "Имя хоста: <b>" . $_SERVER['HTTP_HOST'] . "</b><br>";
    }
    echo "</div>";
    ?>
</body>
</html>