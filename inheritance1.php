<?php
// Class Induk
class Hewan {
    public $nama;
    
    public function __construct($nama) {
        $this->nama = $nama;
    }

    public function suara() {
        echo "{$this->nama} membuat suara.\n";
    }
}

// Class Turunan: Kucing
class Kucing extends Hewan {
    public function suara() {
        echo "{$this->nama} mengeong: Meong...\n";
    }
}

// Class Turunan: Anjing
class Anjing extends Hewan {
    public function suara() {
        echo "{$this->nama} menggonggong: Guk guk...\n";
    }
}

// Penggunaan Class
$kucing = new Kucing("Kucing");
$kucing->suara();

$anjing = new Anjing("Anjing");
$anjing->suara();
?>
