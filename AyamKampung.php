<?php 
class HewanUnggas{
    public $ukuran;
    public $warna;
    public $suara;
    public $jenis;

    public function infoHewan() {
        return "Hewan ini adalah $this->jenis yang berukuran $this->ukuran, berwarna $this->warna, dan beruara $this->suara.<br><br>";
    }

    public function bertelur() {
        return "$this->jenis ini bertelur<br><br>";
    }
    public function berjalan() {
        return "$this->jenis berjalan dengan dua kaki";
    }
}

$HewanUnggas1 = new HewanUnggas();

$HewanUnggas1->ukuran = "Lebih kecil dari ayam negri";
$HewanUnggas1->warna = "Hitam dan coklat";
$HewanUnggas1->suara = "Kukuruyuuuk";
$HewanUnggas1->jenis = "Ayam Kampung";

echo $HewanUnggas1->infoHewan();
echo $HewanUnggas1->bertelur();
echo $HewanUnggas1->berjalan();


?>