<?php
/**
 * POJOK PS - Aplikasi Rental PlayStation & Modul Data Mining Decision Tree (C4.5)
 * Entry Point Utama (Architecture Modular & SPA Routing)
 */

session_start();

require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/helpers/functions.php';
require_once __DIR__ . '/classes/DecisionTreeC45.php';

// User Default Session
if (!isset($_SESSION['user'])) {
    $_SESSION['user'] = [
        'id' => 1,
        'username' => 'admin',
        'nama' => 'Nur Ali (Owner)',
        'peran' => 'Admin'
    ];
}

$action = $_GET['action'] ?? $_POST['action'] ?? '';
$isAjax = (!empty($_SERVER['HTTP_X_REQUESTED_WITH']) && strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) == 'xmlhttprequest') || isset($_POST['ajax']) || isset($_GET['ajax']);

// Execute Controllers / Actions
require_once __DIR__ . '/controllers/ActionHandler.php';

// C4.5 Decision Tree Model Instance
$dtEngine = new DecisionTreeC45($pdo);
$modelTree = $dtEngine->trainModel();

// Data Queries
$currentPage = $_GET['page'] ?? 'dashboard';
$user = $_SESSION['user'];

$units = $pdo->query("SELECT * FROM unit_konsol ORDER BY id ASC")->fetchAll();
$bookings = $pdo->query("SELECT b.*, u.kode_unit FROM booking b JOIN unit_konsol u ON b.unit_id = u.id ORDER BY b.id DESC")->fetchAll();
$activeBilling = $pdo->query("SELECT t.*, u.kode_unit, u.jenis_konsol, u.tarif_per_jam FROM transaksi t JOIN unit_konsol u ON t.unit_id = u.id WHERE t.waktu_selesai IS NULL")->fetchAll();

// Monthly Chart Data (Omset & Pengunjung 12 Bulan)
$monthlyRevenue = array_fill(1, 12, 0);
$monthlyVisitors = array_fill(1, 12, 0);

$stmtMonthly = $pdo->query("SELECT bulan_transaksi, SUM(total_biaya) as omset, COUNT(*) as visitor FROM transaksi WHERE status_pembayaran = 'Lunas' GROUP BY bulan_transaksi");
while ($row = $stmtMonthly->fetch()) {
    $b = (int)$row['bulan_transaksi'];
    if ($b >= 1 && $b <= 12) {
        $monthlyRevenue[$b] = (float)$row['omset'];
        $monthlyVisitors[$b] = (int)$row['visitor'] * 15;
    }
}

$totalRevenue = array_sum($monthlyRevenue);
$activeConsoleCount = count($activeBilling);
$occupancyRate = count($units) > 0 ? round(($activeConsoleCount / count($units)) * 100, 1) : 0;

// AJAX PARTIAL PAGE RENDER HANDLER
if (isset($_GET['ajax_page'])) {
    require __DIR__ . '/views/partials/header.php';
    require __DIR__ . '/views/partials/toast.php';

    $pageFile = __DIR__ . "/views/pages/{$currentPage}.php";
    if (file_exists($pageFile)) {
        require $pageFile;
    } else {
        require __DIR__ . "/views/pages/dashboard.php";
    }
    exit;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>POJOK PS</title>
    <!-- Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        brandPrimary: '#4f46e5',
                        brandCyan: '#06b6d4',
                        brandPink: '#ec4899',
                        brandPurple: '#8b5cf6'
                    }
                }
            }
        }
    </script>
    <script src="https://unpkg.com/lucide@latest"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body class="min-h-screen">

    <div class="flex h-screen overflow-hidden">
        <?php require_once __DIR__ . '/views/partials/sidebar.php'; ?>

        <!-- MAIN DASHBOARD CONTENT CONTAINER -->
        <main class="flex-1 overflow-y-auto p-8 space-y-8" id="mainContent">
            <!-- Dynamic Content Injected via AJAX app.js -->
        </main>
    </div>

    <?php require_once __DIR__ . '/views/partials/toast.php'; ?>
    <?php require_once __DIR__ . '/views/partials/modals.php'; ?>

    <!-- JS SCRIPTS -->
    <script src="assets/js/chart-init.js"></script>
    <script src="assets/js/timer.js"></script>
    <script src="assets/js/app.js"></script>
</body>
</html>
