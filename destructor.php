
<?php

class Hero {

    // Properti non-statis
    public $nama;
    public $attack_power;
    public $health;

    // Properti statis
    public static $jumlah_hero = 0;

    // Constructor
    public function __construct($nama, $attack_power, $health) {

        $this->nama = $nama;
        $this->attack_power = $attack_power;
        $this->health = $health;

        // Menambah jumlah hero
        self::$jumlah_hero++;

        echo "Hero " . $this->nama . " berhasil dibuat.<br>";
    }

    // Destructor
    public function __destruct() {
        echo "Objek hero <b>{$this->nama}</b> telah dihapus dari memori komputer.<br>";
    }

    // Method menyerang
    public function menyerang() {
        echo $this->nama . " (" . $this->attack_power . ") menebas dengan health " . $this->health . "<br>";
    }

    // Method statis
    public static function getJumlahHero() {
        return self::$jumlah_hero;
    }
}

// Membuat objek
$yorichi = new Hero("Yorichi", "Tebasan", 100);
$toji = new Hero("Toji", "Kutukan", 100);

// Memanggil method
$yorichi->menyerang();
$toji->menyerang();

echo "<hr>";

// Menampilkan jumlah hero
echo "Total hero yang berhasil dibuat: " . Hero::getJumlahHero() . " hero.<br>";

// Menghapus objek Yorichi
unset($yorichi);

// Memeriksa apakah objek masih ada
if (isset($yorichi)) {
    echo "Status: Objek masih ada di memori.<br>";
} else {
    echo "Status: Objek sudah tidak ada di memori.<br>";
}

?>
