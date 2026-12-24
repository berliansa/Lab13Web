<?php
session_start();

require_once __DIR__ . "/class/Database.php";
require_once __DIR__ . "/class/Form.php";
require_once __DIR__ . "/class/Auth.php";

if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

$db = new Database();

function e($value)
{
    return htmlspecialchars((string)$value, ENT_QUOTES, "UTF-8");
}

$path = $_SERVER["PATH_INFO"] ?? "/artikel/index";

$segments = array_values(
    array_filter(explode("/", trim($path, "/")))
);

$module = $segments[0] ?? "artikel";
$page = $segments[1] ?? "index";

$routes = [
    // Artikel
    "artikel/index" => __DIR__ . "/module/artikel/index.php",
    "artikel/tambah" => __DIR__ . "/module/artikel/tambah.php",
    "artikel/ubah" => __DIR__ . "/module/artikel/ubah.php",
    "artikel/form_dinamis" => __DIR__ . "/module/artikel/form_dinamis.php",
    "artikel/api-demo" => __DIR__ . "/module/artikel/api-demo.php",

    // Kategori
    "kategori/index" => __DIR__ . "/module/kategori/index.php",
    "kategori/tambah" => __DIR__ . "/module/kategori/tambah.php",
    "kategori/ubah" => __DIR__ . "/module/kategori/ubah.php",

    // User Praktikum 10
    "user/list" => __DIR__ . "/module/user/list.php",
    "user/add" => __DIR__ . "/module/user/add.php",
    "user/edit" => __DIR__ . "/module/user/edit.php",
    "user/delete" => __DIR__ . "/module/user/delete.php",

    // Autentikasi Praktikum 11
    "auth/register" => __DIR__ . "/module/auth/register.php",
    "auth/login" => __DIR__ . "/module/auth/login.php",
    "auth/logout" => __DIR__ . "/module/auth/logout.php",

    // Dashboard
    "dashboard/index" => __DIR__ . "/module/dashboard/index.php",
    
    "profile/index" => __DIR__ . "/module/profile/index.php",

    // Admin
    "admin/kelola" => __DIR__ . "/module/admin/kelola.php"
];

$routeKey = $module . "/" . $page;

// Route yang wajib login
$protectedRoutes = [
    "dashboard/index",
    "artikel/tambah",
    "artikel/ubah",
    "kategori/tambah",
    "kategori/ubah",
    "user/add",
    "user/edit",
    "user/delete",
    "profile/index",
    "admin/kelola"
];

// Periksa status login sebelum halaman ditampilkan
if (in_array($routeKey, $protectedRoutes, true)) {
    Auth::requireLogin();
}

if ($routeKey === "admin/kelola") {
    Auth::requireRole("admin");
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