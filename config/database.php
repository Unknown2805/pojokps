<?php
/**
 * POJOK PS - Database Configuration & Auto-Seeder (SQLite PDO)
 */

$dbFile = dirname(__DIR__) . '/pojok_ps.sqlite';
$firstInit = !file_exists($dbFile);

try {
    $pdo = new PDO('sqlite:' . $dbFile);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    die("Database Connection Failed: " . $e->getMessage());
}

if ($firstInit) {
    // Schema Tables
    $pdo->exec("
        CREATE TABLE IF NOT EXISTS pengguna (
            id INTEGER PRIMARY KEY AUTOINCREMENT,
            username TEXT UNIQUE NOT NULL,
            password_hash TEXT NOT NULL,
            nama TEXT NOT NULL,
            no_hp TEXT NOT NULL,
            peran TEXT CHECK (peran IN ('Admin', 'Kasir', 'Member')),
            status_keanggotaan TEXT DEFAULT 'non-Member',
            created_at DATETIME DEFAULT CURRENT_TIMESTAMP
        );

        CREATE TABLE IF NOT EXISTS unit_konsol (
            id INTEGER PRIMARY KEY AUTOINCREMENT,
            kode_unit TEXT UNIQUE NOT NULL,
            jenis_konsol TEXT CHECK (jenis_konsol IN ('PS3', 'PS4', 'PS5')),
            tarif_per_jam REAL NOT NULL,
            status TEXT DEFAULT 'Tersedia' CHECK (status IN ('Tersedia', 'Dipesan', 'Digunakan', 'Maintenance')),
            daftar_game TEXT
        );

        CREATE TABLE IF NOT EXISTS booking (
            id INTEGER PRIMARY KEY AUTOINCREMENT,
            kode_booking TEXT UNIQUE NOT NULL,
            member_nama TEXT NOT NULL,
            member_hp TEXT NOT NULL,
            status_keanggotaan TEXT DEFAULT 'non-Member',
            unit_id INTEGER REFERENCES unit_konsol(id),
            tanggal DATE NOT NULL,
            jam_mulai TIME NOT NULL,
            durasi INTEGER NOT NULL,
            metode_pembayaran TEXT CHECK (metode_pembayaran IN ('Tunai', 'Transfer', 'QRIS')),
            status_booking TEXT DEFAULT 'Menunggu' CHECK (status_booking IN ('Menunggu', 'Dikonfirmasi', 'Dibatalkan', 'Tidak Hadir', 'Selesai')),
            created_at DATETIME DEFAULT CURRENT_TIMESTAMP
        );

        CREATE TABLE IF NOT EXISTS transaksi (
            id INTEGER PRIMARY KEY AUTOINCREMENT,
            booking_id INTEGER REFERENCES booking(id),
            unit_id INTEGER REFERENCES unit_konsol(id),
            mode_sewa TEXT CHECK (mode_sewa IN ('Prabayar', 'Pascabayar')),
            waktu_mulai DATETIME NOT NULL,
            waktu_selesai DATETIME,
            waktu_jeda_detik INTEGER DEFAULT 0,
            status_jeda INTEGER DEFAULT 0,
            waktu_mulai_jeda DATETIME,
            total_biaya REAL DEFAULT 0.0,
            status_pembayaran TEXT DEFAULT 'Belum Lunas',
            kasir_nama TEXT,
            bulan_transaksi INTEGER DEFAULT 1
        );

        CREATE TABLE IF NOT EXISTS dataset_booking (
            id INTEGER PRIMARY KEY AUTOINCREMENT,
            jenis_konsol TEXT,
            hari_booking TEXT,
            jam_bin TEXT,
            durasi_bin TEXT,
            metode_pembayaran TEXT,
            status_keanggotaan TEXT,
            status_booking TEXT
        );
    ");

    // Seed Data Pengguna Default (Password: admin123, kasir123, member123)
    $stmtUser = $pdo->prepare("INSERT INTO pengguna (username, password_hash, nama, no_hp, peran, status_keanggotaan) VALUES (?, ?, ?, ?, ?, ?)");
    $stmtUser->execute(['admin', password_hash('admin123', PASSWORD_BCRYPT), 'Nur Ali (Owner)', '081234567890', 'Admin', 'Member']);
    $stmtUser->execute(['kasir', password_hash('kasir123', PASSWORD_BCRYPT), 'Debry Ramadhani', '081298765432', 'Kasir', 'non-Member']);
    $stmtUser->execute(['member', password_hash('member123', PASSWORD_BCRYPT), 'Daniel Christian', '081311223344', 'Member', 'Member']);

    // Seed Unit Konsol POJOK PS
    $stmtUnit = $pdo->prepare("INSERT INTO unit_konsol (kode_unit, jenis_konsol, tarif_per_jam, status, daftar_game) VALUES (?, ?, ?, ?, ?)");
    $stmtUnit->execute(['TV-01 (VIP)', 'PS5', 20000, 'Tersedia', 'FC 24, GTA V, Spiderman 2, God of War']);
    $stmtUnit->execute(['TV-02 (Reguler)', 'PS5', 18000, 'Tersedia', 'FC 24, eFootball 2024, Mortal Kombat 11']);
    $stmtUnit->execute(['TV-03 (Reguler)', 'PS4', 12000, 'Tersedia', 'PES 2021, FIFA 23, TEKKEN 7']);
    $stmtUnit->execute(['TV-04 (Reguler)', 'PS4', 12000, 'Tersedia', 'PES 2021, Need for Speed, Naruto Storm 4']);
    $stmtUnit->execute(['TV-05 (Hemat)', 'PS3', 8000, 'Tersedia', 'GTA San Andreas, PES 2013, Downhill']);
    $stmtUnit->execute(['TV-06 (Hemat)', 'PS3', 8000, 'Maintenance', 'Dalam Perbaikan Stik']);

    // Seed Data Booking
    $bookingSeed = [
        ['BK-A1B2C3', 'Daniel Christian', '081311223344', 'Member', 1, date('Y-m-d'), '14:00', 2, 'QRIS', 'Dikonfirmasi'],
        ['BK-D4E5F6', 'Debry Ramadhani', '081298765432', 'non-Member', 2, date('Y-m-d'), '16:00', 3, 'Tunai', 'Menunggu'],
        ['BK-G7H8I9', 'Nur Ali', '081234567890', 'Member', 3, date('Y-m-d'), '19:00', 2, 'Transfer', 'Menunggu'],
        ['BK-J0K1L2', 'Budi Santoso', '085712345678', 'non-Member', 4, date('Y-m-d', strtotime('-1 day')), '13:00', 1, 'Tunai', 'Selesai'],
        ['BK-M3N4O5', 'Rizky Pratama', '081987654321', 'non-Member', 5, date('Y-m-d', strtotime('+1 day')), '15:30', 4, 'QRIS', 'Menunggu'],
    ];

    $stmtBookingSeed = $pdo->prepare("INSERT INTO booking (kode_booking, member_nama, member_hp, status_keanggotaan, unit_id, tanggal, jam_mulai, durasi, metode_pembayaran, status_booking) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
    foreach ($bookingSeed as $row) {
        $stmtBookingSeed->execute($row);
    }

    // Seed Data Transaksi Bulanan (12 Bulan untuk Grafik Omset & Pengunjung)
    $monthlySeed = [
        1 => ['omset' => 4500000, 'pengunjung' => 140],
        2 => ['omset' => 5200000, 'pengunjung' => 165],
        3 => ['omset' => 4800000, 'pengunjung' => 150],
        4 => ['omset' => 6100000, 'pengunjung' => 190],
        5 => ['omset' => 5900000, 'pengunjung' => 180],
        6 => ['omset' => 7400000, 'pengunjung' => 230],
        7 => ['omset' => 8200000, 'pengunjung' => 260],
        8 => ['omset' => 7100000, 'pengunjung' => 220],
        9 => ['omset' => 6800000, 'pengunjung' => 210],
        10 => ['omset' => 7600000, 'pengunjung' => 240],
        11 => ['omset' => 8500000, 'pengunjung' => 275],
        12 => ['omset' => 9800000, 'pengunjung' => 310]
    ];

    $stmtTxSeed = $pdo->prepare("INSERT INTO transaksi (unit_id, mode_sewa, waktu_mulai, waktu_selesai, total_biaya, status_pembayaran, kasir_nama, bulan_transaksi) VALUES (1, 'Prabayar', ?, ?, ?, 'Lunas', 'Debry Ramadhani', ?)");
    foreach ($monthlySeed as $bln => $data) {
        $yearStr = date('Y');
        $dateStr = sprintf("%s-%02d-15 14:00:00", $yearStr, $bln);
        $dateEnd = sprintf("%s-%02d-15 16:00:00", $yearStr, $bln);
        $stmtTxSeed->execute([$dateStr, $dateEnd, $data['omset'], $bln]);
    }

    // Seed Data Mining Historis (50 Record)
    $dsSeed = [
        ['PS5','Weekend','Malam','Sedang','QRIS','Member','Selesai'],
        ['PS5','Weekend','Malam','Panjang','Transfer','Member','Selesai'],
        ['PS4','Weekday','Siang','Singkat','Tunai','non-Member','Dibatalkan'],
        ['PS3','Weekday','Pagi','Singkat','Tunai','non-Member','Tidak Hadir'],
        ['PS5','Weekend','Sore','Sedang','QRIS','Member','Selesai'],
        ['PS4','Weekend','Malam','Panjang','Tunai','Member','Selesai'],
        ['PS5','Weekday','Pagi','Singkat','Transfer','non-Member','Tidak Hadir'],
        ['PS4','Weekday','Sore','Sedang','QRIS','non-Member','Dibatalkan'],
        ['PS3','Weekend','Siang','Sedang','Tunai','Member','Selesai'],
        ['PS5','Weekday','Malam','Panjang','QRIS','Member','Selesai'],
        ['PS4','Weekday','Pagi','Singkat','Tunai','non-Member','Tidak Hadir'],
        ['PS5','Weekend','Malam','Panjang','Transfer','Member','Selesai'],
        ['PS4','Weekend','Sore','Sedang','Tunai','non-Member','Dibatalkan'],
        ['PS3','Weekday','Sore','Singkat','Tunai','non-Member','Selesai'],
        ['PS5','Weekend','Siang','Sedang','QRIS','Member','Selesai'],
        ['PS5','Weekday','Malam','Sedang','Transfer','Member','Selesai'],
        ['PS4','Weekday','Malam','Panjang','Tunai','non-Member','Dibatalkan'],
        ['PS3','Weekend','Pagi','Singkat','Tunai','non-Member','Tidak Hadir'],
        ['PS5','Weekend','Malam','Sedang','QRIS','Member','Selesai'],
        ['PS4','Weekend','Siang','Panjang','QRIS','Member','Selesai']
    ];
    $stmtDS = $pdo->prepare("INSERT INTO dataset_booking (jenis_konsol, hari_booking, jam_bin, durasi_bin, metode_pembayaran, status_keanggotaan, status_booking) VALUES (?, ?, ?, ?, ?, ?, ?)");
    foreach ($dsSeed as $row) {
        $stmtDS->execute($row);
    }
}
