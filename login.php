<?php
include 'connect.php';

$message = 'Belum login'; 

if (isset($_GET['status']) && $_GET['status'] == 'success_register') {
    $message = 'Pendaftaran berhasil! Silakan Login.';
}

if (isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit();
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = $_POST['username'];
    $password = $_POST['password'];

    $sql = "SELECT id_user, nama_lengkap, password FROM users WHERE username = '$username' AND password = '$password'";
    $query = mysqli_query($conn, $sql);

    if (mysqli_num_rows($query) === 1) {
        $row = mysqli_fetch_assoc($query);

        $_SESSION['user_id'] = $row['id_user'];
        $_SESSION['username'] = $username;
        $_SESSION['nama_lengkap'] = $row['nama_lengkap'];
        
        header("Location: index.php");
        exit();
    } else {
        $message = 'Login gagal: Kredensial salah'; 
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Login - Bioskop</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background-color: #f8f9fa; }
        .container { max-width: 900px; margin-top: 50px; }
        .login-box { border: 1px solid #dee2e6; border-radius: 5px; padding: 20px; background-color: #fff; display: flex; box-shadow: 0 4px 8px rgba(0,0,0,.05); }
        .film-img-container { flex: 1; display: flex; justify-content: center; align-items: center; padding-right: 20px; }
        .form-container { flex: 1; }
    </style>
</head>
<body>
    <div class="container">
        <div class="login-box">
            <div class="film-img-container">
                
                <img src="film.jpg" alt="Film Reel" style="max-width: 100%; height: auto;">
            </div>
            <div class="form-container">
                <h2 class="text-center">Login</h2>
                <p class="text-center text-muted">Masukkan username dan password</p>
                <?php 
                if ($message !== 'Belum login' && $message !== 'Pendaftaran berhasil! Silakan Login.') {
                    echo '<div class="alert alert-danger">' . htmlspecialchars($message) . '</div>';
                } else if ($message === 'Pendaftaran berhasil! Silakan Login.') {
                     echo '<div class="alert alert-success">' . htmlspecialchars($message) . '</div>';
                }
                ?>
                <form action="login.php" method="POST">
                    <div class="mb-3">
                        <label for="username" class="form-label">Username</label>
                        <input type="text" class="form-control" id="username" name="username" required>
                    </div>
                    <div class="mb-3">
                        <label for="password" class="form-label">Password</label>
                        <input type="password" class="form-control" id="password" name="password" required>
                    </div>
                    <button type="submit" class="btn btn-primary" name="login">Login</button>
                </form>
                <p class="mt-3">Belum punya akun? <a href="register.php">Daftar di sini</a>.</p>
                <p class="text-muted">Default: admin/admin</p>
            </div>
        </div>
    </div>
</body>
</html>