<?php
// Front Controller + Router
session_start();
ob_start(); // supaya redirect tetap bisa dilakukan setelah template dimuat

require_once __DIR__ . "/config.php";
require_once __DIR__ . "/class/Database.php";
require_once __DIR__ . "/class/Form.php";

$base = rtrim($config["base_url"], "/");

/* ---------- Fungsi bantu ---------- */
function e($value)
{
    return htmlspecialchars((string)$value, ENT_QUOTES, "UTF-8");
}

function redirect($url)
{
    header("Location: " . $url);
    exit;
}

function flash_set($type, $message)
{
    $_SESSION["flash"] = ["type" => $type, "message" => $message];
}

function flash_get()
{
    $f = $_SESSION["flash"] ?? null;
    unset($_SESSION["flash"]);
    return $f;
}

/* ---------- Membaca path URL ---------- */
$path = $_SERVER["PATH_INFO"] ?? "";
if ($path === "") {
    // Cadangan jika PATH_INFO tidak tersedia
    $uri = parse_url($_SERVER["REQUEST_URI"] ?? "/", PHP_URL_PATH);
    if ($base !== "" && strpos($uri, $base) === 0) {
        $uri = substr($uri, strlen($base));
    }
    $path = preg_replace('#^/index\.php#', '', $uri);
}
$segments = array_values(array_filter(explode("/", trim($path, "/"))));
$module   = $segments[0] ?? "artikel";
$page     = $segments[1] ?? "index";

/* ---------- Whitelist route ---------- */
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
    require $routes[$routeKey];
} else {
    http_response_code(404);
    echo "<h2>404 - Modul atau halaman tidak ditemukan</h2>";
    echo '<p><a href="' . e($base) . '/artikel/index">Kembali ke beranda</a></p>';
}

include __DIR__ . "/template/footer.php";
ob_end_flush();
?>
