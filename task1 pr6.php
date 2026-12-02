<?php
abstract class Animal {
    public $name;
    public function __construct($name) {
        $this->name = $name;
    }
    abstract public function makeSound();
    public function introduce() {
        echo "Меня зовут " . $this->name . ", я говорю: " . $this->makeSound() . "<br>";
    }
}

interface Pet {
    public function play();
}

class Dog extends Animal implements Pet {
    public function makeSound() { return "Гав!"; }
    public function play() { echo "Собака " . $this->name . " приносит мячик.<br>"; }
}

class Cat extends Animal implements Pet {
    public function makeSound() { return "Мяу!"; }
    public function play() { echo "Кот " . $this->name . " играет с указкой.<br>"; }
}

class Cow extends Animal {
    public function makeSound() { return "Му-у!"; }
}

echo "<h3>Задание 1: Зоопарк</h3>";
$animals = [new Dog("Шарик"), new Cat("Мурзик"), new Cow("Буренка")];

foreach ($animals as $animal) {
    $animal->introduce();
}

foreach ($animals as $animal) {
    if ($animal instanceof Pet) {
        $animal->play();
    } else {
        echo $animal->name . " не играет.<br>";
    }
}
?>