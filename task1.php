<?php
header('Content-Type: text/html; charset=utf-8');

$login = "bikbov";
$specials = ["!", "#", "$", "%"];

// Берём первые 3 буквы логина и переводим в верхний регистр (mb_* корректно работают с UTF-8)
$prefix = mb_strtoupper(mb_substr($login, 0, 3));
// Генерируем случайное трёхзначное число и случайный спецсимвол из массива
$number = rand(100, 999);
$special = $specials[rand(0, count($specials) - 1)];

// Склеиваем части пароля через точку и считаем длину
$password = $prefix . $number . $special;
$length = mb_strlen($password);

echo "Пароль: $password<br>";
echo "Длина пароля: $length<br>";

// Если пароль короче 8 символов — дописываем в конец недостающее количество знаков "!"
if ($length < 8) {
    $password .= str_repeat("!", 8 - $length);
    echo "Пароль после дополнения до 8 символов: $password<br>";
}

// Маскировка: оставляем первые 2 символа, остальные заменяем на звёздочки
$finalLength = mb_strlen($password);
$masked = mb_substr($password, 0, 2) . str_repeat("*", $finalLength - 2);
echo "Замаскированный пароль: $masked<br>";