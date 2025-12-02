<?php
// Lakukan koneksi ke database
$koneksi = mysqli_connect("localhost", "root", "", "new_aici");

// Periksa koneksi
if (mysqli_connect_errno()) {
    echo "Failed to connect to MySQL: " . mysqli_connect_error();
    exit();
}

// Periksa apakah ID tim telah diberikan
if (isset($_GET['id'])) {
    // Tangkap ID tim yang akan diubah
    $id_tim = $_GET['id'];

    // Periksa apakah data yang diperlukan telah diterima dari formulir edit
    if (isset($_POST['id_tim'], $_POST['nama'], $_POST['jabatan'])) {
        // Tangkap data yang diperlukan dari formulir edit
        $id_tim = $_POST['id_tim'];
        $nama = $_POST['nama'];
        $jabatan = $_POST['jabatan'];

        // Periksa apakah ada file gambar yang diunggah
        if (isset($_FILES['foto']) && $_FILES['foto']['error'] === UPLOAD_ERR_OK) {
            $foto_tmp = $_FILES['foto']['tmp_name'];
            $foto_name = $_FILES['foto']['name'];
            $foto_type = $_FILES['foto']['type'];
            $foto_size = $_FILES['foto']['size'];

            // Tentukan lokasi penyimpanan file foto
            $upload_dir = "../assets/images/";
            $target_file = $upload_dir . basename($foto_name);

            // Pindahkan file foto ke lokasi yang ditentukan
            if (move_uploaded_file($foto_tmp, $target_file)) {
                // Query untuk mengedit data tim, termasuk foto baru jika diunggah
                $query = "UPDATE tim SET nama = '$nama', jabatan = '$jabatan', foto = '$foto_name' WHERE id_tim = '$id_tim'";
            } else {
                echo "Failed to upload file.";
                exit();
            }
        } else {
            // Jika tidak ada file foto yang diunggah, hanya perbarui data nama dan jabatan
            $query = "UPDATE tim SET nama = '$nama', jabatan = '$jabatan' WHERE id_tim = '$id_tim'";
        }

        // Eksekusi query untuk mengedit data tim
        if (mysqli_query($koneksi, $query)) {
            // Redirect kembali ke halaman admin-tim.php setelah pengeditan berhasil
            header("Location: admin-tim.php");
            exit();
        } else {
            echo "Error: " . $query . "<br>" . mysqli_error($koneksi);
        }
    } else {
        // Query untuk mengambil data tim berdasarkan ID
        $query = "SELECT * FROM tim WHERE id_tim = '$id_tim'";

        // Eksekusi query
        $result = mysqli_query($koneksi, $query);

        // Periksa apakah data tim ditemukan
        if (mysqli_num_rows($result) == 1) {
            $row = mysqli_fetch_assoc($result);
            $nama = $row['nama'];
            $jabatan = $row['jabatan'];
            $foto = $row['foto'];
        } else {
            echo "Data tim tidak ditemukan.";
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
    <title>Edit Data Tim</title>
    <!-- Bootstrap CSS -->
    <link href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <div class="container mt-5">
        <h2 class="text-center mb-4">Edit Data Tim</h2>
        <!-- Form edit data tim -->
        <form action="edit-tim.php?id=<?php echo $id_tim; ?>" method="POST" enctype="multipart/form-data">
            <input type="hidden" name="id_tim" value="<?php echo $id_tim; ?>">
            <div class="form-group">
                <label for="nama">Nama:</label>
                <input type="text" class="form-control" id="nama" name="nama" value="<?php echo $nama; ?>" required>
            </div>
            <div class="form-group">
                <label for="jabatan">Jabatan:</label>
                <input type="text" class="form-control" id="jabatan" name="jabatan" value="<?php echo $jabatan; ?>" required>
            </div>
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
