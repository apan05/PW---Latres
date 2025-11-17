<?php
include 'connect.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$message = '';
$film_data = ['id_film' => '', 'judul_film' => '', 'sutradara' => '', 'harga_tiket' => ''];


if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $id_film = $_POST['id_film'];
    $judul_film = $_POST['judul_film'];
    $sutradara = $_POST['sutradara'];
    $harga_tiket = $_POST['harga_tiket'];

    if (!is_numeric($harga_tiket) || $harga_tiket <= 0) {
        $message = '<div class="alert alert-danger">Harga tiket harus berupa angka positif.</div>';
    } else {
        $sql_update = "UPDATE film SET judul_film = '$judul_film', sutradara = '$sutradara', harga_tiket = '$harga_tiket' WHERE id_film = '$id_film'";
        $query_update = mysqli_query($conn, $sql_update);
        
        if ($query_update) {
            header("Location: index.php?status=updated");
            exit();
        } else {
            $message = '<div class="alert alert-danger">Gagal memperbarui film.</div>';
        }
    }
}

$id_film_to_fetch = isset($_GET['id']) ? $_GET['id'] : (isset($_POST['id_film']) ? $_POST['id_film'] : null);

if ($id_film_to_fetch) {
    $sql_fetch = "SELECT id_film, judul_film, sutradara, harga_tiket FROM film WHERE id_film = '$id_film_to_fetch'";
    $result_fetch = mysqli_query($conn, $sql_fetch);

    if (mysqli_num_rows($result_fetch) === 1) {
        $film_data = mysqli_fetch_assoc($result_fetch);
    } else {
        header("Location: index.php?status=not_found");
        exit();
    }
} else {
    header("Location: index.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Edit Film</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        .header-bar { background-color: #212529; color: white; padding: 15px; margin-bottom: 20px; }
    </style>
</head>
<body>
    <div class="header-bar">
        <div class="container">
            <h3>Edit Film</h3>
            <p>Perbarui informasi film</p>
        </div>
    </div>
    
    <div class="container">
        <?php echo $message; ?>
        <form action="edit_film.php" method="POST">
            <input type="hidden" name="id_film" value="<?php echo htmlspecialchars($film_data['id_film']); ?>">
            <div class="card mb-3">
                <div class="card-body">
                    <div class="mb-3">
                        <label for="id_film_display" class="form-label">ID Film</label>
                        <input type="text" class="form-control" id="id_film_display" value="<?php echo htmlspecialchars($film_data['id_film']); ?>" readonly>
                    </div>
                    <div class="mb-3">
                        <label for="judul_film" class="form-label">Judul Film</label>
                        <input type="text" class="form-control" id="judul_film" name="judul_film" required value="<?php echo htmlspecialchars($film_data['judul_film']); ?>">
                    </div>
                    <div class="mb-3">
                        <label for="sutradara" class="form-label">Sutradara</label>
                        <input type="text" class="form-control" id="sutradara" name="sutradara" required value="<?php echo htmlspecialchars($film_data['sutradara']); ?>">
                    </div>
                    <div class="mb-3">
                        <label for="harga_tiket" class="form-label">Harga Tiket (Rp)</label>
                        <input type="number" class="form-control" id="harga_tiket" name="harga_tiket" required min="1" value="<?php echo htmlspecialchars($film_data['harga_tiket']); ?>">
                    </div>
                    <button type="submit" class="btn btn-success" name="perbarui">Perbarui</button>
                    <a href="index.php" class="btn btn-secondary">Kembali</a>
                </div>
            </div>
        </form>
    </div>
</body>
</html>