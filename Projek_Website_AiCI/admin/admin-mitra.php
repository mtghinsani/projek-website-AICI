<?php 
require '../backend/function.php';
if (isset($_POST["submit"])){
    if(tambah_mitra($_POST) > 0 ) {
        echo "
            <script>
                alert('data berhasil ditmbahkan!');
                document.location.href = 'admin-mitra.php';
            </script>
        ";
    } else {
        echo "
            <script>
                alert('data gagal ditmbahkan!');
                document.location.href = 'admin-mitra.php';
            </script>
        ";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Mitra</title>
    <!-- Bootstrap CSS -->
    <link href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <div class="container mt-5">
    <form action="" method="post">
        <table>
            <tr>
                <td>Foto</td>
                <td>:</td>
                <td><input type="file" name="foto" id="foto" required></td>
            </tr>
            <tr><td colspan="3"><button type="submit" name="submit">Submit</button></td></tr>
        </table>
    </form>
        <!-- data tim -->
        <h2 class="text-center mb-4">Admin Mitra</h2>
        <div class="table-responsive">
            <table class="table table-striped">
                <thead>
                    <tr>
                        <th>ID Mitra</th>
                        <th>Foto Mitra</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    // Lakukan koneksi ke database
                    $koneksi = mysqli_connect("localhost", "root", "", "new_aici");

                    // Periksa koneksi
                    if (mysqli_connect_errno()) {
                        echo "Failed to connect to MySQL: " . mysqli_connect_error();
                        exit();
                    }

                    // Query untuk mengambil data dari tabel mitra
                    $query = "SELECT id_mitra, foto FROM mitra";

                    // Eksekusi query
                    $result = mysqli_query($koneksi, $query);

                    // Loop untuk menampilkan data
                    while ($row = mysqli_fetch_assoc($result)) {
                        echo "<tr>";
                        echo "<td>" . $row['id_mitra'] . "</td>";
                        echo "<td><img src='assets/" . $row['foto'] . "' alt='Foto' width='100'></td>";
                        echo "<td><a href='edit-mitra.php?id=" . $row['id_mitra'] . "' class='btn btn-primary btn-sm'>Ubah</a> <a href='hapus-mitra.php?id=" . $row['id_mitra'] . "' class='btn btn-danger btn-sm'>Hapus</a></td>";
                        echo "</tr>"; 
                    }

                    // Tutup koneksi
                    mysqli_close($koneksi);
                    ?>
                </tbody>
            </table>
        </div>
    </div>

    <!-- Bootstrap JS (optional) -->
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
</body>
</html>