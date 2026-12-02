<?php
header('Content-Type: text/html; charset=utf-8');

// Счётчик, сколько раз вывелось слово Fizz
$fizzCount = 0;

// Перебираем числа от 1 до 30 включительно
for ($i = 1; $i <= 30; $i++) {
    // Остаток от деления на 2 равен 0 -> число чётное, иначе нечётное
    $parity = ($i % 2 === 0) ? 'чётное' : 'нечётное';

    // Сначала проверяем делимость сразу на 3 и на 5, иначе сработало бы только первое условие
    if ($i % 3 === 0 && $i % 5 === 0) {
        $result = 'FizzBuzz';
    } elseif ($i % 3 === 0) {
        $result = 'Fizz';
        $fizzCount++;
    } elseif ($i % 5 === 0) {
        $result = 'Buzz';
    } else {
        $result = $i;
    }

    // Если вывели само число — просто пишем чётность; если слово — уточняем, какое это было число
    if ($result === $i) {
        echo "$result ($parity)<br>";
    } else {
        echo "$result ($parity, т.к. $i)<br>";
    }
}

echo "<br>Сколько раз было напечатано Fizz: $fizzCount";