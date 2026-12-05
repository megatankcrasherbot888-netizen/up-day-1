<?php
header('Content-Type: text/html; charset=utf-8');

function formatPrice($p) {
    return $p . " руб.";
}

$data = "молоко: 80, хлеб:45, сыр: 320, яблоки: 150, кофе: 540";
// Разрезаем строку в массив
$items = explode(",", $data);

$names = [];
$prices = [];

// Каждую позицию режем по двоеточию и раскладываем по двум массивам
foreach ($items as $item) {
    $parts = explode(":", $item);
    $names[] = trim($parts[0]);
    $prices[] = (int)trim($parts[1]);
}

$total = array_sum($prices);
$maxPrice = max($prices);
$minPrice = min($prices);
$avgPrice = round($total / count($prices));

$maxItem = $names[array_search($maxPrice, $prices)];
$minItem = $names[array_search($minPrice, $prices)];

echo "Общая сумма: " . formatPrice($total) . "<br>";
echo "Самый дорогой товар: $maxItem — " . formatPrice($maxPrice) . "<br>";
echo "Самый дешёвый товар: $minItem — " . formatPrice($minPrice) . "<br>";
echo "Средняя цена: " . formatPrice($avgPrice) . "<br>";

// Сортируем названия по алфавиту (sort меняет сам массив) и склеиваем в одну строку через implode
sort($names);
echo "Список товаров по алфавиту: " . implode(", ", $names) . "<br>";
