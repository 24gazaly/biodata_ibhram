<?php
class Kucing {
    public $nama;

    public function __construct($nama) {
        $this->nama = $nama;
    }

    public function suara() {
        echo "{$this->nama} mengeong: Meong...\n";
    }
}

class Anjing {
    public $nama;

    public function __construct($nama) {
        $this->nama = $nama;
    }

    public function suara() {
        echo "{$this->nama} menggonggong: Guk guk...\n";
    }
}

// Penggunaan
$kucing = new Kucing("Kucing");
$kucing->suara();

$anjing = new Anjing("Anjing");
$anjing->suara();
?>
