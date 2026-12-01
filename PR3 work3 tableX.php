<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Таблица умножения</title>
</head>
<body>

    
    <h2>Генератор таблицы умножения</h2>
    <form method="get">
        <label for="number">Выберите число:</label>
        <select name="n" id="number">
            <option value="2">2</option>
            <option value="3">3</option>
            <option value="4">4</option>
            <option value="5">5</option>
            <option value="6">6</option>
            <option value="7">7</option>
            <option value="8">8</option>
            <option value="9">9</option>
           
            
        </select>
        
        <button type="submit">Показать</button>
    </form>

    <hr> 
    <?php
   
    if (isset($_GET['n'])) 
    {   
        $n = (int)$_GET['n'];       
        echo "<h3>Таблица умножения на $n</h3>";   
        echo "<table border='1' cellpadding='8' style='border-collapse: collapse;'>";
         
        for ($i = 1; $i <= 10; $i++) 
        {    
            $result = $n * $i;
            if ($result % 2 == 0) 
            {
                // Если чет
                echo "<tr style='background:#ffe9d2;'>";
            } 
            else 
            {
                // Если нечет
                echo "<tr>";
            }
            
            echo "<td>$n × $i</td>";
            echo "<td>$result</td>"; 
            echo "</tr>";
        }   
        echo "</table>";
        
    } 
    else 
    {
        
        echo "<p><i>Выберите число и нажмите "Показать"</i></p>";
    }
    ?>

</body>
</html>