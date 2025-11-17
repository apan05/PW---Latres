<?php
include 'connect.php';

// Pastikan user sudah login
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$nama_lengkap = $_SESSION['nama_lengkap'];

// Proses Hapus Film (SANGAT SEDERHANA)
if (isset($_GET['action']) && $_GET['action'] == 'delete' && isset($_GET['id'])) {
    $id_film = $_GET['id'];
    $sql_delete = "DELETE FROM film WHERE id_film = '$id_film'";
    $query_delete = mysqli_query($conn, $sql_delete);
    
    if ($query_delete) {
        header("Location: index.php?status=deleted");
        exit();
    } else {
        $delete_message = '<div class="alert alert-danger">Gagal menghapus film.</div>';
    }
}

// Ambil data film
$sql_film = "SELECT id_film, judul_film, sutradara, harga_tiket FROM film ORDER BY id_film ASC";
$result_film = mysqli_query($conn, $sql_film);

// Hitung total harga tiket
$sql_total = "SELECT SUM(harga_tiket) AS total_harga FROM film";
$result_total = mysqli_query($conn, $sql_total);
$row_total = mysqli_fetch_assoc($result_total);
$total_harga = $row_total['total_harga'] ? $row_total['total_harga'] : 0;
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Manajemen Film Bioskop</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        .header-bar { background-color: #212529; color: white; padding: 15px; margin-bottom: 20px; }
        .welcome-text { display: inline-block; margin-right: 15px; }
        .logout-link { color: #dc3545; text-decoration: none; }
        .logout-link:hover { text-decoration: underline; }
    </style>
</head>
<body>
    <div class="header-bar">
        <div class="container">
            <h3>Manajemen Film Bioskop</h3>
            <span class="welcome-text">Selamat datang, <?php echo htmlspecialchars($nama_lengkap); ?> |</span> 
            <a href="logout.php" class="logout-link">Logout</a>
        </div>
    </div>
    
    <div class="container">
        <?php 
        if (isset($delete_message)) { echo $delete_message; }
        if (isset($_GET['status'])) {
            $status_message = '';
            if ($_GET['status'] == 'added') $status_message = 'Film berhasil ditambahkan!';
            if ($_GET['status'] == 'updated') $status_message = 'Film berhasil diperbarui!';
            if ($_GET['status'] == 'deleted') $status_message = 'Film berhasil dihapus!';
            if ($status_message) echo '<div class="alert alert-success">' . $status_message . '</div>';
        }
        ?>

        <a href="tambah_film.php" class="btn btn-success mb-3">Tambah Film</a>

        <table class="table table-bordered table-striped">
            <thead class="table-dark">
                <tr>
                    <th>ID Film</th>
                    <th>Judul Film</th>
                    <th>Sutradara</th>
                    <th>Harga Tiket</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php 
                if (mysqli_num_rows($result_film) > 0) {
                    while($row = mysqli_fetch_assoc($result_film)) {
                        echo "<tr>";
                        echo "<td>" . htmlspecialchars($row['id_film']) . "</td>"; 
                        echo "<td>" . htmlspecialchars($row['judul_film']) . "</td>"; 
                        echo "<td>" . htmlspecialchars($row['sutradara']) . "</td>"; 
                        echo "<td>Rp " . number_format($row['harga_tiket'], 0, ',', '.') . "</td>"; 
                        echo "<td><a href='edit_film.php?id=" . $row['id_film'] . "'>Edit</a> | <a href='index.php?action=delete&id=" . $row['id_film'] . "' onclick=\"return confirm('Anda yakin ingin menghapus film ini?');\">Hapus</a></td>"; 
                        echo "</tr>";
                    }
                } else {
                    echo "<tr><td colspan='5' class='text-center'>Tidak ada data film.</td></tr>";
                }
                ?>
                <tr class="table-secondary">
                    <td colspan="3" class="text-end">Total Harga Tiket</td> 
                    <td colspan="2">Rp <?php echo number_format($total_harga, 0, ',', '.'); ?></td>
                </tr>
            </tbody>
        </table>
    </div>
</body>
</html>