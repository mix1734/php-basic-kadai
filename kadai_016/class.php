
<?php
// Foodクラス
class Food {
    // プロパティ
    private $name;
    private $price;

    // コンストラクタ
    public function __construct($name, $price) {
        $this->name = $name;
        $this->price = $price;
    }

    // priceを出力するメソッド
    public function show_price() {
        echo $this->price;
    }
}

// Animalクラス
class Animal {
    // プロパティ
    private $name;
    private $height;
    private $weight;

    // コンストラクタ
    public function __construct($name, $height, $weight) {
        $this->name = $name;
        $this->height = $height;
        $this->weight = $weight;
    }

    // heightを出力するメソッド
    public function show_height() {
        echo $this->height;
    }
}

// インスタンスを作成
$food = new Food("potato", 250);
$animal = new Animal("potato", 60, 5000);

// インスタンスを出力
print_r($food);

echo "<br>";

print_r($animal);

echo "<br>";

// メソッドを実行
$food->show_price();

echo "<br>";

$animal->show_height();
?>
