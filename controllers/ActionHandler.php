<?php
/**
 * POJOK PS - Action Handler Controller (Auth, Switch Role, CRUD Unit, Billing, Booking, Predictor)
 */

if (empty($action)) {
    return;
}

if ($action === 'login') {
    $uname = $_POST['username'] ?? '';
    $pwd = $_POST['password'] ?? '';
    $stmt = $pdo->prepare("SELECT * FROM pengguna WHERE username = ?");
    $stmt->execute([$uname]);
    $u = $stmt->fetch();
    if ($u && password_verify($pwd, $u['password_hash'])) {
        $_SESSION['user'] = [
            'id' => $u['id'],
            'username' => $u['username'],
            'nama' => $u['nama'],
            'peran' => $u['peran']
        ];
        if ($isAjax) sendJsonResponse(true, "Login berhasil!");
        header("Location: index.php");
        exit;
    } else {
        $_SESSION['flash_error'] = "Username atau Password salah!";
        if ($isAjax) sendJsonResponse(false, $_SESSION['flash_error']);
    }
}

if ($action === 'logout') {
    session_destroy();
    if ($isAjax) sendJsonResponse(true, "Logout berhasil!");
    header("Location: index.php");
    exit;
}

if ($action === 'switch_role') {
    $newRole = $_GET['role'] ?? 'Admin';
    if ($newRole === 'Admin') {
        $_SESSION['user'] = ['id' => 1, 'username' => 'admin', 'nama' => 'Nur Ali (Owner)', 'peran' => 'Admin'];
    } elseif ($newRole === 'Kasir') {
        $_SESSION['user'] = ['id' => 2, 'username' => 'kasir', 'nama' => 'Debry Ramadhani', 'peran' => 'Kasir'];
    } else {
        $_SESSION['user'] = ['id' => 3, 'username' => 'member', 'nama' => 'Daniel Christian', 'peran' => 'Member'];
    }
    if ($isAjax) sendJsonResponse(true, "Role berhasil diubah ke $newRole", ['user' => $_SESSION['user']]);
    header("Location: index.php");
    exit;
}

// --- CRUD UNIT KONSOL ---
if ($action === 'add_unit') {
    $kode = trim($_POST['kode_unit']);
    $jenis = $_POST['jenis_konsol'];
    $tarif = (float)$_POST['tarif_per_jam'];
    $status = $_POST['status'];
    $game = trim($_POST['daftar_game']);

    try {
        $stmt = $pdo->prepare("INSERT INTO unit_konsol (kode_unit, jenis_konsol, tarif_per_jam, status, daftar_game) VALUES (?, ?, ?, ?, ?)");
        $stmt->execute([$kode, $jenis, $tarif, $status, $game]);
        $_SESSION['flash_success'] = "Unit konsol $kode berhasil ditambahkan!";
        if ($isAjax) sendJsonResponse(true, $_SESSION['flash_success']);
    } catch (Exception $e) {
        $_SESSION['flash_error'] = "Gagal menambah unit: " . $e->getMessage();
        if ($isAjax) sendJsonResponse(false, $_SESSION['flash_error']);
    }
    header("Location: index.php?page=billing");
    exit;
}

if ($action === 'edit_unit') {
    $id = (int)$_POST['unit_id'];
    $kode = trim($_POST['kode_unit']);
    $jenis = $_POST['jenis_konsol'];
    $tarif = (float)$_POST['tarif_per_jam'];
    $status = $_POST['status'];
    $game = trim($_POST['daftar_game']);

    try {
        $stmt = $pdo->prepare("UPDATE unit_konsol SET kode_unit = ?, jenis_konsol = ?, tarif_per_jam = ?, status = ?, daftar_game = ? WHERE id = ?");
        $stmt->execute([$kode, $jenis, $tarif, $status, $game, $id]);
        $_SESSION['flash_success'] = "Unit konsol $kode berhasil diperbarui!";
        if ($isAjax) sendJsonResponse(true, $_SESSION['flash_success']);
    } catch (Exception $e) {
        $_SESSION['flash_error'] = "Gagal memperbarui unit: " . $e->getMessage();
        if ($isAjax) sendJsonResponse(false, $_SESSION['flash_error']);
    }
    header("Location: index.php?page=billing");
    exit;
}

if ($action === 'delete_unit') {
    $id = (int)$_POST['unit_id'];
    try {
        $stmt = $pdo->prepare("DELETE FROM unit_konsol WHERE id = ?");
        $stmt->execute([$id]);
        $_SESSION['flash_success'] = "Unit konsol berhasil dihapus!";
        if ($isAjax) sendJsonResponse(true, $_SESSION['flash_success']);
    } catch (Exception $e) {
        $_SESSION['flash_error'] = "Gagal menghapus unit: " . $e->getMessage();
        if ($isAjax) sendJsonResponse(false, $_SESSION['flash_error']);
    }
    header("Location: index.php?page=billing");
    exit;
}

// --- CRUD & CONTROLLER BILLING TIMER ---
if ($action === 'start_billing') {
    $unitId = (int)$_POST['unit_id'];
    $mode = $_POST['mode_sewa'];
    $bookingId = !empty($_POST['booking_id']) ? (int)$_POST['booking_id'] : null;
    $currMonth = (int)date('n');
    
    $waktuMulai = date('Y-m-d H:i:s');
    $stmt = $pdo->prepare("INSERT INTO transaksi (booking_id, unit_id, mode_sewa, waktu_mulai, status_pembayaran, kasir_nama, bulan_transaksi) VALUES (?, ?, ?, ?, 'Belum Lunas', ?, ?)");
    $stmt->execute([$bookingId, $unitId, $mode, $waktuMulai, $_SESSION['user']['nama'], $currMonth]);
    
    $pdo->prepare("UPDATE unit_konsol SET status = 'Digunakan' WHERE id = ?")->execute([$unitId]);
    if ($bookingId) {
        $pdo->prepare("UPDATE booking SET status_booking = 'Dikonfirmasi' WHERE id = ?")->execute([$bookingId]);
    }
    
    $_SESSION['flash_success'] = "Sesi billing berhasil dimulai!";
    if ($isAjax) sendJsonResponse(true, $_SESSION['flash_success']);
    header("Location: index.php?page=billing");
    exit;
}

if ($action === 'edit_billing') {
    $txId = (int)$_POST['transaksi_id'];
    $mode = $_POST['mode_sewa'];
    $totalBiaya = (float)$_POST['total_biaya'];
    $statusBayar = $_POST['status_pembayaran'];

    try {
        $stmt = $pdo->prepare("UPDATE transaksi SET mode_sewa = ?, total_biaya = ?, status_pembayaran = ? WHERE id = ?");
        $stmt->execute([$mode, $totalBiaya, $statusBayar, $txId]);
        $_SESSION['flash_success'] = "Sesi billing #TX-$txId berhasil diperbarui!";
        if ($isAjax) sendJsonResponse(true, $_SESSION['flash_success']);
    } catch (Exception $e) {
        $_SESSION['flash_error'] = "Gagal mengubah billing: " . $e->getMessage();
        if ($isAjax) sendJsonResponse(false, $_SESSION['flash_error']);
    }
    header("Location: index.php?page=billing");
    exit;
}

if ($action === 'delete_billing') {
    $txId = (int)$_POST['transaksi_id'];
    try {
        $stmtUnit = $pdo->prepare("SELECT unit_id FROM transaksi WHERE id = ?");
        $stmtUnit->execute([$txId]);
        $uId = $stmtUnit->fetchColumn();

        $stmt = $pdo->prepare("DELETE FROM transaksi WHERE id = ?");
        $stmt->execute([$txId]);

        if ($uId) {
            $pdo->prepare("UPDATE unit_konsol SET status = 'Tersedia' WHERE id = ?")->execute([$uId]);
        }
        $_SESSION['flash_success'] = "Sesi billing/transaksi telah dibatalkan & dihapus!";
        if ($isAjax) sendJsonResponse(true, $_SESSION['flash_success']);
    } catch (Exception $e) {
        $_SESSION['flash_error'] = "Gagal menghapus billing: " . $e->getMessage();
        if ($isAjax) sendJsonResponse(false, $_SESSION['flash_error']);
    }
    header("Location: index.php?page=billing");
    exit;
}

if ($action === 'toggle_pause_billing') {
    $txId = (int)$_POST['transaksi_id'];
    $stmt = $pdo->prepare("SELECT * FROM transaksi WHERE id = ?");
    $stmt->execute([$txId]);
    $tx = $stmt->fetch();
    
    if ($tx) {
        if ($tx['status_jeda'] == 0) {
            $pdo->prepare("UPDATE transaksi SET status_jeda = 1, waktu_mulai_jeda = ? WHERE id = ?")->execute([date('Y-m-d H:i:s'), $txId]);
            $msg = "Sesi billing di-pause.";
        } else {
            $pauseSecs = strtotime(date('Y-m-d H:i:s')) - strtotime($tx['waktu_mulai_jeda']);
            $newTotalJeda = $tx['waktu_jeda_detik'] + $pauseSecs;
            $pdo->prepare("UPDATE transaksi SET status_jeda = 0, waktu_jeda_detik = ?, waktu_mulai_jeda = NULL WHERE id = ?")->execute([$newTotalJeda, $txId]);
            $msg = "Sesi billing dilanjutkan.";
        }
        if ($isAjax) sendJsonResponse(true, $msg);
    }
    header("Location: index.php?page=billing");
    exit;
}

if ($action === 'stop_billing') {
    $txId = (int)$_POST['transaksi_id'];
    $waktuSelesai = date('Y-m-d H:i:s');
    
    $stmt = $pdo->prepare("SELECT t.*, u.tarif_per_jam, u.id as uid FROM transaksi t JOIN unit_konsol u ON t.unit_id = u.id WHERE t.id = ?");
    $stmt->execute([$txId]);
    $tx = $stmt->fetch();
    
    if ($tx) {
        $totalDurasiDetik = strtotime($waktuSelesai) - strtotime($tx['waktu_mulai']);
        $durasiEfektifDetik = max(0, $totalDurasiDetik - $tx['waktu_jeda_detik']);
        $durasiJam = $durasiEfektifDetik / 3600.0;
        
        $totalBiaya = ceil($durasiJam * $tx['tarif_per_jam']);
        if ($totalBiaya < $tx['tarif_per_jam'] / 2) {
            $totalBiaya = $tx['tarif_per_jam'] / 2;
        }

        $pdo->prepare("UPDATE transaksi SET waktu_selesai = ?, total_biaya = ?, status_pembayaran = 'Lunas' WHERE id = ?")->execute([$waktuSelesai, $totalBiaya, $txId]);
        $pdo->prepare("UPDATE unit_konsol SET status = 'Tersedia' WHERE id = ?")->execute([$tx['uid']]);
        
        if ($tx['booking_id']) {
            $pdo->prepare("UPDATE booking SET status_booking = 'Selesai' WHERE id = ?")->execute([$tx['booking_id']]);
        }
        $_SESSION['flash_success'] = "Sesi billing diselesaikan! Total Biaya: Rp " . number_format($totalBiaya, 0, ',', '.');
        if ($isAjax) sendJsonResponse(true, $_SESSION['flash_success']);
    }
    header("Location: index.php?page=billing");
    exit;
}

if ($action === 'create_booking') {
    $unitId = (int)$_POST['unit_id'];
    $tgl = $_POST['tanggal'];
    $jam = $_POST['jam_mulai'];
    $durasi = (int)$_POST['durasi'];
    $nama = $_POST['nama'];
    $hp = $_POST['no_hp'];
    $statusMember = $_POST['status_keanggotaan'] ?? 'non-Member';
    $metode = $_POST['metode_pembayaran'] ?? 'Tunai';

    $stmtCheck = $pdo->prepare("
        SELECT COUNT(*) FROM booking 
        WHERE unit_id = ? AND tanggal = ? AND status_booking IN ('Menunggu', 'Dikonfirmasi')
    ");
    $stmtCheck->execute([$unitId, $tgl]);
    $conflictCount = $stmtCheck->fetchColumn();

    if ($conflictCount > 0) {
        $_SESSION['flash_error'] = "Jadwal bentrok! Unit konsol sudah dipesan pada slot tanggal tersebut.";
        if ($isAjax) sendJsonResponse(false, $_SESSION['flash_error']);
    } else {
        $kode = 'BK-' . strtoupper(substr(md5(uniqid()), 0, 6));
        $stmtIns = $pdo->prepare("INSERT INTO booking (kode_booking, member_nama, member_hp, status_keanggotaan, unit_id, tanggal, jam_mulai, durasi, metode_pembayaran, status_booking) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, 'Menunggu')");
        $stmtIns->execute([$kode, $nama, $hp, $statusMember, $unitId, $tgl, $jam, $durasi, $metode]);
        $_SESSION['flash_success'] = "Booking berhasil dibuat! Kode Booking: $kode";
        if ($isAjax) sendJsonResponse(true, $_SESSION['flash_success']);
    }
    header("Location: index.php?page=booking");
    exit;
}

if ($action === 'predict_booking_status') {
    $sampleInput = [
        'jenis_konsol' => $_POST['p_jenis_konsol'] ?? '',
        'hari_booking' => $_POST['p_hari_booking'] ?? '',
        'jam_bin' => $_POST['p_jam_bin'] ?? '',
        'durasi_bin' => $_POST['p_durasi_bin'] ?? '',
        'metode_pembayaran' => $_POST['p_metode_pembayaran'] ?? '',
        'status_keanggotaan' => $_POST['p_status_keanggotaan'] ?? ''
    ];
    $dtEngine = new DecisionTreeC45($pdo);
    $modelTree = $dtEngine->trainModel();
    $predictedClass = $dtEngine->predict($modelTree, $sampleInput);
    $_SESSION['predicted_class'] = $predictedClass;
    $_SESSION['flash_success'] = "Hasil Prediksi C4.5: $predictedClass";
    if ($isAjax) sendJsonResponse(true, $_SESSION['flash_success'], ['prediction' => $predictedClass]);
    header("Location: index.php?page=datamining");
    exit;
}
