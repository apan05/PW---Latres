<?php
include 'connect.php';

$message = '';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nama_lengkap = $_POST['nama_lengkap'];
    $username = $_POST['username'];
    $password = $_POST['password'];
    $konfirmasi_password = $_POST['konfirmasi_password'];

    if ($password !== $konfirmasi_password) {
        $message = '<div class="alert alert-danger">Konfirmasi password tidak cocok!</div>';
    } else {
        $sql = "INSERT INTO users (nama_lengkap, username, password) VALUES ('$nama_lengkap', '$username', '$password')";
        $query = mysqli_query($conn, $sql);
        
        if ($query) {
            header("Location: login.php?status=success_register");
            exit();
        } else {
            $message = '<div class="alert alert-danger">Pendaftaran gagal. Username mungkin sudah digunakan.</div>';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Register - Bioskop</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background-color: #f8f9fa; }
        .container { max-width: 900px; margin-top: 50px; }
        .register-box { border: 1px solid #dee2e6; border-radius: 5px; padding: 20px; background-color: #fff; display: flex; box-shadow: 0 4px 8px rgba(0,0,0,.05); }
        .film-img-container { flex: 1; display: flex; justify-content: center; align-items: center; padding-right: 20px; }
        .form-container { flex: 1; }
    </style>
</head>
<body>
    <div class="container">
        <div class="register-box">
            <div class="film-img-container">
                
                <img src="film.jpg" alt="Film Reel" style="max-width: 100%; height: auto;">
            </div>
            <div class="form-container">
                <h2 class="text-center">Register</h2>
                <p class="text-center text-muted">Isi semua data dengan benar</p>
                <?php echo $message; ?>
                <form action="register.php" method="POST">
                    <div class="mb-3">
                        <label for="nama_lengkap" class="form-label">Nama Lengkap</label>
                        <input type="text" class="form-control" id="nama_lengkap" name="nama_lengkap" required>
                    </div>
                    <div class="mb-3">
                        <label for="username" class="form-label">Username</label>
                        <input type="text" class="form-control" id="username" name="username" required>
                    </div>
                    <div class="mb-3">
                        <label for="password" class="form-label">Password</label>
                        <input type="password" class="form-control" id="password" name="password" required>
                    </div>
                    <div class="mb-3">
                        <label for="konfirmasi_password" class="form-label">Konfirmasi Password</label>
                        <input type="password" class="form-control" id="konfirmasi_password" name="konfirmasi_password" required>
                    </div>
                    <div class="d-grid gap-2 d-md-flex justify-content-md-start">
                        <button type="submit" class="btn btn-primary" name="register">Register</button>
                        <a href="login.php" class="btn btn-secondary">Kembali</a>
                    </div>
                </form>
                <p class="mt-3">Sudah punya akun? <a href="login.php">Login di sini</a></p>
            </div>
        </div>
    </div>
</body>
</html>