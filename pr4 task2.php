<?php

class Product {
    public $title;
    public $price;

    public function __construct($title, $price) {
        $this->title = $title;
        $this->price = $price;
    }

    
    public function getTitle() {
        return $this->title;
    }
    
    public function getPrice() {
        return $this->price;
    }
}


class Cart {
    
    private $items = [];
    
    
    public static $totalCarts = 0;

   
    public function __construct() {
        $this->items = [];
        
        self::$totalCarts++;
    }

    
    public function addProduct(Product $p) {
        
        $this->items[] = $p;
    }

    
      
     
    public function getTotal() {
        $sum = 0;
        foreach ($this->items as $item) {
            
            $sum += $item->price;
        }
        return $sum;
    }

   
     
   
     
    public function getCount() {
        
        return count($this->items);
    }

    public function printReceipt() {
        echo "<h2>Чек</h2>\n";
        
        
        if (empty($this->items)) {
            echo "Корзина пуста.<br>";
            return;
        }
        
        
        echo "<table border='1' cellpadding='5' cellspacing='0'>\n";
        echo "<tr><th>Товар</th><th>Цена, руб.</th></tr>\n";
        
       
        foreach ($this->items as $item) {
            echo "<tr><td>{$item->title}</td><td>{$item->price}</td></tr>\n";
        }
        echo "</table><br>\n";
        
        $totalPrice = $this->getTotal();
        $totalCount = $this->getCount();
        echo "Всего товаров: $totalCount шт.<br>";
        echo "Итого: $totalPrice руб.<br>";
        
        $discount = 0;
        
        if ($totalPrice > 10000) {
            $discount = $totalPrice * 0.05; 
            $totalPrice -= $discount; 
            echo "Применена скидка 5%: -$discount руб.<br>";
        }
        
        echo "К оплате: $totalPrice руб.<br><br>";
    }
    
    
     
    public static function printSummary() 
    {
        echo "=== Сводка по системе ===<br>";
        echo "Всего создано корзин: " . self::$totalCarts . "<br>";
        echo "=";
    }
}

echo "<h1>Демонстрация класса Cart</h1>\n";


$phone = new Product("Смартфон", 25000);
$book = new Product("Учебник по PHP", 900);
$mouse = new Product("Мышь USB", 500);
$keyboard = new Product("Клавиатура механическая", 3500);

echo "1. Создана корзина.<br>";
$cart1 = new Cart();
$cart1->addProduct($phone);
$cart1->addProduct($book);
$cart1->addProduct($mouse);
$cart1->printReceipt();

echo "2. Создана вторая корзина ";
$cart2 = new Cart();
$cart2->addProduct($phone); 
$cart2->addProduct($keyboard);
$cart2->addProduct($book);
$cart2->printReceipt();

Cart::printSummary(); 


echo "3. Создана третья корзина";
$cart3 = new Cart();
$cart3->printSummary(); 

?>