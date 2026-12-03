<?php
// Latihan 1 — Class dan Object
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
    }

    public function ubahProgramStudi($programStudiBaru)
    {
        $this->programStudi = $programStudiBaru;
    }
}

// Tiga object dengan data berbeda
$mhs1 = new Mahasiswa("312310001", "Andi Pratama", "Teknik Informatika");
$mhs2 = new Mahasiswa("312310002", "Siti Aminah", "Sistem Informasi");
$mhs3 = new Mahasiswa("312310003", "Budi Santoso", "Teknik Industri");
?>
<!DOCTYPE html>
<html lang="id">
<head><meta charset="UTF-8"><title>Latihan 1 - Mahasiswa</title></head>
<body>
<h2>Latihan 1 — Class dan Object Mahasiswa</h2>

<h3>Data awal</h3>
<?php
$mhs1->tampilkanData(); echo "<hr>";
$mhs2->tampilkanData(); echo "<hr>";
$mhs3->tampilkanData();
?>

<h3>Setelah program studi mahasiswa pertama diubah</h3>
<?php
$mhs1->ubahProgramStudi("Bisnis Digital");
$mhs1->tampilkanData(); echo "<hr>";
$mhs2->tampilkanData(); echo "<hr>";
$mhs3->tampilkanData();
?>

<p><b>Kesimpulan:</b> hanya data $mhs1 yang berubah, sedangkan $mhs2 dan $mhs3 tetap.
Ini membuktikan setiap object bersifat independen walaupun dibuat dari class yang sama.</p>
</body>
</html>
