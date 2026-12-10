<?php

class Mahasiswa
{
    public $nim;
    public $nama;
    public $programStudi;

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
    }

    public function ubahProgramStudi($programStudiBaru)
    {
        $this->programStudi = $programStudiBaru;
    }
}

$mahasiswa1 = new Mahasiswa("2024001", "Andi", "Informatika");
$mahasiswa2 = new Mahasiswa("2024002", "Budi", "Sistem Informasi");
$mahasiswa3 = new Mahasiswa("2024003", "Citra", "Manajemen Informatika");

echo "<h3>Mahasiswa 1</h3>";
$mahasiswa1->tampilkanData();

echo "<h3>Mahasiswa 2</h3>";
$mahasiswa2->tampilkanData();

echo "<h3>Mahasiswa 3</h3>";
$mahasiswa3->tampilkanData();

$mahasiswa1->ubahProgramStudi("Teknik Informatika");

echo "<h3>Mahasiswa 1 Setelah Perubahan</h3>";
$mahasiswa1->tampilkanData();

echo "<h3>Mahasiswa 2 Setelah Perubahan</h3>";
$mahasiswa2->tampilkanData();

?>
