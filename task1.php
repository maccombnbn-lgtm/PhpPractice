<?php

$rub = 15000;
$usdRate = 92.5;
$eurRate = 99.8;
$commission = 0.02; 


$usdBefore = $rub / $usdRate;
$eurBefore = $rub / $eurRate;


$usdAfter = $usdBefore * (1 - $commission);
$eurAfter = $eurBefore * (1 - $commission);

// Округляем до 2 знаков после запятой 
$usdAfter = round($usdAfter, 2);
$eurAfter = round($eurAfter, 2);

// Выводим результаты
echo "$rub руб. = $usdAfter долларов (с учётом комиссии)<br>";
echo "$rub руб. = $eurAfter евро (с учётом комиссии)<br>";

//  Проверка с помощью if
if ($usdAfter < 100) {
    echo "Сумма слишком мала для обмена долларов.<br>";
} else {
    echo "Сумма для обмена долларов достаточна.<br>";
}
?>