<?php
if (!defined("BASE_URL")) exit("Akses langsung tidak diizinkan.");

$id = (int)($_GET["id"] ?? 0);
$kategori = $db->getKategori($id);

if (!$kategori) {
    echo "<h2>Ubah Kategori</h2>";
    echo '<div class="alert alert-error">Kategori tidak ditemukan. Pilih kategori dari daftar.</div>';
    echo '<p><a href="' . e(url("kategori/index")) . '">&laquo; Kembali ke daftar</a></p>';
    return;
}

$values = $kategori;
$errors = [];

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $nama = trim($_POST["nama"] ?? "");
    $deskripsi = trim($_POST["deskripsi"] ?? "");

    if ($nama === "") {
        $errors["nama"] = "Nama kategori wajib diisi.";
    }

    if (!$errors) {
        if ($db->updateKategori($id, $nama, $deskripsi)) {
            flash("Kategori berhasil diperbarui.");
            redirect("kategori/index");
        }
        $errors["nama"] = "Data gagal diperbarui, coba lagi.";
    }
    $values = $_POST;
}

$form = new Form("", "Perbarui Kategori");
$form->addField("nama", "Nama Kategori", "text", [], ["required" => true]);
$form->addField("deskripsi", "Deskripsi", "textarea");
$form->setValues($values);
$form->setErrors($errors);
?>
<h2>Ubah Kategori</h2>
<?php $form->displayForm(); ?>
<p><a href="<?= e(url("kategori/index")) ?>">&laquo; Kembali</a></p>
