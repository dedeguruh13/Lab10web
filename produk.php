<?php
// Latihan Pengayaan A — class Produk
class Produk
{
    private $kode;
    private $nama;
    private $harga;
    private $stok;

    public function __construct($kode, $nama, $harga, $stok = 0)
    {
        $this->kode = $kode;
        $this->nama = $nama;
        $this->harga = $harga;
        $this->stok = $stok;
    }

    public function ubahHarga($hargaBaru)
    {
        if ($hargaBaru < 0) {
            echo "<i>Harga tidak boleh negatif.</i><br>";
            return;
        }
        $this->harga = $hargaBaru;
    }

    public function tambahStok($jumlah)
    {
        if ($jumlah <= 0) {
            echo "<i>Jumlah stok yang ditambahkan harus lebih dari 0.</i><br>";
            return;
        }
        $this->stok += $jumlah;
    }

    public function tampilkanInfo()
    {
        echo "Kode: " . htmlspecialchars($this->kode) . "<br>";
        echo "Nama: " . htmlspecialchars($this->nama) . "<br>";
        echo "Harga: Rp " . number_format($this->harga, 0, ',', '.') . "<br>";
        echo "Stok: " . (int)$this->stok . "<br>";
    }
}

$produk = new Produk("KP001", "Kopi Susu Gula Aren", 18000, 20);

echo "<h3>Data awal produk</h3>";
$produk->tampilkanInfo();

$produk->ubahHarga(20000);
$produk->tambahStok(15);
echo "<h3>Setelah ubah harga dan tambah stok</h3>";
$produk->tampilkanInfo();

echo "<h3>Uji validasi</h3>";
$produk->ubahHarga(-5000);
$produk->tambahStok(0);
$produk->tampilkanInfo();
// $produk->harga = 0; // Error: property private tidak bisa diakses dari luar class
?>
