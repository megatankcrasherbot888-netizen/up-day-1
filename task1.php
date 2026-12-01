<?php 
header('Content-Type: text/html; charset=utf-8'); 
 
$rub = 15000; 
$usdRate = 92.5; 
$eurRate = 99.8; 
$commission = 0.02; 
 
$usd = round(($rub / $usdRate) * (1 - $commission), 2); 
$eur = round(($rub / $eurRate) * (1 - $commission), 2); 
 
echo "$rub руб. = $usd долларов (с учётом комиссии)<br>"; 
echo "$rub руб. = $eur евро (с учётом комиссии)<br>"; 
 
if ($usd < 100) { 
    echo "Сумма слишком мала для обмена<br>"; 
} 