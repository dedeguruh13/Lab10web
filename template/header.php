<?php if (!defined("BASE_URL")) exit("Akses langsung tidak diizinkan."); ?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Aplikasi Modular</title>
<link rel="stylesheet" href="<?= e(url("assets/style.css")) ?>">
</head>
<body>
<header><h1>Aplikasi Modular PHP</h1></header>
<div class="layout">
<?php include __DIR__ . "/sidebar.php"; ?>
<main>
<?php if ($f = flash()): ?>
    <div class="alert alert-<?= e($f["tipe"]) ?>"><?= e($f["pesan"]) ?></div>
<?php endif; ?>
