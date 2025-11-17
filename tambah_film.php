<?php
include 'connect.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$message = '';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $judul_film = $_POST['judul_film'];
    $sutradara = $_POST['sutradara'];
    $harga_tiket = $_POST['harga_tiket'];

    if (!is_numeric($harga_tiket) || $harga_tiket <= 0) {
        $message = '<div class="alert alert-danger">Harga tiket harus berupa angka positif.</div>';
    } else {
        $sql = "INSERT INTO film (judul_film, sutradara, harga_tiket) VALUES ('$judul_film', '$sutradara', '$harga_tiket')";
        $query = mysqli_query($conn, $sql);
        
        if ($query) {
            header("Location: index.php?status=added");
            exit();
        } else {
            $message = '<div class="alert alert-danger">Gagal menambahkan film.</div>';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Tambah Film Baru</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        .header-bar { background-color: #212529; color: white; padding: 15px; margin-bottom: 20px; }
    </style>
</head>
<body>
    <div class="header-bar">
        <div class="container">
            <h3>Tambah Film Baru</h3>
            <p>Isi form untuk menambahkan film</p>
        </div>
    </div>
    
    <div class="container">
        <?php echo $message; ?>
        <form action="tambah_film.php" method="POST">
            <div class="card mb-3">
                <div class="card-body">
                    <div class="mb-3">
                        <label for="judul_film" class="form-label">Judul Film</label>
                        <input type="text" class="form-control" id="judul_film" name="judul_film" required>
                    </div>
                    <div class="mb-3">
                        <label for="sutradara" class="form-label">Sutradara</label>
                        <input type="text" class="form-control" id="sutradara" name="sutradara" required>
                    </div>
                    <div class="mb-3">
                        <label for="harga_tiket" class="form-label">Harga Tiket (Rp)</label>
                        <input type="number" class="form-control" id="harga_tiket" name="harga_tiket" required min="1">
                    </div>
                    <button type="submit" class="btn btn-success" name="simpan">Simpan</button>
                    <a href="index.php" class="btn btn-secondary">Kembali</a>
                </div>
            </div>
        </form>
    </div>
</body>
</html>