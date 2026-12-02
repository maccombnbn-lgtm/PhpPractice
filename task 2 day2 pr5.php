<?php

class GameCharacter {
    
    const MAX_HP = 100;
    const MIN_DAMAGE = 5;
    const MAX_DAMAGE = 25;

    
    private $name;
    private $hp;
    private $level;
    private $log = array(); 

    
    public function __construct($name) {
        $this->name = $name;
        $this->hp = self::MAX_HP;
        $this->level = 1;
        
        $this->log[] = "Персонаж '" . $this->name . "' создан. HP: " . $this->hp . ", Уровень: " . $this->level;
    }

    
    public function takeDamage($dmg) {
        $this->hp = $this->hp - $dmg;
        if ($this->hp < 0) {
            $this->hp = 0; 
        }
        $this->log[] = $this->name . " получил урон " . $dmg . ". Осталось HP: " . $this->hp;
    }

    
    public function heal($amount) {
        $this->hp = $this->hp + $amount;
        if ($this->hp > self::MAX_HP) {
            $this->hp = self::MAX_HP; // 
        }
        $this->log[] = $this->name . " вылечился на " . $amount . ". Текущее HP: " . $this->hp;
    }

    
    public function levelUp() {
        $this->level = $this->level + 1;
        $this->log[] = $this->name . " повысил уровень уровень: " . $this->level;
    }

   
    public function __toString() {
        return "Герой " . $this->name . ": HP " . $this->hp . "/" . self::MAX_HP . ", уровень " . $this->level;
    }

    
    public function __call($name, $args) {
       
        if (str_starts_with($name, "attackWith")) {
            
            $weapon = substr($name, 10);
            $enemy = $args[0]; 
            
            
            $damage = rand(self::MIN_DAMAGE, self::MAX_DAMAGE);
            
            $this->log[] = "Атака оружием " . $weapon . ": урон " . $damage . " по врагу '" . $enemy . "'";
            
            return "Атака оружием " . $weapon . ": урон " . $damage;
        } else {
            return "способности нет";
        }
    }

    
    public function printLog() {
        echo "<ol>";
        
        for ($i = 0; $i < count($this->log); $i++) {
            echo "<li>" . $this->log[$i] . "</li>";
        }
        echo "</ol>";
    }

   
    public function __destruct() {
      
    }
}

echo "<h3>Результат Задания 2 (Игровой персонаж)</h3>";


$hero = new GameCharacter("Артур");


echo $hero->attackWithSword("Гоблин") . "<br>";
echo $hero->attackWithAxe("Орк") . "<br>";
echo $hero->attackWithBow("Скелет") . "<br>";


$hero->takeDamage(30);
$hero->heal(15);
$hero->levelUp();


echo "<br><strong>" . $hero . "</strong><br><br>";


echo "<strong>Журнал событий:</strong><br>";
$hero->printLog();


echo "<br>Попытка использовать несуществующую способность: " . $hero->flyToMoon() . "<br>";



?>