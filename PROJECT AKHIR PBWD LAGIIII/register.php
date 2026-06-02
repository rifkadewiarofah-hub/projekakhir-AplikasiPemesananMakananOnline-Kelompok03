<?php
require_once 'koneksi.php';

$pesan = "";

if (isset($_POST['daftar'])) {

    $nama = trim($_POST['nama']);
    $username = trim($_POST['username']);
    $password = trim($_POST['password']);

    if (empty($nama) || empty($username) || empty($password)) {

        $pesan = "<div class='alert alert-danger'>Semua field wajib diisi!</div>";

    } elseif (strlen($nama) < 3) {

        $pesan = "<div class='alert alert-danger'>Nama minimal 3 karakter!</div>";

    } elseif (strlen($username) < 3) {

        $pesan = "<div class='alert alert-danger'>Username minimal 3 karakter!</div>";

    } elseif (strlen($password) < 5) {

        $pesan = "<div class='alert alert-danger'>Password minimal 5 karakter!</div>";

    } else {

        $cek = $conn->prepare("SELECT id FROM users WHERE username = ?");
        $cek->bind_param("s", $username);
        $cek->execute();
        $hasil = $cek->get_result();

        if ($hasil->num_rows > 0) {

            $pesan = "<div class='alert alert-danger'>Username sudah digunakan!</div>";

        } else {

            $password_hash = md5($password);
            $role = "user";

            $stmt = $conn->prepare("
                INSERT INTO users
                (
                    nama,
                    username,
                    password,
                    role
                )
                VALUES
                (
                    ?, ?, ?, ?
                )
            ");

            $stmt->bind_param(
                "ssss",
                $nama,
                $username,
                $password_hash,
                $role
            );

            if ($stmt->execute()) {

                $pesan = "
                <div class='alert alert-success'>
                    Registrasi berhasil!
                    <a href='login.php'>Login sekarang</a>
                </div>";

            } else {

                $pesan = "<div class='alert alert-danger'>Registrasi gagal!</div>";
            }

            $stmt->close();
        }

        $cek->close();
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Registrasi Restoran</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

<style>

body{
    min-height:100vh;
    background:linear-gradient(135deg,#ff9966,#ff5e62);
}

.register-card{
    width:400px;
    border:none;
    border-radius:20px;
}

.password-wrapper{
    position:relative;
}

.password-wrapper button{
    position:absolute;
    right:10px;
    top:50%;
    transform:translateY(-50%);
    border:none;
    background:none;
    font-size:18px;
}

</style>
</head>

<body class="d-flex justify-content-center align-items-center">

<div class="card register-card p-4 shadow-lg">

    <h2 class="text-center mb-4">
        🍔 Daftar Akun
    </h2>

    <?= $pesan; ?>

    <form method="POST">

        <div class="mb-3">
            <label class="form-label">Nama Lengkap</label>
            <input
                type="text"
                name="nama"
                class="form-control"
                minlength="3"
                maxlength="100"
                required>
        </div>

        <div class="mb-3">
            <label class="form-label">Username</label>
            <input
                type="text"
                name="username"
                class="form-control"
                minlength="3"
                maxlength="50"
                autocomplete="off"
                required>
        </div>

        <div class="mb-3">

            <label class="form-label">Password</label>

            <div class="password-wrapper">

                <input
                    type="password"
                    name="password"
                    id="password"
                    class="form-control"
                    minlength="5"
                    required>

                <button type="button" onclick="togglePassword()">
                    👁
                </button>

            </div>

        </div>

        <button
            type="submit"
            name="daftar"
            class="btn btn-success w-100">
            Daftar
        </button>

    </form>

    <div class="mt-3 text-center">
        Sudah punya akun?
        <a href="login.php">Login</a>
    </div>

</div>

<script>

function togglePassword(){

    const password = document.getElementById("password");

    if(password.type === "password"){
        password.type = "text";
    }else{
        password.type = "password";
    }

}

</script>

</body>
</html>