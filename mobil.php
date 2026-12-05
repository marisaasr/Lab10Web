
<?php

class Mobil
{
    private $warna;
    private $merk;
    private $harga;

    public function __construct($warna = "Biru", $merk = "BMW", $harga = 10000000)
    {
        $this->warna = $warna;
        $this->merk = $merk;
        $this->harga = $harga;
    }

    public function gantiWarna($warnaBaru)
    {
        $this->warna = $warnaBaru;
    }

    public function tampilkanInfo()
    {
        echo "Merk: " . htmlspecialchars($this->merk) . "<br>";
        echo "Warna: " . htmlspecialchars($this->warna) . "<br>";
        echo "Harga: Rp " . number_format($this->harga, 0, ',', '.');
        echo "<hr>";
    }
}

// Membuat object
$mobilA = new Mobil();
$mobilB = new Mobil("Hijau", "Toyota", 250000000);

echo "<h2>Mobil Pertama</h2>";
$mobilA->tampilkanInfo();

$mobilA->gantiWarna("Merah");

echo "<h2>Mobil Pertama Setelah Ganti Warna</h2>";
$mobilA->tampilkanInfo();

echo "<h2>Mobil Kedua</h2>";
$mobilB->tampilkanInfo();

?>
