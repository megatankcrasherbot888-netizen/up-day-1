<?php
header('Content-Type: text/html; charset=utf-8');

$login = "bikbov";
$specials = ["!", "#", "$", "%"];

// Берём первые 3 буквы логина и переводим в верхний регистр
$prefix = mb_strtoupper(mb_substr($login, 0, 3));

// Генерируем случайное трёхзначное число и случайный спецсимвол
$number = rand(100, 999);
$special = $specials[rand(0, count($specials) - 1)];

// Склеиваем части пароля через точку и считаем длину
$password = $prefix . $number . $special;
$length = mb_strlen($password);

echo "Пароль: $password<br>";
echo "Длина пароля: $length<br>";

if ($length < 8) {
    $password .= str_repeat("!", 8 - $length);
    echo "Пароль после дополнения до 8 символов: $password<br>";
}

$finalLength = mb_strlen($password);
$masked = mb_substr($password, 0, 2) . str_repeat("*", $finalLength - 2);
echo "Замаскированный пароль: $masked<br>";
