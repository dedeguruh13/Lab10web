<?php
if (!defined("BASE_URL")) exit("Akses langsung tidak diizinkan.");

$values = [];
$errors = [];

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $nama = trim($_POST["nama"] ?? "");
    $deskripsi = trim($_POST["deskripsi"] ?? "");

    if ($nama === "") {
        $errors["nama"] = "Nama kategori wajib diisi.";
    }

    if (!$errors) {
        if ($db->insertKategori($nama, $deskripsi)) {
            flash("Kategori berhasil ditambahkan.");
            redirect("kategori/index");
        }
        $errors["nama"] = "Data gagal disimpan, coba lagi.";
    }
    $values = $_POST;
}

$form = new Form("", "Simpan Kategori");
$form->addField("nama", "Nama Kategori", "text", [], ["required" => true]);
$form->addField("deskripsi", "Deskripsi", "textarea");
$form->setValues($values);
$form->setErrors($errors);
?>
<h2>Tambah Kategori</h2>
<?php $form->displayForm(); ?>
<p><a href="<?= e(url("kategori/index")) ?>">&laquo; Kembali</a></p>
