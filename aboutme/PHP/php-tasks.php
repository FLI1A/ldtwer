<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>PHP: условия и циклы</title>
</head>
<body>

    <h1>Практика PHP</h1>

    <?php
        echo "<h2>Задача 1. Проверка числа</h2>";
        $number = -10;

        if ($number > 0) {
            echo "Число положительное<br>";
        } elseif ($number < 0) {
            echo "Число отрицательное<br>";
        } else {
            echo "Число равно нулю<br>";
        }

        if ($number % 2 === 0) {
            echo "Чётное<br>";
        } else {
            echo "Нечётное<br>";
        }

        echo "<h2>Задача 2. Оценка</h2>";
        $score = 85;

        if ($score < 0 || $score > 100) {
            echo "Ошибка: баллы от 0 до 100<br>";
        } elseif ($score >= 90) {
            echo "Оценка: 5<br>";
        } elseif ($score >= 75) {
            echo "Оценка: 4<br>";
        } elseif ($score >= 60) {
            echo "Оценка: 3<br>";
        } else {
            echo "Оценка: 2<br>";
        }

        echo "<h2>Задача 3. Циклы</h2>";
        
        echo "Числа от 1 до 20:<br>";
        for ($i = 1; $i <= 20; $i++) {
            echo $i . " ";
        }
        echo "<br><br>";

        echo "Чётные числа от 2 до 20:<br>";
        for ($i = 2; $i <= 20; $i += 2) {
            echo $i . " ";
        }
        echo "<br><br>";

        echo "Обратный отсчёт:<br>";
        $i = 5;
        while ($i >= 1) {
            echo $i . "<br>";
            $i--;
        }
        echo "<br>";

        $sum = 0;
        for ($i = 1; $i <= 10; $i++) {
            $sum = $sum + $i;
        }
        echo "Сумма от 1 до 10: " . $sum . "<br><br>";

        echo "Таблица умножения на 5:<br>";
        for ($i = 1; $i <= 10; $i++) {
            echo "5 × " . $i . " = " . (5 * $i) . "<br>";
        }

        echo "<h2>Задача 4. Массивы</h2>";
        $subjects = array(
            "Математика",
            "Информатика",
            "Физика",
            "История"
        );

        echo "Первый предмет: " . $subjects[0] . "<br>";
        echo "Второй предмет: " . $subjects[1] . "<br>";
        echo "Третий предмет: " . $subjects[2] . "<br>";
        echo "Четвёртый предмет: " . $subjects[3] . "<br>";
        echo "Количество предметов: " . count($subjects) . "<br>";

        echo "<h2>Задача 5. Список предметов и оценок</h2>";
        $subjects[] = "Английский язык";

        echo "<ul>";
        foreach ($subjects as $subject) {
            echo "<li>" . $subject . "</li>";
        }
        echo "</ul>";

        $grades = array(5, 4, 3, 5, 4);
        $gradesSum = 0;

        echo "Оценки: ";
        foreach ($grades as $grade) {
            echo $grade . " ";
            $gradesSum = $gradesSum + $grade;
        }
        echo "<br>Сумма оценок: " . $gradesSum . "<br>";

        echo "<h2>Успеваемость студента</h2>";
        $student = "Артём";
        $grades = array(5, 4, 3, 5, 4);

        echo "Студент: " . $student . "<br>";

        echo "Оценки:<ul>";
        $totalSum = 0;
        foreach ($grades as $grade) {
            echo "<li>" . $grade . "</li>";
            $totalSum += $grade;
        }
        echo "</ul>";

        $count = count($grades);
        $average = $totalSum / $count;

        echo "Количество оценок: " . $count . "<br>";
        echo "Сумма оценок: " . $totalSum . "<br>";
        echo "Средний балл: " . number_format($average, 2, '.', '') . "<br>";

        if ($average >= 3.5 && !in_array(2, $grades)) {
            echo "Итог: Зачёт<br>";
        } else {
            echo "Итог: Незачёт<br>";
        }
    ?>

</body>
</html>