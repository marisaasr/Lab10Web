
<?php

class Mahasiswa
{
    private $nim;
    private $nama;
    private $programStudi;

    public function __construct($nim, $nama, $programStudi)
    {
        $this->nim = $nim;
        $this->nama = $nama;
        $this->programStudi = $programStudi;
    }

    public function tampilkanData()
    {
        echo "NIM: " . htmlspecialchars($this->nim) . "<br>";
        echo "Nama: " . htmlspecialchars($this->nama) . "<br>";
        echo "Program Studi: " . htmlspecialchars($this->programStudi) . "<br>";
        echo "<hr>";
    }

    public function ubahProgramStudi($programStudiBaru)
    {
        $this->programStudi = $programStudiBaru;
    }
}

// Membuat tiga object mahasiswa
$mahasiswa1 = new Mahasiswa("2024001", "Andi", "Teknik Informatika");
$mahasiswa2 = new Mahasiswa("2024002", "Budi", "Sistem Informasi");
$mahasiswa3 = new Mahasiswa("2024003", "Citra", "Manajemen Informatika");

// Menampilkan data awal
echo "<h2>Data Mahasiswa</h2>";

$mahasiswa1->tampilkanData();
$mahasiswa2->tampilkanData();
$mahasiswa3->tampilkanData();

// Mengubah program studi mahasiswa pertama
$mahasiswa1->ubahProgramStudi("Teknik Industri");

echo "<h2>Setelah Perubahan</h2>";

$mahasiswa1->tampilkanData();
$mahasiswa2->tampilkanData();
$mahasiswa3->tampilkanData();

?>