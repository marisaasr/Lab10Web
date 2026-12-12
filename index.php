
<?php
session_start();

require_once __DIR__ . "/class/Database.php";
require_once __DIR__ . "/class/Form.php";
require_once __DIR__ . "/class/Auth.php";
require_once __DIR__ . "/class/helpers.php";

// Mengambil alamat halaman
$path = $_SERVER["PATH_INFO"] ?? "/artikel/index";

$segments = array_values(
    array_filter(explode("/", trim($path, "/")))
);

$module = $segments[0] ?? "artikel";
$page = $segments[1] ?? "index";

$routeKey = $module . "/" . $page;

// Daftar halaman yang tersedia
$routes = [
    "artikel/index" => __DIR__ . "/module/artikel/index.php",
    "artikel/tambah" => __DIR__ . "/module/artikel/tambah.php",
    "artikel/detail" => __DIR__ . "/module/artikel/detail.php",
    "artikel/ubah" => __DIR__ . "/module/artikel/ubah.php",
    "artikel/hapus" => __DIR__ . "/module/artikel/hapus.php",

    "auth/register" => __DIR__ . "/module/auth/register.php",
    "auth/login" => __DIR__ . "/module/auth/login.php",
    "auth/logout" => __DIR__ . "/module/auth/logout.php",

    "dashboard/index" => __DIR__ . "/module/dashboard/index.php",
    "profil/index" => __DIR__ . "/module/profil/index.php",

    "admin/users" => __DIR__ . "/module/admin/users.php"
];

// Periksa apakah halaman tersedia
if (!isset($routes[$routeKey])) {
    http_response_code(404);

    $pageTitle = "404 - Halaman tidak ditemukan";

    include __DIR__ . "/template/header.php";

    echo '
        <section class="content-card" style="padding:24px">
            <h2>404 - Modul atau halaman tidak ditemukan</h2>
            <p>Periksa kembali alamat halaman.</p>
        </section>
    ';

    include __DIR__ . "/template/footer.php";
    exit;
}

// Halaman yang hanya membutuhkan login
$loginRequired = [
    "dashboard/index",
    "profil/index"
];

// Halaman khusus Admin
$adminRequired = [
    "artikel/tambah",
    "artikel/ubah",
    "artikel/hapus",
    "admin/users"
];

// Pemeriksaan login
if (in_array($routeKey, $loginRequired, true)) {
    Auth::requireLogin();
}

// Pemeriksaan khusus Admin
if (in_array($routeKey, $adminRequired, true)) {
    Auth::requireLogin();
    Auth::requireRole("admin");
}

// Menampilkan halaman
$pageTitle = ucfirst($page);

include __DIR__ . "/template/header.php";

require $routes[$routeKey];

include __DIR__ . "/template/footer.php";
