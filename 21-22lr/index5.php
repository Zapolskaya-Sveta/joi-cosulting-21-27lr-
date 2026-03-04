<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Задание 5</title>
</head>
<body>
    <?php

    // Создаем константу. 
    define("NUM_E", 2.71828);

    // Выводим значение константы
    echo "Число e равно " . NUM_E . "<br><br>";

    $num_e1 = NUM_E;

    function showInfo($var) {
        echo "Тип: <b>" . gettype($var) . "</b> | Значение: <b>" . $var . "</b><br>";
    }

    echo "Исходное состояние <br>";
    showInfo($num_e1); // Тип double
    echo "<br>";

    // Последовательно меняем тип

    // Изменяем на СТРОКОВЫЙ 
    settype($num_e1, "string"); 
    echo "После преобразования в строку <br>";
    showInfo($num_e1); 
    echo "<br>";

    // Изменяем на ЦЕЛЫЙ 
    settype($num_e1, "integer");
    echo "После преобразования в целое число <br>";
    showInfo($num_e1); 
    echo "<br>";

    // Изменяем на БУЛЕВСКИЙ 
    settype($num_e1, "boolean");
    echo "После преобразования в булево <br>";
    showInfo($num_e1); 
    ?>
</body>
</html>