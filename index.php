<?php
// Front controller / router aplikasi modular
require_once __DIR__ . "/class/Database.php";
require_once __DIR__ . "/class/Form.php";

session_start();
ob_start(); // agar modul tetap bisa redirect (header Location) setelah template dimuat

// Base URL otomatis dari lokasi index.php, contoh: /lab10_php_oop
define("BASE_URL", rtrim(str_replace("\\", "/", dirname($_SERVER["SCRIPT_NAME"])), "/"));

function url($path = "")
{
    return BASE_URL . "/" . ltrim($path, "/");
}

function e($value)
{
    return htmlspecialchars((string)$value, ENT_QUOTES, "UTF-8");
}

function redirect($path)
{
    header("Location: " . url($path));
    exit;
}

// Pesan sekali tampil (flash message) via session
function flash($pesan = null, $tipe = "ok")
{
    if ($pesan !== null) {
        $_SESSION["flash"] = ["pesan" => $pesan, "tipe" => $tipe];
        return null;
    }
    $f = $_SESSION["flash"] ?? null;
    unset($_SESSION["flash"]);
    return $f;
}

// Membaca path URL, contoh: /artikel/tambah
$path = $_SERVER["PATH_INFO"] ?? "/artikel/index";
$segments = array_values(array_filter(explode("/", trim($path, "/"))));
$module = $segments[0] ?? "artikel";
$page = $segments[1] ?? "index";

// Whitelist route: hanya route yang terdaftar yang boleh dijalankan
$routes = [
    "artikel/index"   => __DIR__ . "/module/artikel/index.php",
    "artikel/tambah"  => __DIR__ . "/module/artikel/tambah.php",
    "artikel/ubah"    => __DIR__ . "/module/artikel/ubah.php",
    "artikel/hapus"   => __DIR__ . "/module/artikel/hapus.php",
    "kategori/index"  => __DIR__ . "/module/kategori/index.php",
    "kategori/tambah" => __DIR__ . "/module/kategori/tambah.php",
    "kategori/ubah"   => __DIR__ . "/module/kategori/ubah.php",
    "kategori/hapus"  => __DIR__ . "/module/kategori/hapus.php"
];
$routeKey = $module . "/" . $page;

include __DIR__ . "/template/header.php";

if (isset($routes[$routeKey])) {
    try {
        $db = new Database();
        require $routes[$routeKey];
    } catch (RuntimeException $ex) {
        echo '<div class="alert alert-error">' . e($ex->getMessage())
            . ' Periksa config.php dan pastikan MySQL berjalan.</div>';
    }
} else {
    http_response_code(404);
    echo "<h2>404 - Modul atau halaman tidak ditemukan</h2>";
    echo '<p>Route <code>' . e($routeKey) . '</code> tidak terdaftar.</p>';
    echo '<p><a href="' . e(url("artikel/index")) . '">Kembali ke beranda</a></p>';
}

include __DIR__ . "/template/footer.php";
ob_end_flush();
?>
