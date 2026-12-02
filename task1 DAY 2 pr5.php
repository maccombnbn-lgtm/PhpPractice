<?php
// =========================================================
// ЗАДАНИЕ 1: Класс "Дробь" (Fraction)
// =========================================================

class Fraction 
{
    
    private $numerator;   
    private $denominator; 
    
    
    const DEFAULT_DENOMINATOR = 1;

    
    public function __construct($numerator, $denominator) 
    {
        $this->numerator = $numerator;
        
        
        if ($denominator == 0) 
        {
            echo " знаменатель не может быть 0";
            $this->denominator = self::DEFAULT_DENOMINATOR;
        } else 
        {
            $this->denominator = $denominator;
        }
    }

    
    public function __toString() 
    {
        return $this->numerator . "/" . $this->denominator;
    }

    
    public function toDecimal() 
    {
        $result = $this->numerator / $this->denominator;
        return round($result, 2); 
    }

    
    public function __get($name) {
        if ($name == "decimal") {
            return $this->toDecimal();
        } elseif ($name == "numerator" || $name == "denominator") {
            return $this->$name;
        } else {
            return "нет такого свойства";
        }
    }

    
    public function __set($name, $value) 
    {
        if ($name == "numerator") 
        {
            $this->numerator = $value;
        } elseif ($name == "denominator") 
        {
            if ($value != 0) 
            {
                $this->denominator = $value;
            } else
             {
                echo " Нельзя  знаменатель  0";
            }
        }
    }

    
    public function __isset($name)
     {
        return isset($this->$name);
    }
    
    
    public function __destruct()
     {
        
         
    }
}

echo "<h3>Результат Задания 1 (Дробь)</h3>";

$f1 = new Fraction(3, 4);
echo "Вывод дроби f1 через echo: " . $f1 . "<br>";
echo "Вывод дроби f1 через свойство decimal: " . $f1->decimal . "<br><br>";

$f2 = new Fraction(10, 0);
echo "Вывод дроби f2 через echo: " . $f2 . "<br>";
echo "Вывод дроби f2 через свойство decimal: " . $f2->decimal . "<br>";
echo "Проверка isset для numerator: ";
var_dump(isset($f2->numerator)); 
echo "<br><hr><br>";
