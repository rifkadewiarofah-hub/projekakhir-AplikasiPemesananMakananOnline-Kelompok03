<?php

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (!isset($_SESSION['id'])) {
    header("Location: ../login.php");
    exit;
}

function wajib_admin()
{
    if (
        !isset($_SESSION['role']) ||
        $_SESSION['role'] !== 'admin'
    ) {
        die("
            <div style='
                max-width:500px;
                margin:50px auto;
                padding:20px;
                border:1px solid #dc3545;
                background:#f8d7da;
                color:#842029;
                border-radius:10px;
                text-align:center;
                font-family:Arial;
            '>
                <h3>Akses Ditolak!</h3>
                <p>Halaman ini hanya dapat diakses oleh Admin.</p>
                <a href='../index.php'
                   style='
                   display:inline-block;
                   padding:10px 20px;
                   background:#0d6efd;
                   color:white;
                   text-decoration:none;
                   border-radius:5px;'>
                   Kembali
                </a>
            </div>
        ");
        exit;
    }
}

function wajib_user()
{
    if (
        !isset($_SESSION['role']) ||
        $_SESSION['role'] !== 'user'
    ) {
        die("
            <div style='
                max-width:500px;
                margin:50px auto;
                padding:20px;
                border:1px solid #dc3545;
                background:#f8d7da;
                color:#842029;
                border-radius:10px;
                text-align:center;
                font-family:Arial;
            '>
                <h3>Akses Ditolak!</h3>
                <p>Halaman ini hanya dapat diakses oleh User.</p>
                <a href='../index.php'
                   style='
                   display:inline-block;
                   padding:10px 20px;
                   background:#0d6efd;
                   color:white;
                   text-decoration:none;
                   border-radius:5px;'>
                   Kembali
                </a>
            </div>
        ");
        exit;
    }
}
?>