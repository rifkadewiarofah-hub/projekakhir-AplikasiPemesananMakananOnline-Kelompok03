<?php
session_start();
require_once 'koneksi.php';

$error = '';

if(isset($_POST['login'])) {
    $username = trim($_POST['username'] ?? '');
    $password = trim($_POST['password'] ?? '');

    if(empty($username) || empty($password)){
        $error = "Semua field wajib diisi!";
    } else {
        $stmt = $conn->prepare("SELECT * FROM users WHERE username=? LIMIT 1");
        $stmt->bind_param("s", $username);
        $stmt->execute();
        $result = $stmt->get_result();

        if($result->num_rows > 0){
            $data = $result->fetch_assoc();

            if(md5($password) == $data['PASSWORD']){
                session_regenerate_id(true);
                $_SESSION['id']   = $data['id'];
                $_SESSION['nama'] = $data['nama'];
                $_SESSION['role'] = $data['ROLE'];

                if($data['ROLE'] == 'admin'){
                    header("Location: admin/dashboard.php");
                } else {
                    header("Location: user/dashboard.php");
                }
                exit;
            } else {
                $error = "Password salah!";
            }
        } else {
            $error = "Username tidak ditemukan!";
        }
        $stmt->close();
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Login Restoran</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

<style>
body{
    background: linear-gradient(135deg,#ff9966,#ff5e62);
    min-height:100vh;
}

.login-card{
    width:380px;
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
}
</style>
</head>

<body class="d-flex justify-content-center align-items-center">

<div class="card login-card shadow-lg p-4">

    <h2 class="text-center mb-3">🍽 Login Restoran</h2>

    <?php if(!empty($error)): ?>
        <div class="alert alert-danger">
            <?= $error ?>
        </div>
    <?php endif; ?>

    <form method="POST">

        <div class="mb-3">
            <label class="form-label">Username</label>
            <input
                type="text"
                name="username"
                class="form-control"
                required
                minlength="3"
                maxlength="50"
                autocomplete="off">
        </div>

        <div class="mb-3">
            <label class="form-label">Password</label>

            <div class="password-wrapper">

                <input
                    type="password"
                    name="password"
                    id="password"
                    class="form-control"
                    required
                    minlength="5">

                <button type="button" onclick="togglePassword()">
                    👁
                </button>

            </div>
        </div>

        <button type="submit" name="login" class="btn btn-success w-100">
            Login
        </button>

    </form>

    <div class="text-center mt-3">
        Belum punya akun?
        <a href="register.php">Daftar</a>
    </div>

</div>

<script>
function togglePassword(){

    const pass = document.getElementById('password');

    if(pass.type === 'password'){
        pass.type = 'text';
    }else{
        pass.type = 'password';
    }

}
</script>

</body>
</html>