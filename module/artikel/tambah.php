<?php
if (!defined("BASE_URL")) exit("Akses langsung tidak diizinkan.");
require_once __DIR__ . "/_form.php";

$values = [];
$errors = [];

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    [$data, $errors] = validasiArtikel($_POST, $db);

    if (!$errors) {
        $ok = $db->insertArtikel(
            $data["judul"], $data["kategori_id"], $data["status"],
            implode(",", $data["tag"]), $data["isi"]
        );
        if ($ok) {
            flash("Artikel berhasil ditambahkan.");
            redirect("artikel/index");
        }
        $errors["judul"] = "Data gagal disimpan, coba lagi.";
    }
    $values = $_POST; // data input tetap tampil saat validasi gagal
}

$form = buatFormArtikel($db, $values, $errors, "Simpan Artikel");
?>
<h2>Tambah Artikel</h2>
<?php if ($errors): ?>
    <div class="alert alert-error">Periksa kembali isian yang ditandai.</div>
<?php endif; ?>
<?php $form->displayForm(); ?>
<p><a href="<?= e(url("artikel/index")) ?>">&laquo; Kembali</a></p>
