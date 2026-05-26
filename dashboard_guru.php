<?php
session_start();
include "koneksi.php";

$conn = mysqli_connect("localhost", "root", "", "db_lab");

if (!$conn) {
    die("Koneksi gagal: " . mysqli_connect_error());
}

// Cek apakah sudah login
if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit;
}

// Cek role harus guru
if ($_SESSION['role'] != "guru") {
    header("Location: login.php");
    exit;
}

// ambil username untuk sapaan
$user = $_SESSION['username'];

// ambil jadwal hari ini
$query = "SELECT * FROM jadwal WHERE tanggal = CURDATE() ORDER BY jam_mulai ASC";
$result = mysqli_query($conn, $query);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=yes, viewport-fit=cover">
    <title>Dashboard Lab BCP | SMKN 4 Soppeng</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:opsz,wght@14..32,300;14..32,400;14..32,500;14..32,600;14..32,700;14..32,800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Inter', sans-serif;
            background: linear-gradient(135deg, #0a2b3d 0%, #0a4c6e 30%, #0a6e8c 60%, #1a8fad 100%);
            color: #0f172a;
            scroll-behavior: smooth;
            min-height: 100vh;
        }

        /* Modern Scrollbar */
        ::-webkit-scrollbar {
            width: 8px;
            height: 6px;
        }
        ::-webkit-scrollbar-track {
            background: rgba(186, 230, 253, 0.3);
            border-radius: 10px;
        }
        ::-webkit-scrollbar-thumb {
            background: linear-gradient(135deg, #0284c7, #0369a1);
            border-radius: 10px;
        }
        ::-webkit-scrollbar-thumb:hover {
            background: linear-gradient(135deg, #0369a1, #075985);
        }

        /* NAVBAR - Premium Glassmorphism */
        .navbar {
            position: fixed;
            top: 0;
            width: 100%;
            background: rgba(1, 36, 58, 0.95);
            backdrop-filter: blur(20px);
            padding: 14px 5%;
            z-index: 1000;
            transition: all 0.3s ease;
            border-bottom: 1px solid rgba(56, 189, 248, 0.3);
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.15);
        }

        .nav-container {
            max-width: 1400px;
            margin: 0 auto;
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 15px;
        }

        .logo-container {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .logo-img img {
            height: 45px;
            width: auto;
            filter: drop-shadow(0 2px 4px rgba(0,0,0,0.2));
        }

        .navbar .logo {
            color: white;
            font-weight: 800;
            font-size: 1.4rem;
            background: linear-gradient(135deg, #ffffff, #7dd3fc);
            -webkit-background-clip: text;
            background-clip: text;
            color: transparent;
            letter-spacing: -0.3px;
        }

        /* Mobile Menu Button */
        .menu-toggle {
            display: none;
            background: transparent;
            border: none;
            color: white;
            font-size: 1.8rem;
            cursor: pointer;
            transition: 0.3s;
        }

        .menu-toggle:hover {
            color: #7dd3fc;
        }

        .menu {
            display: flex;
            gap: 20px;
            align-items: center;
            flex-wrap: wrap;
        }

        .menu a {
            color: #f0f9ff;
            text-decoration: none;
            font-size: 0.9rem;
            font-weight: 600;
            transition: 0.3s;
            display: flex;
            align-items: center;
            gap: 8px;
            padding: 8px 12px;
            border-radius: 30px;
        }

        .menu a i {
            font-size: 0.95rem;
        }

        .menu a:hover {
            color: #7dd3fc;
            background: rgba(56, 189, 248, 0.15);
            transform: translateY(-2px);
        }

                /* DROPDOWN */
        .dropdown {
            position: relative;
        }

        .dropdown-btn {
            background: none;
            border: none;
            color: white;
            font-size: 15px;
            font-family: inherit;
            cursor: pointer;
            display: flex;
            align-items: center;
            gap: 8px;
            padding: 10px 14px;
            transition: 0.3s;
        }

        .dropdown-btn:hover {
            color: #ffd369;
        }

        .dropdown-content {
            position: absolute;
            top: 110%;
            left: 0;
            min-width: 280px;
            background: rgba(20,20,30,0.95);
            backdrop-filter: blur(10px);
            border-radius: 14px;
            overflow: hidden;
            display: none;
            flex-direction: column;
            box-shadow: 0 10px 25px rgba(0,0,0,0.3);
            z-index: 999;
        }

        .dropdown-content a {
            color: white;
            padding: 14px 18px;
            text-decoration: none;
            display: flex;
            align-items: center;
            gap: 10px;
            transition: 0.3s;
            font-size: 14px;
        }

        .dropdown-content a:hover {
            background: rgba(255,255,255,0.08);
            padding-left: 24px;
        }

        /* SHOW DROPDOWN */
        .dropdown:hover .dropdown-content {
            display: flex;
        }

        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(-10px); }
            to { opacity: 1; transform: translateY(0); }
        }

        /* HERO SECTION */
        .hero {
            min-height: 90vh;
            position: relative;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-top: 75px;
            overflow: hidden;
            background: linear-gradient(145deg, #083344 0%, #075985 25%, #0284c7 60%, #38bdf8 100%);
        }

        .hero-background {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            z-index: 0;
            opacity: 0.2;
        }

        .hero-background img {
            width: 100%;
            height: 125%;
            object-fit: cover;
        }

        .hero-overlay {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: linear-gradient(135deg, rgba(8, 51, 68, 0.7) 0%, rgba(3, 105, 161, 0.6) 100%);
            z-index: 1;
        }

        .hero-content {
            position: relative;
            z-index: 2;
            text-align: center;
            padding: 40px 20px;
            max-width: 900px;
            animation: fadeInUp 0.8s ease;
        }

        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(40px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .hero-content h1 {
            font-size: clamp(1.8rem, 5vw, 3.8rem);
            font-weight: 800;
            margin-bottom: 20px;
            background: linear-gradient(135deg, #ffffff, #bae6fd, #7dd3fc);
            -webkit-background-clip: text;
            background-clip: text;
            color: transparent;
            line-height: 1.2;
            text-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }

        .hero-content p {
            font-size: clamp(1rem, 3vw, 1.3rem);
            margin-bottom: 35px;
            color: #e0f2fe;
            font-weight: 500;
        }

        .hero-content p strong {
            color: #facc15;
            font-weight: 700;
        }

        .hero-btn {
            display: inline-flex;
            align-items: center;
            gap: 12px;
            padding: 14px 40px;
            background: linear-gradient(135deg, #3b82f6, #1d4ed8);
            color: white;
            text-decoration: none;
            border-radius: 50px;
            font-weight: 700;
            transition: all 0.3s;
            box-shadow: 0 10px 25px -5px rgba(0, 0, 0, 0.2);
            border: 1px solid rgba(255,255,255,0.2);
        }

        .hero-btn:hover {
            transform: translateY(-3px);
            box-shadow: 0 20px 30px -10px rgba(59, 130, 246, 0.4);
            background: linear-gradient(135deg, #60a5fa, #2563eb);
        }

        /* Section Umum */
        section {
            padding: 80px 5%;
        }

        .section-title {
            text-align: center;
            margin-bottom: 50px;
        }

        .section-title h2 {
            font-size: clamp(1.8rem, 4vw, 2.5rem);
            font-weight: 800;
            background: linear-gradient(135deg, #0f2b3d, #0369a1);
            -webkit-background-clip: text;
            background-clip: text;
            color: transparent;
            margin-bottom: 12px;
        }

        .section-title p {
            color: #075985;
            font-size: 1rem;
            font-weight: 600;
        }

        /* JADWAL Cards */
        .jadwal {
            background: linear-gradient(145deg, #e0f2fe 0%, #bae6fd 50%, #7dd3fc 100%);
        }

        .jadwal-wrapper {
            display: flex;
            gap: 25px;
            overflow-x: auto;
            padding: 20px 10px 30px;
            max-width: 1400px;
            margin: 0 auto;
            scroll-behavior: smooth;
            scrollbar-width: thin;
        }

        .jadwal-card {
            min-width: 300px;
            background: white;
            border-radius: 28px;
            padding: 28px;
            box-shadow: 0 20px 35px -12px rgba(2, 44, 68, 0.2);
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            border: 1px solid rgba(56, 189, 248, 0.3);
            flex-shrink: 0;
            backdrop-filter: blur(5px);
        }

        .jadwal-card:hover {
            transform: translateY(-8px);
            box-shadow: 0 30px 45px -12px rgba(2, 106, 162, 0.3);
            border-color: #3b82f6;
        }

        .status {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 6px 16px;
            border-radius: 50px;
            font-size: 0.75rem;
            font-weight: 700;
            margin-bottom: 20px;
        }

        .badge-warning {
            background: #fef3c7;
            color: #b45309;
        }

        .badge-success {
            background: linear-gradient(135deg, #10b981, #059669);
            color: white;
        }

        .jam {
            font-size: 1.1rem;
            font-weight: 700;
            color: #0284c7;
            margin-bottom: 16px;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .kegiatan {
            font-size: 1.2rem;
            font-weight: 700;
            margin-bottom: 12px;
            color: #0f2b3d;
        }

        .pengguna {
            color: #475569;
            line-height: 1.5;
        }

        /* PENGAJUAN Section */
        .pengajuan {
            background: linear-gradient(145deg, #f0f9ff 0%, #dbeafe 50%, #bfdbfe 100%);
        }

        .pengajuan-container {
            max-width: 1200px;
            margin: 0 auto;
            display: flex;
            align-items: center;
            gap: 60px;
            flex-wrap: wrap;
        }

        .pengajuan-text {
            flex: 1;
            min-width: 280px;
        }

        .pengajuan-text h2 {
            font-size: clamp(1.8rem, 4vw, 2.4rem);
            color: #0f2b3d;
            margin-bottom: 20px;
            font-weight: 800;
        }

        .pengajuan-text p {
            color: #0369a1;
            line-height: 1.7;
            margin-bottom: 30px;
            font-size: 1rem;
            font-weight: 500;
        }

        .btn-pengajuan {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            padding: 14px 35px;
            background: linear-gradient(135deg, #1e40af, #3b82f6);
            color: white;
            text-decoration: none;
            border-radius: 50px;
            font-weight: 700;
            transition: 0.3s;
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.15);
        }

        .btn-pengajuan:hover {
            transform: translateY(-3px);
            box-shadow: 0 12px 25px rgba(59, 130, 246, 0.4);
            background: linear-gradient(135deg, #3b82f6, #60a5fa);
        }

        .pengajuan-image {
            flex: 1;
            min-width: 280px;
        }

        .pengajuan-image img {
            width: 100%;
            border-radius: 32px;
            box-shadow: 0 25px 40px -12px rgba(0, 0, 0, 0.25);
            transition: 0.4s;
        }

        .pengajuan-image img:hover {
            transform: scale(1.02);
        }

        /* SERVICES Cards - ENHANCED VERSION */
        .services {
            background: linear-gradient(145deg, #bae6fd 0%, #7dd3fc 50%, #38bdf8 100%);
            position: relative;
            overflow: hidden;
        }

        /* Decorative elements for services section */
        .services::before {
            content: '';
            position: absolute;
            top: -50%;
            right: -20%;
            width: 300px;
            height: 300px;
            background: radial-gradient(circle, rgba(255,255,255,0.1) 0%, rgba(255,255,255,0) 70%);
            border-radius: 50%;
            pointer-events: none;
        }

        .services::after {
            content: '';
            position: absolute;
            bottom: -30%;
            left: -10%;
            width: 250px;
            height: 250px;
            background: radial-gradient(circle, rgba(255,255,255,0.08) 0%, rgba(255,255,255,0) 70%);
            border-radius: 50%;
            pointer-events: none;
        }

        .services-container {
            max-width: 1300px;
            margin: 0 auto;
            display: flex;
            justify-content: center;
            gap: 35px;
            flex-wrap: wrap;
            position: relative;
            z-index: 2;
        }

        .service-card {
            background: rgba(255, 255, 255, 0.95);
            flex: 1;
            min-width: 260px;
            max-width: 350px;
            padding: 45px 30px 40px;
            border-radius: 30px;
            text-align: center;
            transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
            border: 1px solid rgba(56, 189, 248, 0.4);
            box-shadow: 0 15px 35px -12px rgba(0, 0, 0, 0.15);
            backdrop-filter: blur(8px);
            position: relative;
            overflow: hidden;
        }

        /* Glass morphism effect enhancement */
        .service-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255,255,255,0.3), transparent);
            transition: left 0.6s ease;
        }

        .service-card:hover::before {
            left: 100%;
        }

        /* Icon styling with gradient background */
        .service-card .icon-wrapper {
            width: 85px;
            height: 85px;
            background: linear-gradient(135deg, #e0f2fe, #bae6fd);
            border-radius: 28px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 25px;
            transition: all 0.4s;
            box-shadow: 0 8px 20px rgba(2, 106, 162, 0.2);
        }

        .service-card i {
            font-size: 3rem;
            background: linear-gradient(135deg, #1e40af, #0284c7);
            -webkit-background-clip: text;
            background-clip: text;
            color: transparent;
            transition: all 0.3s;
        }

        .service-card:hover .icon-wrapper {
            transform: translateY(-8px);
            box-shadow: 0 15px 30px rgba(2, 106, 162, 0.3);
            background: linear-gradient(135deg, #ffffff, #e0f2fe);
        }

        .service-card:hover i {
            transform: scale(1.05);
            background: linear-gradient(135deg, #2563eb, #0284c7);
            -webkit-background-clip: text;
            background-clip: text;
        }

        .service-card h3 {
            font-size: 1.5rem;
            margin-bottom: 18px;
            color: #0f2b3d;
            font-weight: 700;
            position: relative;
            display: inline-block;
        }

        .service-card h3::after {
            content: '';
            position: absolute;
            bottom: -8px;
            left: 50%;
            transform: translateX(-50%);
            width: 50px;
            height: 3px;
            background: linear-gradient(90deg, #0284c7, #38bdf8);
            border-radius: 3px;
            transition: width 0.3s ease;
        }

        .service-card:hover h3::after {
            width: 80px;
        }

        .service-card p {
            color: #475569;
            line-height: 1.7;
            font-size: 0.95rem;
            margin-top: 20px;
        }

        /* Service card number badge */
        .service-card .card-number {
            position: absolute;
            top: 15px;
            right: 20px;
            font-size: 0.75rem;
            font-weight: 700;
            color: #7dd3fc;
            background: rgba(56, 189, 248, 0.2);
            padding: 4px 10px;
            border-radius: 30px;
            transition: all 0.3s;
        }

        .service-card:hover .card-number {
            background: rgba(59, 130, 246, 0.2);
            color: #3b82f6;
        }

        /* Hover animation for service cards */
        .service-card:hover {
            transform: translateY(-12px) scale(1.02);
            background: white;
            border-color: #3b82f6;
            box-shadow: 0 30px 50px -20px rgba(59, 130, 246, 0.4);
        }

        /* Responsive adjustments for services */
        @media (max-width: 768px) {
            .service-card {
                padding: 35px 25px 30px;
                min-width: 100%;
                max-width: 100%;
            }
            
            .service-card .icon-wrapper {
                width: 70px;
                height: 70px;
            }
            
            .service-card i {
                font-size: 2.5rem;
            }
            
            .service-card h3 {
                font-size: 1.3rem;
            }
        }

        /* FOOTER */
        .footer {
            background: linear-gradient(145deg, #022c3d 0%, #064e6b 50%, #075985 100%);
            color: #e0f2fe;
            padding-top: 60px;
        }

        .footer-container {
            max-width: 1300px;
            margin: 0 auto;
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 40px;
            padding: 0 30px 50px;
        }

        .footer-left h2 {
            font-size: 1.8rem;
            background: linear-gradient(135deg, #ffffff, #7dd3fc);
            -webkit-background-clip: text;
            background-clip: text;
            color: transparent;
            margin-bottom: 15px;
        }

        .footer-desc {
            color: #7dd3fc;
            font-size: 0.85rem;
            margin-bottom: 15px;
        }

        .footer-text {
            color: #bae6fd;
            line-height: 1.6;
            font-size: 0.85rem;
            margin-bottom: 25px;
        }

        .footer-section {
            margin-bottom: 25px;
        }

        .footer-section h3 {
            font-size: 1rem;
            font-weight: 700;
            margin-bottom: 15px;
            color: #7dd3fc;
            position: relative;
            display: inline-block;
        }

        .footer-section a, .footer-section p {
            display: block;
            color: #bae6fd;
            font-size: 0.8rem;
            text-decoration: none;
            margin-bottom: 8px;
            transition: 0.2s;
        }

        .footer-section a:hover {
            color: #ffffff;
            transform: translateX(5px);
        }

        .footer-bottom {
            text-align: center;
            padding: 25px;
            border-top: 1px solid rgba(56, 189, 248, 0.2);
            font-size: 0.75rem;
            color: #7dd3fc;
        }

        /* Floating Action Button Mobile */
        .fab-mobile {
            position: fixed;
            bottom: 20px;
            right: 20px;
            background: linear-gradient(135deg, #3b82f6, #1e40af);
            color: white;
            width: 56px;
            height: 56px;
            border-radius: 50%;
            display: none;
            align-items: center;
            justify-content: center;
            box-shadow: 0 4px 15px rgba(0,0,0,0.2);
            z-index: 999;
            text-decoration: none;
            transition: 0.3s;
        }

        .fab-mobile:hover {
            transform: scale(1.1);
            background: linear-gradient(135deg, #60a5fa, #3b82f6);
        }

        /* RESPONSIVE DESIGN */
        @media (max-width: 1024px) {
            .menu {
                gap: 12px;
            }
            
            .menu a, .dropdown-btn {
                font-size: 0.85rem;
                padding: 6px 10px;
            }
        }

        @media (max-width: 768px) {
            .navbar {
                padding: 12px 4%;
            }
            
            .menu-toggle {
                display: block;
            }
            
            .menu {
                display: none;
                width: 100%;
                flex-direction: column;
                align-items: flex-start;
                padding-top: 15px;
                gap: 8px;
            }
            
            .menu.show {
                display: flex;
            }
            
            .menu a, .dropdown {
                width: 100%;
            }
            
            .dropdown-btn {
                width: 100%;
                justify-content: space-between;
            }
            
            .dropdown-content {
                position: static;
                width: 100%;
                margin-top: 5px;
                margin-left: 15px;
                box-shadow: none;
            }
            
            .hero {
                margin-top: 70px;
                min-height: 80vh;
            }
            
            .jadwal-wrapper {
                gap: 18px;
            }
            
            .jadwal-card {
                min-width: 260px;
                padding: 20px;
            }
            
            section {
                padding: 50px 4%;
            }
            
            .pengajuan-container {
                gap: 35px;
                text-align: center;
            }
            
            .pengajuan-text {
                text-align: center;
            }
            
            .fab-mobile {
                display: flex;
            }
        }

        @media (max-width: 480px) {
            .navbar .logo {
                font-size: 1.1rem;
            }
            
            .logo-img img {
                height: 35px;
            }
            
            .hero-content h1 {
                font-size: 1.4rem;
            }
            
            .hero-content p {
                font-size: 0.9rem;
            }
            
            .hero-btn {
                padding: 10px 25px;
                font-size: 0.85rem;
            }
            
            .section-title h2 {
                font-size: 1.5rem;
            }
            
            .footer-container {
                padding: 0 20px 30px;
                gap: 25px;
            }
        }

        /* Smooth Scroll Offset */
        html {
            scroll-padding-top: 80px;
            scroll-behavior: smooth;
        }

        /* Loading Animation */
        .loading {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: linear-gradient(135deg, #0a2b3d, #0a4c6e);
            z-index: 9999;
            display: flex;
            justify-content: center;
            align-items: center;
            transition: 0.5s;
        }
        
        .loading.hide {
            opacity: 0;
            visibility: hidden;
        }
        
        .spinner {
            width: 50px;
            height: 50px;
            border: 4px solid rgba(59,130,246,0.3);
            border-top-color: #3b82f6;
            border-radius: 50%;
            animation: spin 0.8s linear infinite;
        }
        
        @keyframes spin {
            to { transform: rotate(360deg); }
        }
    </style>
</head>
<body>

<!-- Loading Screen -->
<div class="loading" id="loading">
    <div class="spinner"></div>
</div>

<!-- NAVBAR MODERN -->
<div class="navbar">
    <div class="nav-container">

        <!-- LOGO -->
        <div class="logo-container">
            <div class="logo-img">
                <img src="assets/logobcp.png" alt="Logo BCP" onerror="this.style.display='none'">
            </div>
            <div class="logo">Lab Perfilman</div>
        </div>

        <!-- TOGGLE MOBILE -->
        <button class="menu-toggle" id="menuToggle">
            <i class="fas fa-bars"></i>
        </button>

        <!-- MENU -->
        <div class="menu" id="mainMenu">

            <!-- HOME -->
            <a href="#hero">
                <i class="fas fa-home"></i>
                <span>Home</span>
            </a>

            <!-- JADWAL -->
            <a href="#jadwal">
                <i class="fas fa-calendar-alt"></i>
                <span>Jadwal</span>
            </a>

            <!-- PENGAJUAN -->
            <a href="#pengajuan">
                <i class="fas fa-paper-plane"></i>
                <span>Pengajuan</span>
            </a>

            <!-- DROPDOWN PROFIL -->
            <div class="dropdown" id="profileDropdown">
                <button class="dropdown-btn">
                    <i class="fas fa-users"></i>
                    <span>Profil</span>
                    <i class="fas fa-chevron-down"></i>
                </button>

                <div class="dropdown-content">
                    <a href="tentangbcp.php">
                        <i class="fas fa-chalkboard-user"></i>
                        Tentang Broadcasting & Perfilman
                    </a>

                    <a href="timguru.php">
                        <i class="fas fa-user-tie"></i>
                        Tim Pendidik dan Tendik
                    </a>

                    <a href="tatib.php">
                        <i class="fas fa-book"></i>
                        Tata Tertib Laboratorium
                    </a>
                </div>
            </div>

            <!-- DROPDOWN LAYANAN -->
            <div class="dropdown" id="layananDropdown">
                <button class="dropdown-btn">
                    <i class="fas fa-concierge-bell"></i>
                    <span>Layanan</span>
                    <i class="fas fa-chevron-down"></i>
                </button>

                <div class="dropdown-content">

                    <a href="sop.php">
                        <i class="fas fa-file-alt"></i>
                        SOP Peminjaman Alat & Inventaris
                    </a>

                    <a href="pinjam.php">
                        <i class="fas fa-box-open"></i>
                        Peminjaman Alat
                    </a>

                    <a href="statuspengajuan.php">
                        <i class="fas fa-clipboard-check"></i>
                        Status Pengajuan
                    </a>

                </div>
            </div>

            <!-- LOGOUT -->
            <a href="logout.php">
                <i class="fas fa-sign-out-alt"></i>
                <span>Keluar</span>
            </a>

        </div>
    </div>
</div>

<!-- HERO SECTION -->
<section id="hero" class="hero">
    <div class="hero-background">
        <img src="assets/fotoweb1.jpg" alt="Lab Broadcasting">
    </div>
    <div class="hero-overlay"></div>
    <div class="hero-content">
        <h1>Sistem Penjadwalan Lab Broadcasting & Perfilman</h1>
        <p>Selamat datang kembali, <strong><?php echo htmlspecialchars($user); ?></strong> 👋</p>
        <a href="#jadwal" class="hero-btn">Lihat Jadwal Hari Ini <i class="fas fa-arrow-right"></i></a>
    </div>
</section>

<!-- JADWAL SECTION -->
<section id="jadwal" class="jadwal">
    <div class="section-title">
        <h2><i class="fas fa-clock"></i> Jadwal Hari Ini</h2>
        <p>Status penggunaan laboratorium secara real-time</p>
    </div>
    <div class="jadwal-wrapper">
        <?php
        date_default_timezone_set('Asia/Jakarta');
        $current_time = date("H:i:s");
        $has_schedule = false;
        mysqli_data_seek($result, 0);
        while($row = mysqli_fetch_assoc($result)) :
            $jam_mulai   = $row['jam_mulai'];
            $jam_selesai = $row['jam_selesai'];

            if ($current_time < $jam_mulai) {
                $status = "Akan Dimulai";
                $badge  = "badge-warning";
                $icon = "fa-hourglass-half";
                $has_schedule = true;
            } elseif ($current_time >= $jam_mulai && $current_time <= $jam_selesai) {
                $status = "Sedang Berlangsung";
                $badge  = "badge-success";
                $icon = "fa-play-circle";
                $has_schedule = true;
            } else {
                continue;
            }
        ?>
            <div class="jadwal-card">
                <div class="status <?php echo $badge; ?>">
                    <i class="fas <?php echo $icon; ?>"></i> <?php echo $status; ?>
                </div>
                <div class="jam"><i class="far fa-clock"></i> <?php echo $jam_mulai; ?> - <?php echo $jam_selesai; ?></div>
                <div class="kegiatan"><?php echo htmlspecialchars($row['kegiatan']); ?></div>
                <div class="pengguna"><i class="fas fa-user-graduate"></i> <?php echo htmlspecialchars($row['pengguna']); ?></div>
            </div>
        <?php endwhile; ?>
        
        <?php if(!$has_schedule): ?>
            <div class="jadwal-card" style="text-align: center;">
                <div class="kegiatan"><i class="fas fa-calendar-times"></i> Tidak ada jadwal untuk hari ini</div>
                <div class="pengguna">Silakan ajukan penggunaan lab melalui menu Pengajuan</div>
            </div>
        <?php endif; ?>
    </div>
</section>

<!-- PENGAJUAN SECTION -->
<section id="pengajuan" class="pengajuan">
    <div class="pengajuan-container">
        <div class="pengajuan-text">
            <h2><i class="fas fa-calendar-plus"></i> Ajukan Penggunaan Lab</h2>
            <p>Gunakan sistem penjadwalan terintegrasi untuk mengajukan peminjaman laboratorium Broadcasting & Perfilman. Proses cepat, terstruktur, dan real-time.</p>
            <a href="form_pengajuan.php" class="btn-pengajuan">Ajukan Sekarang <i class="fas fa-chevron-right"></i></a>
        </div>
        <div class="pengajuan-image">
            <img src="assets/fotoweb2.JPG.jpeg" alt="Laboratorium Modern" onerror="this.src='https://via.placeholder.com/500x300?text=Lab+Image'">
        </div>
    </div>
</section>

<!-- SERVICES SECTION - ENHANCED -->
<section id="services" class="services">
    <div class="section-title">
        <h2><i class="fas fa-star-of-life"></i> Layanan Unggulan</h2>
        <p>Fitur modern untuk mendukung kegiatan pembelajaran broadcasting & perfilman</p>
    </div>
    <div class="services-container">
        <div class="service-card">
            <div class="card-number">01</div>
            <div class="icon-wrapper">
                <i class="fas fa-calendar-check"></i>
            </div>
            <h3>Cek Jadwal Lab</h3>
            <p>Pantau jadwal penggunaan laboratorium hari ini secara real-time dan akurat. Sistem update otomatis setiap perubahan jadwal.</p>
        </div>
        <div class="service-card">
            <div class="card-number">02</div>
            <div class="icon-wrapper">
                <i class="fas fa-file-signature"></i>
            </div>
            <h3>Pengajuan Online</h3>
            <p>Ajukan peminjaman laboratorium dengan mudah melalui sistem digital. Proses cepat tanpa perlu datang ke laboratorium.</p>
        </div>
        <div class="service-card">
            <div class="card-number">03</div>
            <div class="icon-wrapper">
                <i class="fas fa-chart-line"></i>
            </div>
            <h3>Monitoring Status</h3>
            <p>Ketahui status penggunaan lab yang sedang berlangsung atau akan datang. Informasi lengkap dengan notifikasi real-time.</p>
        </div>
    </div>
</section>

<!-- FOOTER MODERN -->
<footer class="footer">
    <div class="footer-container">
        <div class="footer-left">
            <h2>Lab Perfilman</h2>
            <p class="footer-desc">Sistem Penjadwalan Laboratorium Broadcasting & Perfilman</p>
            <p class="footer-text">Platform digital untuk pengelolaan jadwal, pengajuan, dan monitoring kegiatan laboratorium secara efisien dan terintegrasi.</p>
            <div class="footer-section">
                <h3>Quick Links</h3>
                <a href="#hero">Beranda</a>
                <a href="#jadwal">Jadwal</a>
                <a href="#pengajuan">Pengajuan</a>
                <a href="#services">Layanan</a>
            </div>
        </div>
        <div class="footer-right">
            <div class="footer-section">
                <h3><i class="fas fa-map-marker-alt"></i> Kontak & Alamat</h3>
                <p>📍 SMK Negeri 4 Soppeng<br>Jurusan Broadcasting & Perfilman</p>
                <p>Jalan Kayangan Lr. Teratai No. 121, Kelurahan Botto,<br>Kecamatan Lalabata, Kabupaten Soppeng, Sulawesi Selatan 90811</p>
                <p><i class="fas fa-envelope"></i> broadcastingperfilman511@gmail.com</p>
            </div>
            <div class="footer-section">
                <h3><i class="fab fa-instagram"></i> Media Sosial</h3>
                <a href="https://www.instagram.com/smkn4soppeng?igsh=MXNrbzhhMzhrZHE2cg=="><i class="fab fa-instagram"></i> @smkn4soppeng</a>
                <a href="https://www.instagram.com/_bcp.skapat_?igsh=MXR3aWozc3FjYXFmYQ=="><i class="fab fa-instagram"></i> @_bcp.skapat_</a>
                <a href="https://youtube.com/@saturasiskapat7951?si=mbqt1BKWmhAUrDwt"><i class="fab fa-youtube"></i> Saturasi Skapat</a>
                <a href="https://youtube.com/@broadcastingperfilmansmkn4?si=ZPbfJprV2tp2Xg_v"><i class="fab fa-youtube"></i> Broadcasting & Perfilman</a>
            </div>
            <div class="footer-section">
                <h3><i class="fas fa-graduation-cap"></i> Implemented By</h3>
                <p>Mahasiswa KKN Magang Berdampak<br>Universitas Lamappapoleonro • 2026</p>
                <a href="https://www.instagram.com/skapat_magangberdampak_unipol?igsh=MXE5Nnk3YzA3NTA1aw=="><i class="fab fa-instagram"></i> @skapat_magangberdampak_unipol</a>
            </div>
        </div>
    </div>
    <div class="footer-bottom">
        <i class="far fa-copyright"></i> 2026 Lab Perfilman — All Rights Reserved.<br>
        Designed & Developed by Aynn
    </div>
</footer>

<!-- Floating Action Button for Mobile -->
<a href="#pengajuan" class="fab-mobile" id="fabMobile">
    <i class="fas fa-plus"></i>
</a>

<script>
// Loading screen
window.addEventListener('load', function() {
    const loading = document.getElementById('loading');
    setTimeout(function() {
        loading.classList.add('hide');
    }, 500);
});

// Mobile menu toggle
const menuToggle = document.getElementById('menuToggle');
const mainMenu = document.getElementById('mainMenu');

if (menuToggle) {
    menuToggle.addEventListener('click', function() {
        mainMenu.classList.toggle('show');
        const icon = menuToggle.querySelector('i');
        if (mainMenu.classList.contains('show')) {
            icon.classList.remove('fa-bars');
            icon.classList.add('fa-times');
        } else {
            icon.classList.remove('fa-times');
            icon.classList.add('fa-bars');
        }
    });
}

// Dropdown dengan klik
const dropdownBtn = document.getElementById('dropdownBtn');
const profileDropdown = document.getElementById('profileDropdown');

if (dropdownBtn && profileDropdown) {
    dropdownBtn.addEventListener('click', function(e) {
        e.stopPropagation();
        profileDropdown.classList.toggle('show');
        
        // Ganti icon chevron
        const chevron = this.querySelector('.fa-chevron-down');
        if (profileDropdown.classList.contains('show')) {
            chevron.classList.remove('fa-chevron-down');
            chevron.classList.add('fa-chevron-up');
        } else {
            chevron.classList.remove('fa-chevron-up');
            chevron.classList.add('fa-chevron-down');
        }
    });
}

// Tutup dropdown jika klik di luar
window.addEventListener('click', function(e) {
    if (profileDropdown && !profileDropdown.contains(e.target)) {
        profileDropdown.classList.remove('show');
        const chevron = dropdownBtn?.querySelector('.fa-chevron-up');
        if (chevron) {
            chevron.classList.remove('fa-chevron-up');
            chevron.classList.add('fa-chevron-down');
        }
    }
    
    // Tutup mobile menu jika klik di luar (optional)
    if (mainMenu && window.innerWidth <= 768) {
        if (!mainMenu.contains(e.target) && !menuToggle.contains(e.target)) {
            mainMenu.classList.remove('show');
            const icon = menuToggle.querySelector('i');
            icon.classList.remove('fa-times');
            icon.classList.add('fa-bars');
        }
    }
});

// Smooth scroll for anchor links
document.querySelectorAll('a[href^="#"]').forEach(anchor => {
    anchor.addEventListener('click', function(e) {
        const href = this.getAttribute('href');
        if (href === "#" || href === "") return;
        
        const target = document.querySelector(href);
        if (target) {
            e.preventDefault();
            target.scrollIntoView({
                behavior: 'smooth',
                block: 'start'
            });
            
            // Tutup mobile menu setelah klik
            if (window.innerWidth <= 768 && mainMenu.classList.contains('show')) {
                mainMenu.classList.remove('show');
                const icon = menuToggle.querySelector('i');
                icon.classList.remove('fa-times');
                icon.classList.add('fa-bars');
            }
        }
    });
});

// Navbar scroll effect
window.addEventListener('scroll', function() {
    const navbar = document.querySelector('.navbar');
    if (window.scrollY > 50) {
        navbar.style.background = "rgba(1, 36, 58, 0.98)";
        navbar.style.padding = "10px 5%";
    } else {
        navbar.style.background = "rgba(1, 36, 58, 0.95)";
        navbar.style.padding = "14px 5%";
    }
});
</script>

</body>
</html>