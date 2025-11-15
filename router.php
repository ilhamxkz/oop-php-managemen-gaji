<?php

$page = isset($_GET['page']) ? $_GET['page'] : 'dashboard';


switch ($page) {
    case 'dashboard':
        include 'menu/dashboard.php';
        break;
    case 'karyawan':
        include 'menu/karyawan/index.php';
        break;
    case 'tambah_karyawan':
        include 'menu/karyawan/tambah.php';
        break;
    case 'detail_karyawan':
        include 'menu/karyawan/detail.php';
        break;
    case 'edit_karyawan':
        include 'menu/karyawan/edit.php';
        break;

    case 'jabatan':
        include 'menu/jabatan/index.php';
        break;
    case 'tambah_jabatan':
        include 'menu/jabatan/tambah.php';
        break;
    case 'detail_jabatan':
        include 'menu/jabatan/detail.php';
        break;
    case 'edit_jabatan':
        include 'menu/jabatan/edit.php';
        break;

    case 'rating':
        include 'menu/rating/index.php';
        break;
    case 'tambah_rating':
        include 'menu/rating/tambah.php';
        break;
    case 'detail_rating':
        include 'menu/rating/detail.php';
        break;
    case 'edit_rating':
        include 'menu/rating/edit.php';
        break;

    case 'lembur':
        include 'menu/lembur/index.php';
        break;
    case 'tambah_lembur':
        include 'menu/lembur/tambah.php';
        break;
    case 'detail_lembur':
        include 'menu/lembur/detail.php';
        break;
    case 'edit_lembur':
        include 'menu/lembur/edit.php';
        break;

        
    case 'gaji':
        include 'menu/gaji/index.php';
        break;
    case 'hitung_gaji':
        include 'menu/gaji/hitung.php';
        break;
    case 'detail_gaji':
        include 'menu/gaji/detail.php';
        break;
    case 'edit_gaji':
        include 'menu/gaji/edit.php';
        break;



    default:
        echo "<h3 class='text-center text-danger'>Halaman tidak ditemukan!</h3>";
        break;
}
