<?php

class laptop{
    public $pemilik;
    public function hidupkan_laptop() {
        return "hidupkan laptop";
    }
} 

$laptop_anto = new laptop();
$laptop_anto -> pemilik = "anto";
echo $laptop_anto ->pemilik;
echo $laptop_anto -> hidupkan_laptop();

?>