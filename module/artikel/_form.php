<?php
// Helper bersama untuk form tambah & ubah artikel (bukan route, tidak bisa diakses langsung)
if (!defined("BASE_URL")) exit("Akses langsung tidak diizinkan.");

$daftarTag = ["PHP" => "PHP", "OOP" => "OOP", "Database" => "Database", "Bisnis" => "Bisnis", "Tips" => "Tips"];

function buatFormArtikel($db, $values, $errors, $submit)
{
    global $daftarTag;

    $opsiKategori = [];
    foreach ($db->getAllKategori() as $k) {
        $opsiKategori[$k["id"]] = $k["nama"];
    }

    $form = new Form("", $submit);
    $form->addField("judul", "Judul", "text", [], ["required" => true]);
    $form->addField("kategori_id", "Kategori", "select", $opsiKategori);
    $form->addField("status", "Status", "radio", [
        "draft" => "Draft", "publish" => "Publish"
    ], ["required" => true, "default" => "draft"]);
    $form->addField("tag", "Tag", "checkbox", $daftarTag);
    $form->addField("isi", "Isi Artikel", "textarea", [], ["required" => true]);

    $form->setValues($values);
    $form->setErrors($errors);
    return $form;
}

// Validasi server-side, mengembalikan [data bersih, daftar error]
function validasiArtikel($post, $db)
{
    global $daftarTag;
    $errors = [];

    $judul = trim($post["judul"] ?? "");
    $isi = trim($post["isi"] ?? "");
    $status = $post["status"] ?? "";
    $kategoriId = ($post["kategori_id"] ?? "") === "" ? null : (int)$post["kategori_id"];
    $tag = array_values(array_intersect((array)($post["tag"] ?? []), array_keys($daftarTag)));

    if ($judul === "") {
        $errors["judul"] = "Judul wajib diisi.";
    } elseif (mb_strlen($judul) < 5) {
        $errors["judul"] = "Judul minimal 5 karakter.";
    }
    if ($isi === "") {
        $errors["isi"] = "Isi artikel wajib diisi.";
    }
    if (!in_array($status, ["draft", "publish"], true)) {
        $errors["status"] = "Pilih status artikel.";
    }
    if ($kategoriId !== null && !$db->getKategori($kategoriId)) {
        $errors["kategori_id"] = "Kategori tidak valid.";
    }

    $data = [
        "judul" => $judul,
        "kategori_id" => $kategoriId,
        "status" => $status,
        "tag" => $tag,
        "isi" => $isi
    ];
    return [$data, $errors];
}
