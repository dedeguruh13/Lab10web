<?php
if (!defined("BASE_URL")) exit("Akses langsung tidak diizinkan.");

$daftar = $db->getAllKategori();
?>
<h2>Daftar Kategori</h2>
<p><a class="btn" href="<?= e(url("kategori/tambah")) ?>">+ Tambah Kategori</a></p>

<table class="data">
    <tr><th>No</th><th>Nama</th><th>Deskripsi</th><th>Aksi</th></tr>
    <?php foreach ($daftar as $i => $k): ?>
    <tr>
        <td><?= $i + 1 ?></td>
        <td><?= e($k["nama"]) ?></td>
        <td><?= e($k["deskripsi"] ?: "-") ?></td>
        <td class="aksi">
            <a class="btn btn-small" href="<?= e(url("kategori/ubah?id=" . (int)$k["id"])) ?>">Ubah</a>
            <form method="post" action="<?= e(url("kategori/hapus")) ?>" onsubmit="return confirm('Hapus kategori ini? Artikel terkait akan menjadi tanpa kategori.')">
                <input type="hidden" name="id" value="<?= (int)$k["id"] ?>">
                <button type="submit" class="btn-small btn-danger">Hapus</button>
            </form>
        </td>
    </tr>
    <?php endforeach; ?>
    <?php if (!$daftar): ?>
    <tr><td colspan="4">Belum ada kategori.</td></tr>
    <?php endif; ?>
</table>
