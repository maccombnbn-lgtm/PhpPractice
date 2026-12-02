<?php


class Book
 {
    
    public $title;   
    public $author;  
    private $year;   
    private $pages;  

    
    private function validateYear($y) {
        $currentYear = date("Y"); 
        
        
        if ($y >= 1450 && $y <= $currentYear) 
        {
            return $y;
        } else
         {

            return 0;
        }
    }

    public function __construct($title, $author, $year, $pages) {
        $this->title = $title;
        $this->author = $author;
      
        $this->year = $this->validateYear($year); 
        $this->pages = $pages;
    }

    public function getInfo() {
        return "\"" . $this->title . "\", " . $this->author . ", " . $this->year . " г., " . $this->pages . " стр.";
    }

    
    public function isThick() {
        if ($this->pages > 500) {
            return true;
        } else {
            return false;
        }
    }
    public function getYear() {
        return $this->year;
    }

    public function setYear($y) {
        $this->year = $this->validateYear($y);
    }
}

echo "<h3>Результат Задания 1 (Книги)</h3>";

$book1 = new Book("Война и мир", "Л. Н. Толстой", 1869, 1225);
$book2 = new Book("Гарри Поттер", "Дж. К. Роулинг", 1997, 400);
$book3 = new Book("PHP будущего", "Неизвестный автор", 2030, 350); 

$books = [$book1, $book2, $book3];

