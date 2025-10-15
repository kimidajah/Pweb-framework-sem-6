<?php
class Fruit {
    public $color;

    public function __construct($color) {
        $this->color = $color;
    }

    // Masih protected, hanya bisa diakses oleh class ini dan turunannya
    protected function intro() {
        echo "The fruit color is {$this->color}.<br>";
    }
}

class Strawberry extends Fruit {
    public $name;
    public $weight;

    // Constructor di Strawberry menangani semua properti
    public function __construct($name, $color, $weight) {
        parent::__construct($color); // panggil constructor parent
        $this->name = $name;
        $this->weight = $weight;
    }

    public function message() {
        echo "This is the detail about the fruit:<br>";
        echo "Name: {$this->name}<br>";
        echo "Weight: {$this->weight} gram<br>";
        $this->intro(); // OK karena subclass bisa akses protected
    }
}

// Contoh penggunaan
$strawberry = new Strawberry("Strawberry", "red", 50);
$strawberry->message();

// Tidak bisa akses intro langsung dari luar (tetap error jika ini dijalankan):
// $fruit = new Fruit("blue");
// $fruit->intro(); // <-- ini tetap error karena protected
?>
