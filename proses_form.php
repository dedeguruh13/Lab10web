<?php
// Latihan 2 no. 4 — Halaman penerima POST, data ditampilkan kembali dengan escaping HTML
function e($value)
{
    return htmlspecialchars((string)$value, ENT_QUOTES, "UTF-8");
}

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: form_input.php");
    exit;
}

$data = [
    "Nama Lengkap"   => trim($_POST["nama"] ?? ""),
    "Email"          => trim($_POST["email"] ?? ""),
    "Password"       => str_repeat("*", strlen($_POST["pass"] ?? "")), // tidak ditampilkan asli
    "Tanggal Lahir"  => $_POST["tgl_lahir"] ?? "",
    "Jenis Kelamin"  => ($_POST["jenis_kelamin"] ?? "") === "L" ? "Laki-laki"
                        : (($_POST["jenis_kelamin"] ?? "") === "P" ? "Perempuan" : ""),
    "Agama"          => $_POST["agama"] ?? "",
    // Checkbox mengirim array (hobi[]), bisa lebih dari satu nilai
    "Hobi"           => implode(", ", (array)($_POST["hobi"] ?? [])),
    "Alamat Lengkap" => $_POST["alamat"] ?? ""
];

// Validasi server-side sederhana
$errors = [];
if ($data["Nama Lengkap"] === "") $errors[] = "Nama wajib diisi.";
if (!filter_var($data["Email"], FILTER_VALIDATE_EMAIL)) $errors[] = "Email tidak valid.";
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Hasil Form</title>
<link rel="stylesheet" href="assets/style.css">
</head>
<body class="simple">
<h2>Data yang Diterima</h2>

<?php if ($errors): ?>
    <div class="alert alert-error"><?= e(implode(" ", $errors)) ?></div>
<?php endif; ?>

<table class="data">
<?php foreach ($data as $label => $value): ?>
    <tr><th><?= e($label) ?></th><td><?= nl2br(e($value)) ?: "-" ?></td></tr>
<?php endforeach; ?>
</table>

<p><a href="form_input.php">&laquo; Kembali ke form</a></p>
</body>
</html>
