<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Лабораторная работа №22 (Вариант 16)</title>
    <style>
        body { font-family: sans-serif; line-height: 1.6; padding: 20px; }
        .task { border: 1px solid #ccc; padding: 15px; margin-bottom: 20px; border-radius: 5px; background: #f9f9f9; }
        h3 { margin-top: 0; color: #333; border-bottom: 2px solid #007bff; padding-bottom: 5px; display: inline-block; }
        .result { font-weight: bold; color: #0056b3; }
        .error { color: red; font-weight: bold; }
    </style>
</head>
<body>

    <h1>Лабораторная работа №22 (Вариант 16)</h1>
    <p><a href="index.php">← Вернуться в главное меню</a></p>

    <!-- ЗАДАНИЕ 2: Дата и время -->
    <div class="task">
        <h3>Задание 2: Дни в месяце</h3>
        <p>Условие: Вывести, сколько дней в текущем месяце.</p>
        <?php
            // date('t') возвращает количество дней в указанном месяце (по умолчанию - текущем)
            $daysInMonth = date('t');
            echo "В текущем месяце (" . date('F') . ") дней: <span class='result'>$daysInMonth</span>";
        ?>
    </div>

    <!-- ЗАДАНИЕ 3: Циклы (While) -->
    <div class="task">
        <h3>Задание 3: Цикл While</h3>
        <p>Условие: Вывести Фамилию и Имя n+5 раз (n=16). Итого: 21 раз.</p>
        <?php
            $n = 16; // Номер варианта
            $count = $n + 5; // Сколько раз выводить (21)
            $i = 0; // Счетчик цикла
            
            echo "<div style='max-height: 100px; overflow-y: scroll; border:1px solid #ddd; padding:5px;'>";
            // Цикл while выполняется, пока условие истинно
            while ($i < $count) {
                // Выводим номер итерации и текст
                echo ($i + 1) . ". Запольская Светлана<br>";
                $i++; // Увеличиваем счетчик
            }
            echo "</div>";
        ?>
    </div>

    <!-- ЗАДАНИЕ 4: Массивы -->
    <div class="task">
        <h3>Задание 4: Массивы</h3>
        <p>Условие: Массив из 7 чисел, добавить элемент, удалить минимальный.</p>
        <?php
            // 1. Формируем массив из 7 целых элементов
            $array = [12, 45, 7, 23, 89, 5, 67];
            
            echo "Исходный массив: [" . implode(", ", $array) . "]<br>";

            // 2. Добавить в конец массива еще один элемент
            $array[] = 99;
            echo "После добавления (99): [" . implode(", ", $array) . "]<br>";

            // 3. Удалить минимальный элемент
            $minVal = min($array); // Находим минимальное значение (это 5)
            $key = array_search($minVal, $array); // Находим индекс этого значения
            
            if ($key !== false) {
                unset($array[$key]); // Удаляем элемент по индексу
            }

            // 4. Вывести измененный массив
            echo "Удалили минимум ($minVal): <span class='result'>[" . implode(", ", $array) . "]</span>";
        ?>
    </div>

    <!-- ЗАДАНИЕ 5: Строки -->
    <div class="task">
        <h3>Задание 5: Строки</h3>
        <?php
            $s1 = "Я люблю Беларусь";
            $s2 = "Я учусь в Политехническом колледже";
            $variant = 16;
        ?>
        <p>Строка S1: "<?php echo $s1; ?>"<br>
           Строка S2: "<?php echo $s2; ?>"</p>

        <?php
            // 1. Определить длину строки S2
            // Используем mb_strlen для корректной работы с русскими буквами
            $lenS2 = mb_strlen($s2, 'UTF-8');
            echo "1. Длина строки S2: <span class='result'>$lenS2</span> символов.<br>";

            // 2. Выделить n-ый символ в строке S1 (n=16) и его код
            // Символы нумеруются с 0, поэтому 16-й символ имеет индекс 15
            if ($variant <= mb_strlen($s1, 'UTF-8')) {
                $char = mb_substr($s1, $variant - 1, 1, 'UTF-8');
                // mb_ord возвращает код символа (Unicode)
                $code = mb_ord($char, 'UTF-8');
                echo "2. $variant-й символ в S1: <span class='result'>'$char'</span> (Код: $code)<br>";
            } else {
                echo "2. Ошибка: строка слишком короткая для варианта $variant.<br>";
            }

            // 3. Заменить слово Беларусь на Брест
            $newS1 = str_replace("Беларусь", "Брест", $s1);
            echo "3. Замена: <span class='result'>$newS1</span>";
        ?>
    </div>

    <!-- ЗАДАНИЕ 6: Пользовательская функция и исключения -->
    <div class="task">
        <h3>Задание 6: Функция y = |x-2| / |x-1|</h3>
        <?php
            // Объявление функции
            function calculateFunction($x) {
                // Проверка на деление на ноль (x не может быть равен 1)
                if ($x == 1) {
                    // Выбрасываем исключение
                    throw new Exception("Деление на ноль! x не может быть равен 1.");
                }
                
                // Расчет по формуле
                $y = abs($x - 2) / abs($x - 1);
                return $y;
            }

            // Тестируем функцию с разными значениями
            $testValues = [5, 1, 0]; // 5 - ок, 1 - ошибка, 0 - ок

            foreach ($testValues as $val) {
                echo "При x = <b>$val</b>: ";
                try {
                    // Пытаемся выполнить функцию
                    $result = calculateFunction($val);
                    // Округляем результат до 2 знаков
                    echo "y = <span class='result'>" . round($result, 2) . "</span><br>";
                } catch (Exception $e) {
                    // Если произошла ошибка (исключение), ловим её здесь
                    echo "<span class='error'>" . $e->getMessage() . "</span><br>";
                }
            }
        ?>
    </div>

</body>
</html>