<?php
$fizzCount = 0; 

for ($i = 1; $i <= 30; $i++) {
    // Определяем чётность числа 
    $parity = ($i % 2 == 0) ? "чётное" : "нечётное";
    
    // Проверка делимости
    if ($i % 3 == 0 && $i % 5 == 0) {
        echo "FizzBuzz ($parity)<br>";
    } elseif ($i % 3 == 0) {
        echo "Fizz ($parity)<br>";
        $fizzCount++; 
    // Увеличиваем счётчик только когда выведено строго "Fizz"
    } elseif ($i % 5 == 0) {
        echo "Buzz ($parity)<br>";
    } else {
        echo "$i ($parity)<br>";
    }
}

// Вывод итогового количества
echo "<br>Всего раз было напечатано 'Fizz': $fizzCount";
?>