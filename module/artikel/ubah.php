<?php
if (!defined("BASE_URL")) exit("Akses langsung tidak diizinkan.");
require_once __DIR__ . "/_form.php";

$id = (int)($_GET["id"] ?? 0);
$artikel = $db->getArtikel($id);

if (!$artikel) {
    echo "<h2>Ubah Artikel</h2>";
    echo '<div class="alert alert-error">Artikel tidak ditemukan. Pilih artikel dari daftar.</div>';
    echo '<p><a href="' . e(url("artikel/index")) . '">&laquo; Kembali ke daftar</a></p>';
    return;
}

$errors = [];
// Nilai awal dari database (tag disimpan "PHP,OOP" -> diubah jadi array untuk checkbox)
$values = $artikel;
$values["tag"] = $artikel["tag"] !== "" ? explode(",", $artikel["tag"]) : [];

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    [$data, $errors] = validasiArtikel($_POST, $db);

    if (!$errors) {
        $ok = $db->updateArtikel(
            $id, $data["judul"], $data["kategori_id"], $data["status"],
            implode(",", $data["tag"]), $data["isi"]
        );
        if ($ok) {
            flash("Artikel berhasil diperbarui.");
            redirect("artikel/index");
        }
        $errors["judul"] = "Data gagal diperbarui, coba lagi.";
    }
    $values = $_POST;
}

$form = buatFormArtikel($db, $values, $errors, "Perbarui Artikel");
?>
<h2>Ubah Artikel</h2>
<?php if ($errors): ?>
    <div class="alert alert-error">Periksa kembali isian yang ditandai.</div>
<?php endif; ?>
<?php $form->displayForm(); ?>
<p><a href="<?= e(url("artikel/index")) ?>">&laquo; Kembali</a></p>
