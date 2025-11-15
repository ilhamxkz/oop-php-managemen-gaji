<?php
require_once 'koneksi.php';
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistem Manajemen Gaji</title>
    <link rel="stylesheet" href="assets/style.css">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        /* Reset untuk memastikan tidak ada margin/padding default */
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        html,
        body {
            height: 100%;
            overflow-x: hidden;
        }

        body {
            background: #000;

            background-attachment: fixed;
            min-height: 100vh;
        }

        /* Sidebar Custom */
        .sidebar {
            position: fixed;
            top: 0;
            left: -250px;
            width: 250px;
            height: 100vh;
            background: #000;

            transition: left 0.3s ease;
            z-index: 1050;
            overflow-y: auto;
        }

        .sidebar.show {
            left: 0;
        }

        /* Icon default putih */
        .sidebar .nav-link i {
            color: white;
            transition: color 0.3s ease;
        }

        /* Icon saat hover atau active */
        .sidebar .nav-link:hover i,
        .sidebar .nav-link.active i {
            color: #ffffffff;

        }

        .sidebar .nav-link {
            color: rgba(255, 255, 255, 0.8);
            padding: 12px 20px;
            border-radius: 8px;
            margin: 2px 10px;
            transition: all 0.3s ease;
        }

        .sidebar .nav-link:hover,
        .sidebar .nav-link.active {
            background: rgba(223, 223, 223, 0.1);
            text-transform: capitalize;
            color: #bdbdbdff;
            transform: translateX(5px);
        }

        .sidebar-logo {
            padding: 20px;
            text-align: center;
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
            margin-bottom: 20px;
        }

        .sidebar-logo img {
            max-width: 120px;
            border-radius: 50px;
        }

        .overlay {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(255, 255, 255, 0.5);
            z-index: 1040;
            display: none;
        }

        .overlay.show {
            display: block;
        }

        .main-content {
            margin-left: 0;
            min-height: 100vh;
            width: 100%;
            padding-top: 80px;
            color: #ffffffff;
            position: relative;
        }

        /* Perbaikan untuk mobile */
        @media (max-width: 991.98px) {
            .main-content {
                padding-top: 80px;
                min-height: calc(100vh - 0px);
                width: 100%;
                margin: 0;
            }

            body {
                background-attachment: scroll;
                /* Untuk mobile compatibility */
            }
        }

        @media (min-width: 992px) {
            .sidebar {
                left: 0;
            }

            .main-content {
                margin-left: 250px;
                width: calc(100% - 250px);
            }

            .navbar-toggler {
                display: none !important;
            }

            .overlay {
                display: none !important;
            }
        }

        .navbar-custom {
            background: #000;

        }

        .navbar-toggler {
            border: none;
            color: white;
        }

        .navbar-toggler:focus {
            box-shadow: none;
        }

        /* Pastikan container mengisi penuh */
        .container-fluid {
            width: 100%;
            max-width: 100%;
            margin: 0;
            padding-left: 15px;
            padding-right: 15px;
        }

        /* Style untuk tabel agar responsive */
        .table-responsive {
            background: rgba(255, 255, 255, 0.1);
            border-radius: 10px;
            padding: 15px;
            margin-top: 20px;
        }

        /* Perbaikan untuk button dan elemen lainnya */
        .btn {
            margin: 2px;
        }
    </style>

</head>

<body>
    <!-- Navbar untuk mobile -->
    <nav class="navbar navbar-expand-lg navbar-custom fixed-top d-lg-none">
        <div class="container-fluid">
            <button class="navbar-toggler" type="button" id="sidebarToggle">
                <i class="fas fa-bars"></i>
            </button>
            <a class="navbar-brand text-white ms-3" href="#">
                <img src="LogoIS.png" alt="Logo" style="max-height: 30px;" class="me-2">
                Sistem Manajemen Gaji
            </a>
        </div>
    </nav>

    <!-- Overlay Mobile -->
    <div class="overlay" id="overlay"></div>

    <!-- Sidebar -->
    <div class="sidebar border-end" id="sidebar">
        <div class="sidebar-logo">
            <a href="#">
                <img src="LogoIS.png" alt="Logo" class="img-fluid">
            </a>
            <h6 class="text-white mt-2 mb-0">Sistem Manajemen Gaji</h6>
        </div>
        <ul class="nav flex-column">
            <li class="nav-item"><a href="?page=dashboard" class="nav-link" data-page="dashboard"><i class="fas fa-qrcode"></i> Dashboard</a></li>
            <li class="nav-item"><a href="?page=karyawan" class="nav-link" data-page="karyawan"><i class="fas fa-users"></i> Daftar Karyawan</a></li>
            <li class="nav-item"><a href="?page=jabatan" class="nav-link" data-page="jabatan"><i class="fas fa-briefcase"></i> Daftar Jabatan</a></li>
            <li class="nav-item"><a href="?page=rating" class="nav-link" data-page="rating"><i class="fas fa-star"></i> Daftar Rating</a></li>
            <li class="nav-item"><a href="?page=lembur" class="nav-link" data-page="lembur"><i class="fas fa-clock"></i> Tarif Lembur</a></li>
            <li class="nav-item"><a href="?page=gaji" class="nav-link" data-page="gaji"><i class="fas fa-money-bill-wave"></i> Gaji Karyawan</a></li>
        </ul>
    </div>

    <!-- Konten -->
    <div class="main-content bg-black">
        <div class="container-fluid m-0 p-0 text-center">
            <h1 class="mb-2 ">SELAMAT DATANG DI SISTEM MANAJEMEN GAJI</h1>
            <p class="text-center ">Kelola data karyawan, jabatan, rating, lembur, dan gaji dengan mudah.</p>
            <?php include 'router.php'; ?>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const sidebarToggle = document.getElementById('sidebarToggle');
            const sidebar = document.getElementById('sidebar');
            const overlay = document.getElementById('overlay');
            const navLinks = document.querySelectorAll('.sidebar .nav-link');

            // Toggle sidebar
            sidebarToggle?.addEventListener('click', function() {
                sidebar.classList.toggle('show');
                overlay.classList.toggle('show');
                document.body.style.overflow = sidebar.classList.contains('show') ? 'hidden' : '';
            });

            // Close sidebar saat overlay diklik
            overlay.addEventListener('click', function() {
                sidebar.classList.remove('show');
                overlay.classList.remove('show');
                document.body.style.overflow = '';
            });

            // Active link sesuai page
            const currentPage = new URLSearchParams(window.location.search).get('page') || 'dashboard';
            navLinks.forEach(link => {
                const linkPage = link.getAttribute('data-page');
                if (linkPage === currentPage) {
                    link.classList.add('active');
                } else {
                    link.classList.remove('active');
                }
            });
        });
    </script>
</body>

</html>