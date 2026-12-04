<?php

class Hero {
    public $nama;
    public $attack_power;
    public $health;

    public function __construct($nama, $attack_power, $health){
        $this-> nama = $nama;
        $this-> attac_kpower = $attack_power;
        $this-> health = $health;
    }
    public function menyerang (){
        echo $this->nama . " menebas " . $this->health . "<br>";
    }
 }

 // object 1
 $yorichi = new Hero ("yorichi", "25", "menebas");

 // object 2
 $toji = new Hero ("toji", "25", "menebas");

 // memanggil method
 $yorichi->menyerang();
 $toji->menyerang();

 ?>