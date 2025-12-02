<?php
// Lakukan koneksi ke database
$koneksi = mysqli_connect("localhost", "root", "", "new_aici");

// Periksa koneksi
if (mysqli_connect_errno()) {
    echo "Failed to connect to MySQL: " . mysqli_connect_error();
    exit();
}

// Periksa apakah ID mitra telah diberikan
if (isset($_GET['id'])) {
    // Tangkap ID tim yang akan diubah
    $id_mitra = $_GET['id'];

    // Periksa apakah data yang diperlukan telah diterima dari formulir edit
    if (isset($_POST['id_mitra'], $_POST['foto'])) {
        // Tangkap data yang diperlukan dari formulir edit
        $id_mitra = $_POST['id_mitra'];
        $foto = $_POST['foto'];

            // Jika tidak ada file foto yang diunggah, hanya perbarui data foto dan jabatan
            $query = "UPDATE mitra SET foto = '$foto' WHERE id_mitra = '$id_mitra'";


        // Eksekusi query untuk mengedit data mitra
        if (mysqli_query($koneksi, $query)) {
            // Redirect kembali ke halaman admin-mitra.php setelah pengeditan berhasil
            header("Location: admin-mitra.php");
            exit();
        } else {
            echo "Error: " . $query . "<br>" . mysqli_error($koneksi);
        }
    } else {
        // Query untuk mengambil data mitra berdasarkan ID
        $query = "SELECT * FROM mitra WHERE id_mitra = '$id_mitra'";

        // Eksekusi query
        $result = mysqli_query($koneksi, $query);

        // Periksa apakah data mitra ditemukan
        if (mysqli_num_rows($result) == 1) {
            $row = mysqli_fetch_assoc($result);
            $foto = $row['foto'];
        } else {
            echo "Data mitra tidak ditemukan.";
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
    <title>Edit Data mitra</title>
    <!-- Bootstrap CSS -->
    <link href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <div class="container mt-5">
        <h2 class="text-center mb-4">Edit Data mitra</h2>
        <!-- Form edit data mitra -->
        <form action="edit-mitra.php?id=<?php echo $id_mitra; ?>" method="POST">
            <input type="hidden" name="id_mitra" value="<?php echo $id_mitra; ?>">
            <div class="form-group">
                <label for="foto">Foto:</label>
                <br>
                <img src="../assets/images/<?php echo $foto; ?>" alt="Foto" width="100">
                <input type="file" class="form-control-file mt-2" id="foto" name="foto">
            </div>
            <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
        </form>
    </div>

    <!-- Bootstrap JS (optional) -->
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
</body>
</html>
