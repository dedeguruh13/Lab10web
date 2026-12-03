<?php
// Latihan 3 — Class Database: baca, insert, delete (prepared statement) + pesan berhasil/gagal
require_once __DIR__ . '/class/Database.php';

function e($value)
{
    return htmlspecialchars((string)$value, ENT_QUOTES, "UTF-8");
}

$pesan = "";
$users = [];

try {
    $db = new Database();

    if ($_SERVER["REQUEST_METHOD"] === "POST") {
        $aksi = $_POST["aksi"] ?? "";

        if ($aksi === "insert") {
            $nama = trim($_POST["nama"] ?? "");
            $email = trim($_POST["email"] ?? "");
            if ($nama === "" || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
                $pesan = "Gagal: nama wajib diisi dan email harus valid.";
            } else {
                $pesan = $db->insertUser($nama, $email)
                    ? "Berhasil: user ditambahkan."
                    : "Gagal: user tidak tersimpan (email mungkin sudah terdaftar).";
            }
        } elseif ($aksi === "delete") {
            $id = (int)($_POST["id"] ?? 0);
            $pesan = $db->deleteUser($id)
                ? "Berhasil: user dihapus."
                : "Gagal: user tidak ditemukan.";
        }
    }

    $users = $db->getAllUsers();
} catch (RuntimeException $e) {
    $pesan = $e->getMessage();
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Latihan 3 - Class Database</title>
<link rel="stylesheet" href="assets/style.css">
</head>
<body class="simple">
<h2>Latihan 3 — Class Database</h2>

<?php if ($pesan): ?>
    <div class="alert <?= str_starts_with($pesan, "Berhasil") ? "alert-ok" : "alert-error" ?>">
        <?= e($pesan) ?>
    </div>
<?php endif; ?>

<h3>Tambah User</h3>
<form method="post">
    <input type="hidden" name="aksi" value="insert">
    <input type="text" name="nama" placeholder="Nama" required>
    <input type="email" name="email" placeholder="Email" required>
    <button type="submit">Tambah</button>
</form>

<h3>Daftar User</h3>
<table class="data">
    <tr><th>ID</th><th>Nama</th><th>Email</th><th>Aksi</th></tr>
    <?php foreach ($users as $u): ?>
    <tr>
        <td><?= (int)$u["id"] ?></td>
        <td><?= e($u["nama"]) ?></td>
        <td><?= e($u["email"]) ?></td>
        <td>
            <form method="post" onsubmit="return confirm('Hapus user ini?')">
                <input type="hidden" name="aksi" value="delete">
                <input type="hidden" name="id" value="<?= (int)$u["id"] ?>">
                <button type="submit" class="btn-danger">Hapus</button>
            </form>
        </td>
    </tr>
    <?php endforeach; ?>
    <?php if (!$users): ?>
    <tr><td colspan="4">Belum ada data.</td></tr>
    <?php endif; ?>
</table>

<p><i>Uji SQL injection: coba isi nama dengan <code>O'Reilly'); DROP TABLE users; --</code>.
Data tersimpan apa adanya sebagai teks dan tabel tetap aman karena memakai prepared statement.</i></p>
</body>
</html>
