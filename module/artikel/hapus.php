<?php
if (!defined("BASE_URL")) exit("Akses langsung tidak diizinkan.");

// Hapus hanya lewat POST agar tidak terhapus tanpa sengaja dari link GET
if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    redirect("artikel/index");
}

$id = (int)($_POST["id"] ?? 0);
if ($db->deleteArtikel($id)) {
    flash("Artikel berhasil dihapus.");
} else {
    flash("Artikel gagal dihapus atau tidak ditemukan.", "error");
}
redirect("artikel/index");
