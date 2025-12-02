<?php
// Lakukan koneksi ke database
$koneksi = mysqli_connect("localhost", "root", "", "new_aici");

// Periksa koneksi
if (mysqli_connect_errno()) {
    echo "Failed to connect to MySQL: " . mysqli_connect_error();
    exit();
}

// Periksa apakah ID artikel telah diberikan
if (isset($_GET['id'])) {
    // Tangkap ID artikel yang akan diubah
    $id_artikel = $_GET['id'];

    // Periksa apakah data yang diperlukan telah diterima dari formulir edit
    if (isset($_POST['id_artikel'], $_POST['foto'], $_POST['judul'], $_POST['deskripsi'], $_POST['ulasan'], $_POST['tgl'])) {
        // Tangkap data yang diperlukan dari formulir edit
        $id_artikel = $_POST['id_artikel'];
        $foto = $_POST['foto'];
        $judul = $_POST['judul'];
        $deskripsi = $_POST['deskripsi'];
        $ulasan = $_POST['ulasan'];
        $tgl = $_POST['tgl'];
        
        // Jika tidak ada file foto yang diunggah, hanya perbarui data foto dan judul
            $query = "UPDATE artikel SET foto = '$foto', judul = '$judul', deskripsi = '$deskripsi', ulasan = '$ulasan', tgl = '$tgl' WHERE id_artikel = '$id_artikel'";

        // Eksekusi query untuk mengedit data artikel
        if (mysqli_query($koneksi, $query)) {
            // Redirect kembali ke halaman admin-artikel.php setelah pengeditan berhasil
            header("Location: admin-artikel.php");
            exit();
        } else {
            echo "Error: " . $query . "<br>" . mysqli_error($koneksi);
        }
    } else {
        // Query untuk mengambil data artikel berdasarkan ID
        $query = "SELECT * FROM artikel WHERE id_artikel = '$id_artikel'";

        // Eksekusi query
        $result = mysqli_query($koneksi, $query);

        // Periksa apakah data artikel ditemukan
        if (mysqli_num_rows($result) == 1) {
            $row = mysqli_fetch_assoc($result);
            $foto = $row['foto'];
            $judul = $row['judul'];
            $deskripsi = $row['deskripsi'];
            $ulasan = $row['ulasan'];
            $tgl = $row['tgl'];
        } else {
            echo "Data artikel tidak ditemukan.";
            exit();
        }
    }
}

// Tutup koneksi
mysqli_close($koneksi);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Data artikel</title>
    <!-- Bootstrap CSS -->
    <link href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <div class="container mt-5">
        <h2 class="text-center mb-4">Edit Data artikel</h2>
        <!-- Form edit data artikel -->
        <form action="edit-artikel.php?id=<?php echo $id_artikel; ?>" method="POST">
            <input type="hidden" name="id_artikel" value="<?php echo $id_artikel; ?>">
            <div class="form-group">
                <label for="foto">Foto:</label>
                <br>
                <img src="assets/<?php echo $foto; ?>" alt="Foto" width="100">
                <input type="file" class="form-control-file mt-2" id="foto" name="foto">
            </div>
            <div class="form-group">
                <label for="judul">Judul:</label>
                <input type="text" class="form-control" id="judul" name="judul" value="<?php echo $judul; ?>" required>
            </div>
            <div class="form-group">
                <label for="deskripsi">Deskripsi:</label>
                <textarea class="form-control" name="deskripsi" id="deskripsi"><?php echo $deskripsi; ?></textarea>
            </div>
            <div class="form-group">
                <label for="ulasan">Ulasan:</label>
                <textarea class="form-control" name="ulasan" id="ulasan"><?php echo $ulasan; ?></textarea>
            </div>
            <div class="form-group">
                <label for="tgl">Tgl:</label>
                <input type="date" class="form-control" id="tgl" name="tgl" value="<?php echo $tgl; ?>" required>
            </div>
            <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
        </form>
    </div>

    <!-- Bootstrap JS (optional) -->
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
</body>
</html>
