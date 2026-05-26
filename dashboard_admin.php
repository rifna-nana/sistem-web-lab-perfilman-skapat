<?php
session_start();
include "koneksi.php";

// Cek session role
if (!isset($_SESSION['role']) || $_SESSION['role'] != "admin") {
    header("Location: login.php");
    exit;
}

// Inisialisasi variabel dengan nilai default 0
$total = 0;
$pending = 0;
$setuju = 0;
$tolak = 0;
$total_guru = 0;
$total_jadwal = 0;

// Query dengan error handling untuk TOTAL PENGAJUAN
$query_total = mysqli_query($koneksi, "SELECT COUNT(*) as total FROM pengajuan");
if ($query_total && mysqli_num_rows($query_total) > 0) {
    $total_data = mysqli_fetch_assoc($query_total);
    $total = isset($total_data['total']) ? (int)$total_data['total'] : 0;
}

// Query untuk PENDING
$query_pending = mysqli_query($koneksi, "SELECT COUNT(*) as total FROM pengajuan WHERE status='pending'");
if ($query_pending && mysqli_num_rows($query_pending) > 0) {
    $pending_data = mysqli_fetch_assoc($query_pending);
    $pending = isset($pending_data['total']) ? (int)$pending_data['total'] : 0;
}

// Query untuk DISETUJUI
$query_setuju = mysqli_query($koneksi, "SELECT COUNT(*) as total FROM pengajuan WHERE status='disetujui'");
if ($query_setuju && mysqli_num_rows($query_setuju) > 0) {
    $setuju_data = mysqli_fetch_assoc($query_setuju);
    $setuju = isset($setuju_data['total']) ? (int)$setuju_data['total'] : 0;
}

// Query untuk DITOLAK
$query_tolak = mysqli_query($koneksi, "SELECT COUNT(*) as total FROM pengajuan WHERE status='ditolak'");
if ($query_tolak && mysqli_num_rows($query_tolak) > 0) {
    $tolak_data = mysqli_fetch_assoc($query_tolak);
    $tolak = isset($tolak_data['total']) ? (int)$tolak_data['total'] : 0;
}

// Query untuk TOTAL GURU
$query_guru = mysqli_query($koneksi, "SELECT COUNT(*) as total FROM guru");
if ($query_guru && mysqli_num_rows($query_guru) > 0) {
    $guru_data = mysqli_fetch_assoc($query_guru);
    $total_guru = isset($guru_data['total']) ? (int)$guru_data['total'] : 0;
}

// Query untuk TOTAL JADWAL
$query_jadwal = mysqli_query($koneksi, "SELECT COUNT(*) as total FROM jadwal");
if ($query_jadwal && mysqli_num_rows($query_jadwal) > 0) {
    $jadwal_data = mysqli_fetch_assoc($query_jadwal);
    $total_jadwal = isset($jadwal_data['total']) ? (int)$jadwal_data['total'] : 0;
}

// Ambil 5 pengajuan terbaru
$query_recent = mysqli_query($koneksi, "SELECT * FROM pengajuan ORDER BY created_at DESC LIMIT 5");

// Ambil jadwal hari ini
$query_today = mysqli_query($koneksi, "SELECT * FROM jadwal WHERE tanggal = CURDATE() ORDER BY jam_mulai ASC");
$today_count = mysqli_num_rows($query_today);

// Cek koneksi database
if (!$koneksi) {
    $db_error = "Koneksi database gagal: " . mysqli_connect_error();
} else {
    $db_error = null;
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Dashboard Admin - Lab Perfilman</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Poppins', sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            overflow-x: hidden;
        }

        /* Header Style */
        .header {
            background: linear-gradient(135deg, #1e3c72 0%, #2a5298 100%);
            color: white;
            padding: 1rem 2rem;
            display: flex;
            justify-content: space-between;
            align-items: center;
            box-shadow: 0 5px 20px rgba(0,0,0,0.2);
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            z-index: 1000;
        }

        .logo {
            display: flex;
            align-items: center;
            gap: 1rem;
            font-size: 1.2rem;
            font-weight: 600;
        }

        .logo-img {
            height: 45px;
            width: auto;
        }

        .profile {
            background: rgba(255,255,255,0.2);
            padding: 0.5rem 1.2rem;
            border-radius: 50px;
            backdrop-filter: blur(10px);
            font-weight: 500;
        }

        /* Sidebar Style */
        .sidebar {
            position: fixed;
            top: 75px;
            left: 0;
            width: 260px;
            height: calc(100vh - 75px);
            background: linear-gradient(180deg, #2c3e76 0%, #1a2a4f 100%);
            backdrop-filter: blur(10px);
            padding: 2rem 0;
            box-shadow: 5px 0 20px rgba(0,0,0,0.1);
            transition: all 0.3s ease;
            z-index: 999;
        }

        .sidebar a {
            display: flex;
            align-items: center;
            gap: 1rem;
            padding: 1rem 2rem;
            color: white;
            text-decoration: none;
            transition: all 0.3s ease;
            margin: 0.5rem 1rem;
            border-radius: 12px;
            font-weight: 500;
        }

        .sidebar a:hover, .sidebar a.active {
            background: linear-gradient(90deg, #667eea, #764ba2);
            transform: translateX(5px);
        }

        .sidebar a i {
            width: 24px;
        }

        /* Main Content */
        .content {
            margin-left: 260px;
            margin-top: 75px;
            padding: 2rem;
            animation: fadeInUp 0.6s ease;
        }

        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        /* Hero Section */
        .hero-dashboard {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border-radius: 20px;
            padding: 2rem;
            margin-bottom: 2rem;
            color: white;
            box-shadow: 0 10px 30px rgba(0,0,0,0.2);
            position: relative;
            overflow: hidden;
            text-align: center;
        }

        .hero-dashboard::before {
            content: '';
            position: absolute;
            top: -50%;
            right: -50%;
            width: 200%;
            height: 200%;
            background: radial-gradient(circle, rgba(255,255,255,0.1) 0%, transparent 70%);
            animation: pulse 4s ease-in-out infinite;
        }

        @keyframes pulse {
            0%, 100% { transform: scale(1); opacity: 0.5; }
            50% { transform: scale(1.1); opacity: 0.3; }
        }

        .hero-text {
            font-size: 2rem;
            font-weight: 700;
            position: relative;
            z-index: 1;
            text-shadow: 2px 2px 4px rgba(0,0,0,0.2);
        }

        /* Stats Cards */
        .stats-row {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 1.5rem;
            margin-bottom: 2rem;
        }

        .stat-card {
            background: white;
            border-radius: 20px;
            padding: 1.2rem;
            display: flex;
            align-items: center;
            gap: 1rem;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
            transition: all 0.3s ease;
            position: relative;
            overflow: hidden;
        }

        .stat-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255,255,255,0.3), transparent);
            transition: left 0.5s ease;
        }

        .stat-card:hover::before {
            left: 100%;
        }

        .stat-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 25px rgba(0,0,0,0.15);
        }

        .stat-icon {
            width: 55px;
            height: 55px;
            border-radius: 16px;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .stat-icon i {
            font-size: 1.8rem;
        }

        .stat-icon.pengajuan { background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); }
        .stat-icon.pending { background: linear-gradient(135deg, #f6d365 0%, #fda085 100%); }
        .stat-icon.setuju { background: linear-gradient(135deg, #84fab0 0%, #8fd3f4 100%); }
        .stat-icon.tolak { background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%); }
        .stat-icon.guru { background: linear-gradient(135deg, #1e3c72 0%, #2a5298 100%); }
        .stat-icon.jadwal { background: linear-gradient(135deg, #42a5f5 0%, #1e88e5 100%); }

        .stat-icon i {
            color: white;
        }

        .stat-info h3 {
            font-size: 1.8rem;
            font-weight: 700;
            color: #1e3c72;
        }

        .stat-info p {
            font-size: 0.75rem;
            color: #666;
            font-weight: 500;
        }

        /* Quick Actions */
        .quick-actions {
            background: white;
            border-radius: 20px;
            padding: 1.5rem;
            margin-bottom: 2rem;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
        }

        .quick-actions h3 {
            color: #1e3c72;
            margin-bottom: 1rem;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .action-grid {
            display: flex;
            gap: 1rem;
            flex-wrap: wrap;
        }

        .action-btn {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            border: none;
            padding: 0.8rem 1.5rem;
            border-radius: 12px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            font-size: 0.9rem;
            text-decoration: none;
        }

        .action-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(102, 126, 234, 0.4);
        }

        /* Dashboard Grid */
        .dashboard-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 1.5rem;
            margin-top: 1rem;
        }

        /* Chart Box */
        .chart-box {
            background: white;
            border-radius: 20px;
            padding: 1.2rem;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
            transition: all 0.3s ease;
        }

        .chart-box:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 25px rgba(0,0,0,0.15);
        }

        .chart-box h3 {
            color: #1e3c72;
            margin-bottom: 1rem;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        /* Recent Activity Table */
        .recent-table {
            background: white;
            border-radius: 20px;
            padding: 1.2rem;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
            transition: all 0.3s ease;
        }

        .recent-table:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 25px rgba(0,0,0,0.15);
        }

        .recent-table h3 {
            color: #1e3c72;
            margin-bottom: 1rem;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .recent-table table {
            width: 100%;
            border-collapse: collapse;
        }

        .recent-table th {
            text-align: left;
            padding: 0.75rem 0.5rem;
            color: #666;
            font-size: 0.7rem;
            font-weight: 600;
            border-bottom: 1px solid #eef2f7;
        }

        .recent-table td {
            padding: 0.75rem 0.5rem;
            font-size: 0.8rem;
            color: #444;
            border-bottom: 1px solid #eef2f7;
        }

        .recent-table tr:last-child td {
            border-bottom: none;
        }

        .badge-status {
            display: inline-flex;
            align-items: center;
            gap: 0.3rem;
            padding: 0.2rem 0.6rem;
            border-radius: 20px;
            font-size: 0.7rem;
            font-weight: 600;
        }

        .badge-pending {
            background: linear-gradient(135deg, #f6d365 0%, #fda085 100%);
            color: white;
        }

        .badge-setuju {
            background: linear-gradient(135deg, #84fab0 0%, #8fd3f4 100%);
            color: #1e3c72;
        }

        .badge-tolak {
            background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);
            color: white;
        }

        .view-all {
            display: inline-block;
            margin-top: 1rem;
            color: #667eea;
            text-decoration: none;
            font-size: 0.8rem;
            font-weight: 600;
        }

        .view-all:hover {
            color: #764ba2;
        }

        /* Today Schedule */
        .today-schedule {
            background: white;
            border-radius: 20px;
            padding: 1.2rem;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
            transition: all 0.3s ease;
        }

        .today-schedule:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 25px rgba(0,0,0,0.15);
        }

        .today-schedule h3 {
            color: #1e3c72;
            margin-bottom: 1rem;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .schedule-item {
            display: flex;
            align-items: center;
            gap: 1rem;
            padding: 0.8rem 0;
            border-bottom: 1px solid #eef2f7;
        }

        .schedule-item:last-child {
            border-bottom: none;
        }

        .schedule-time {
            background: linear-gradient(135deg, #667eea20 0%, #764ba220 100%);
            padding: 0.3rem 0.8rem;
            border-radius: 12px;
            font-size: 0.7rem;
            font-weight: 600;
            color: #667eea;
        }

        .schedule-info {
            flex: 1;
        }

        .schedule-info .kegiatan {
            font-weight: 600;
            color: #1e3c72;
            font-size: 0.85rem;
        }

        .schedule-info .pengguna {
            font-size: 0.7rem;
            color: #666;
        }

        /* Welcome Section */
        .welcome-section {
            background: white;
            border-radius: 20px;
            padding: 1.5rem;
            margin-bottom: 2rem;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
            text-align: center;
        }

        .welcome-section h2 {
            color: #1e3c72;
            margin-bottom: 0.5rem;
        }

        /* No Data Message */
        .no-data {
            text-align: center;
            padding: 2rem;
            color: #999;
        }

        /* Menu Toggle */
        .menu-toggle {
            display: none;
            position: fixed;
            top: 85px;
            left: 15px;
            z-index: 1001;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            border: none;
            width: 45px;
            height: 45px;
            border-radius: 12px;
            font-size: 1.2rem;
            cursor: pointer;
            box-shadow: 0 2px 10px rgba(0,0,0,0.2);
        }

        /* Responsive */
        @media (max-width: 992px) {
            .menu-toggle {
                display: block;
            }
            
            .sidebar {
                transform: translateX(-100%);
            }

            .sidebar.active {
                transform: translateX(0);
            }

            .content {
                margin-left: 0;
                padding: 70px 15px 15px 15px;
            }

            .dashboard-grid {
                grid-template-columns: 1fr;
            }

            .stats-row {
                grid-template-columns: repeat(2, 1fr);
            }
        }

        @media (max-width: 768px) {
            .header {
                padding: 0.8rem 1rem;
            }

            .logo {
                font-size: 0.9rem;
            }

            .logo-img {
                height: 35px;
            }

            .profile {
                font-size: 0.75rem;
                padding: 0.3rem 0.8rem;
            }

            .hero-text {
                font-size: 1.2rem;
            }

            .stats-row {
                grid-template-columns: 1fr;
                gap: 0.8rem;
            }

            .action-grid {
                flex-direction: column;
            }

            .action-btn {
                width: 100%;
                justify-content: center;
            }
        }

        @media (max-width: 480px) {
            .logo span {
                display: none !important;
            }

            .logo {
                font-size: 0 !important;
            }

            .logo-img {
                height: 30px !important;
            }

            .hero-text {
                font-size: 0.9rem;
            }

            .stat-info h3 {
                font-size: 1.2rem;
            }

            .stat-icon {
                width: 45px;
                height: 45px;
            }

            .stat-icon i {
                font-size: 1.3rem;
            }
        }

        /* Scrollbar */
        ::-webkit-scrollbar {
            width: 8px;
        }

        ::-webkit-scrollbar-track {
            background: #f1f1f1;
            border-radius: 10px;
        }

        ::-webkit-scrollbar-thumb {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border-radius: 10px;
        }
    </style>
</head>
<body>

<!-- Menu Toggle -->
<button class="menu-toggle" id="menuToggle">
    <i class="fas fa-bars"></i>
</button>

<!-- HEADER -->
<div class="header">
    <div class="logo">
        <img src="assets/logobcp.png" class="logo-img" alt="Logo">
        <span>Lab Perfilman</span>
    </div>
    <div class="profile">
        <i class="fas fa-user-circle"></i> <?php echo htmlspecialchars($_SESSION['username']); ?>
    </div>
</div>

<!-- SIDEBAR -->
<div class="sidebar" id="sidebar">
    <a href="dashboard_admin.php" class="active">
        <i class="fas fa-tachometer-alt"></i> Dashboard
    </a>
    <a href="jadwal.php">
        <i class="fas fa-calendar-alt"></i> Jadwal
    </a>
    <a href="pengajuan.php">
        <i class="fas fa-clipboard-list"></i> Pengajuan
    </a>
    <a href="profil_guru.php">
        <i class="fas fa-chalkboard-user"></i> Data Guru
    </a>
    <a href="peminjaman_alat.php">
        <i class="fas fa-chalkboard-user"></i> Permohonan 
    </a>
    <a href="logout.php">
        <i class="fas fa-sign-out-alt"></i> Keluar
    </a>
</div>

<!-- CONTENT -->
<div class="content">
    <!-- Hero Section -->
    <div class="hero-dashboard">
        <div class="hero-text">
            <i class="fas fa-chalkboard-user"></i> Dashboard Admin
        </div>
        <p style="margin-top: 0.5rem; opacity: 0.9;">Kelola jadwal dan pengajuan laboratorium dengan mudah dan efisien</p>
    </div>
    
    <!-- Welcome Section -->
    <div class="welcome-section">
        <h2><i class="fas fa-hand-peace"></i> Selamat Datang, <?php echo htmlspecialchars($_SESSION['username']); ?></h2>
        <p>Atur jadwal penggunaan laboratorium Broadcasting & Perfilman dan kelola setiap pengajuan dengan mudah.</p>
        <p style="margin-top: 0.5rem; font-size: 0.8rem; color: #667eea;">
            <i class="fas fa-calendar-alt"></i> <?php echo date('l, d F Y'); ?>
        </p>
    </div>

    <!-- Stats Cards - 6 Card -->
    <div class="stats-row">
        <div class="stat-card">
            <div class="stat-icon pengajuan">
                <i class="fas fa-file-alt"></i>
            </div>
            <div class="stat-info">
                <h3><?= number_format($total, 0, ',', '.'); ?></h3>
                <p>Total Pengajuan</p>
            </div>
        </div>
        <div class="stat-card">
            <div class="stat-icon pending">
                <i class="fas fa-hourglass-half"></i>
            </div>
            <div class="stat-info">
                <h3><?= number_format($pending, 0, ',', '.'); ?></h3>
                <p>Pending</p>
            </div>
        </div>
        <div class="stat-card">
            <div class="stat-icon setuju">
                <i class="fas fa-check-circle"></i>
            </div>
            <div class="stat-info">
                <h3><?= number_format($setuju, 0, ',', '.'); ?></h3>
                <p>Disetujui</p>
            </div>
        </div>
        <div class="stat-card">
            <div class="stat-icon tolak">
                <i class="fas fa-times-circle"></i>
            </div>
            <div class="stat-info">
                <h3><?= number_format($tolak, 0, ',', '.'); ?></h3>
                <p>Ditolak</p>
            </div>
        </div>
        <div class="stat-card">
            <div class="stat-icon guru">
                <i class="fas fa-chalkboard-user"></i>
            </div>
            <div class="stat-info">
                <h3><?= number_format($total_guru, 0, ',', '.'); ?></h3>
                <p>Data Guru</p>
            </div>
        </div>
        <div class="stat-card">
            <div class="stat-icon jadwal">
                <i class="fas fa-calendar-week"></i>
            </div>
            <div class="stat-info">
                <h3><?= number_format($total_jadwal, 0, ',', '.'); ?></h3>
                <p>Total Jadwal</p>
            </div>
        </div>
    </div>

    <!-- Quick Actions -->
    <div class="quick-actions">
        <h3><i class="fas fa-bolt"></i> Aksi Cepat</h3>
        <div class="action-grid">
            <a href="tambah_jadwal.php" class="action-btn">
                <i class="fas fa-plus-circle"></i> Tambah Jadwal
            </a>
            <a href="pengajuan.php?status=pending" class="action-btn">
                <i class="fas fa-clock"></i> Proses Pengajuan
            </a>
            <a href="profil_guru.php" class="action-btn">
                <i class="fas fa-user-plus"></i> Kelola Guru
            </a>
            <a href="jadwal.php" class="action-btn">
                <i class="fas fa-calendar-alt"></i> Lihat Jadwal
            </a>
            <a href="peminjaman_alat.php" class="action-btn">
                <i class="fas fa-calendar-alt"></i> Permohonan Peminjaman Alat
            </a>
        </div>
    </div>

    <!-- Dashboard Grid 2 Kolom -->
    <div class="dashboard-grid">
        <!-- Kolom Kiri: Chart -->
        <div class="chart-box">
            <h3><i class="fas fa-chart-bar"></i> Grafik Pengajuan</h3>
            <?php if ($total > 0): ?>
                <canvas id="myChart" height="150"></canvas>
            <?php else: ?>
                <div class="no-data">
                    <i class="fas fa-chart-line" style="font-size: 3rem; color: #ccc;"></i>
                    <p>Belum ada data untuk ditampilkan</p>
                </div>
            <?php endif; ?>
        </div>

        <!-- Kolom Kanan: Jadwal Hari Ini -->
        <div class="today-schedule">
            <h3><i class="fas fa-calendar-day"></i> Jadwal Hari Ini</h3>
            <?php if ($today_count > 0): ?>
                <?php while($schedule = mysqli_fetch_assoc($query_today)): ?>
                <div class="schedule-item">
                    <div class="schedule-time">
                        <i class="fas fa-clock"></i> <?= substr($schedule['jam_mulai'], 0, 5) ?> - <?= substr($schedule['jam_selesai'], 0, 5) ?>
                    </div>
                    <div class="schedule-info">
                        <div class="kegiatan"><?= htmlspecialchars($schedule['kegiatan']) ?></div>
                        <div class="pengguna"><i class="fas fa-user"></i> <?= htmlspecialchars($schedule['pengguna']) ?></div>
                    </div>
                </div>
                <?php endwhile; ?>
            <?php else: ?>
                <div class="no-data">
                    <i class="fas fa-calendar-times" style="font-size: 2rem; color: #ccc;"></i>
                    <p>Tidak ada jadwal untuk hari ini</p>
                </div>
            <?php endif; ?>
            <a href="jadwal.php" class="view-all">Lihat Semua Jadwal →</a>
        </div>
    </div>

    <!-- Recent Activity -->
    <div class="recent-table" style="margin-top: 1.5rem;">
        <h3><i class="fas fa-history"></i> Pengajuan Terbaru</h3>
        <?php if (mysqli_num_rows($query_recent) > 0): ?>
            <table>
                <thead>
                    <tr>
                        <th>Tanggal</th>
                        <th>Kegiatan</th>
                        <th>Pengguna</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while($recent = mysqli_fetch_assoc($query_recent)): ?>
                    <tr>
                        <td><?= date('d/m/Y', strtotime($recent['tanggal'])) ?></td>
                        <td><?= htmlspecialchars($recent['kegiatan']) ?></td>
                        <td><?= htmlspecialchars($recent['pengguna']) ?></td>
                        <td>
                            <?php if($recent['status'] == "pending"): ?>
                                <span class="badge-status badge-pending"><i class="fas fa-hourglass-half"></i> Pending</span>
                            <?php elseif($recent['status'] == "disetujui"): ?>
                                <span class="badge-status badge-setuju"><i class="fas fa-check-circle"></i> Disetujui</span>
                            <?php else: ?>
                                <span class="badge-status badge-tolak"><i class="fas fa-times-circle"></i> Ditolak</span>
                            <?php endif; ?>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
            <a href="pengajuan.php" class="view-all">Lihat Semua Pengajuan →</a>
        <?php else: ?>
            <div class="no-data">
                <i class="fas fa-inbox" style="font-size: 2rem; color: #ccc;"></i>
                <p>Belum ada pengajuan</p>
            </div>
        <?php endif; ?>
    </div>
</div>

<script>
// Chart.js
<?php if ($total > 0 && !$db_error): ?>
document.addEventListener("DOMContentLoaded", function () {
    const ctx = document.getElementById('myChart');
    
    if (ctx) {
        const chartContext = ctx.getContext('2d');
        
        new Chart(chartContext, {
            type: 'bar',
            data: {
                labels: ['Pending', 'Disetujui', 'Ditolak'],
                datasets: [{
                    label: 'Jumlah Pengajuan',
                    data: [<?= (int)$pending ?>, <?= (int)$setuju ?>, <?= (int)$tolak ?>],
                    backgroundColor: [
                        'rgba(246, 211, 101, 0.8)',
                        'rgba(132, 250, 176, 0.8)',
                        'rgba(240, 147, 251, 0.8)'
                    ],
                    borderColor: ['#f6d365', '#84fab0', '#f093fb'],
                    borderWidth: 2,
                    borderRadius: 12,
                    barThickness: 60,
                    hoverOffset: 4
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: true,
                plugins: {
                    legend: { display: false },
                    tooltip: {
                        backgroundColor: 'rgba(0,0,0,0.8)',
                        titleColor: 'white',
                        bodyColor: 'white',
                        borderRadius: 10,
                        padding: 10,
                        callbacks: {
                            label: function(context) {
                                return `Jumlah: ${context.parsed.y} pengajuan`;
                            }
                        }
                    }
                },
                scales: {
                    x: { grid: { display: false } },
                    y: {
                        beginAtZero: true,
                        ticks: { stepSize: 1, callback: function(value) { return value + ' pengajuan'; } },
                        grid: { color: 'rgba(0,0,0,0.05)' }
                    }
                },
                animation: { duration: 2000, easing: 'easeInOutQuart' }
            }
        });
    }
});
<?php endif; ?>

// Menu Toggle
const menuToggle = document.getElementById('menuToggle');
const sidebar = document.getElementById('sidebar');

menuToggle.addEventListener('click', function() {
    sidebar.classList.toggle('active');
});

document.addEventListener('click', function(event) {
    if (window.innerWidth <= 992) {
        const isClickInsideSidebar = sidebar.contains(event.target);
        const isClickOnToggle = menuToggle.contains(event.target);
        if (!isClickInsideSidebar && !isClickOnToggle) {
            sidebar.classList.remove('active');
        }
    }
});

window.addEventListener('resize', function() {
    if (window.innerWidth > 992) {
        sidebar.classList.remove('active');
    }
});
</script>

</body>
</html>