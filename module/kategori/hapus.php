<?php
if (!defined("BASE_URL")) exit("Akses langsung tidak diizinkan.");

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    redirect("kategori/index");
}

$id = (int)($_POST["id"] ?? 0);
if ($db->deleteKategori($id)) {
    flash("Kategori berhasil dihapus.");
} else {
    flash("Kategori gagal dihapus atau tidak ditemukan.", "error");
}
redirect("kategori/index");
