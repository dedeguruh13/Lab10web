<?php
if (!defined("BASE_URL")) exit("Akses langsung tidak diizinkan.");

$daftar = $db->getAllArtikel();
?>
<h2>Daftar Artikel</h2>
<p><a class="btn" href="<?= e(url("artikel/tambah")) ?>">+ Tambah Artikel</a></p>

<table class="data">
    <tr>
        <th>No</th><th>Judul</th><th>Kategori</th><th>Status</th><th>Tag</th><th>Dibuat</th><th>Aksi</th>
    </tr>
    <?php foreach ($daftar as $i => $a): ?>
    <tr>
        <td><?= $i + 1 ?></td>
        <td><?= e($a["judul"]) ?></td>
        <td><?= e($a["kategori"] ?? "-") ?></td>
        <td><span class="badge badge-<?= e($a["status"]) ?>"><?= e(ucfirst($a["status"])) ?></span></td>
        <td><?= e($a["tag"] ?: "-") ?></td>
        <td><?= e(date("d-m-Y", strtotime($a["created_at"]))) ?></td>
        <td class="aksi">
            <a class="btn btn-small" href="<?= e(url("artikel/ubah?id=" . (int)$a["id"])) ?>">Ubah</a>
            <form method="post" action="<?= e(url("artikel/hapus")) ?>" onsubmit="return confirm('Hapus artikel ini?')">
                <input type="hidden" name="id" value="<?= (int)$a["id"] ?>">
                <button type="submit" class="btn-small btn-danger">Hapus</button>
            </form>
        </td>
    </tr>
    <?php endforeach; ?>
    <?php if (!$daftar): ?>
    <tr><td colspan="7">Belum ada artikel.</td></tr>
    <?php endif; ?>
</table>
