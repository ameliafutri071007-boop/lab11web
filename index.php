<?php
session_start();

require_once __DIR__ . "/class/database.php";
require_once __DIR__ . "/class/form.php";
require_once __DIR__ . "/class/Auth.php";

$path = $_SERVER["PATH_INFO"] ?? "/artikel/index";
$segments = array_values(array_filter(
    explode("/", trim($path, "/"))
));

$module = $segments[0] ?? "artikel";
$page = $segments[1] ?? "index";

$routeKey = $module . "/" . $page;

$routes = [
    "artikel/index" => __DIR__ . "/module/artikel/index.php",
    "artikel/tambah" => __DIR__ . "/module/artikel/tambah.php",
    "artikel/ubah" => __DIR__ . "/module/artikel/ubah.php",

    "barang/index" => __DIR__ . "/module/barang/list.php",
    "barang/tambah" => __DIR__ . "/module/barang/add.php",
    "barang/ubah" => __DIR__ . "/module/barang/edit.php",
    "barang/hapus" => __DIR__ . "/module/barang/delete.php",

    "auth/register" => __DIR__ . "/module/auth/register.php",
    "auth/login" => __DIR__ . "/module/auth/login.php",
    "auth/logout" => __DIR__ . "/module/auth/logout.php",

    "dashboard/index" => __DIR__ . "/module/dashboard/index.php"
];

$protectedRoutes = [
    "dashboard/index",
    "artikel/tambah",
    "artikel/ubah",
    "barang/tambah",
    "barang/ubah",
    "barang/hapus"
];

if (in_array($routeKey, $protectedRoutes, true)) {
    Auth::requireLogin();
}

include __DIR__ . "/template/header.php";

if (isset($routes[$routeKey])) {
    require $routes[$routeKey];
} else {
    http_response_code(404);
    echo "<h2>404 - Modul atau halaman tidak ditemukan</h2>";
}

include __DIR__ . "/template/footer.php";
?>
