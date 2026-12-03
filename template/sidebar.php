<?php if (!defined("BASE_URL")) exit("Akses langsung tidak diizinkan."); ?>
<nav>
    <p class="nav-title">Artikel</p>
    <a href="<?= e(url("artikel/index")) ?>" class="<?= $routeKey === "artikel/index" ? "active" : "" ?>">Daftar Artikel</a>
    <a href="<?= e(url("artikel/tambah")) ?>" class="<?= $routeKey === "artikel/tambah" ? "active" : "" ?>">Tambah Artikel</a>

    <p class="nav-title">Kategori</p>
    <a href="<?= e(url("kategori/index")) ?>" class="<?= $routeKey === "kategori/index" ? "active" : "" ?>">Daftar Kategori</a>
    <a href="<?= e(url("kategori/tambah")) ?>" class="<?= $routeKey === "kategori/tambah" ? "active" : "" ?>">Tambah Kategori</a>
</nav>
