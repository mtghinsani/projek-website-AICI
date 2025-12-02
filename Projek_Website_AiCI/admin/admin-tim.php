<?php 
require '../backend/function.php';
if (isset($_POST["submit"])){
    if(tambah_tim($_POST) > 0 ) {
        echo "
            <script>
                alert('data berhasil ditmbahkan!');
                document.location.href = 'admin-tim.php';
            </script>
        ";
    } else {
        echo "
            <script>
                alert('data gagal ditmbahkan!');
                document.location.href = 'admin-tim.php';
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
    <title>Admin Tim</title>
    <!-- Bootstrap CSS -->
    <link href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <div class="container mt-5">
    <form action="" method="post">
        <table>
            <tr>
                <td>Nama</td>
                <td>:</td>
                <td><input type="text" name="nama" required></td>
            </tr>
            <tr>
                <td>Jabatan</td>
                <td>:</td>
                <td><input type="text" name="jabatan" required></td>
            </tr>
            <tr>
                <td>Image</td>
                <td>:</td>
                <td><input type="file" name="image" required></td>
            </tr>
            <tr><td colspan="3"><button type="submit" name="submit">Submit</button></td></tr>
        </table>
    </form>
        <!-- data tim -->
        <h2 class="text-center mb-4">Admin Tim</h2>
        <div class="table-responsive">
            <table class="table table-striped">
                <thead>
                    <tr>
                        <th>ID Tim</th>
                        <th>Nama</th>
                        <th>Jabatan</th>
                        <th>Foto</th>
                        <th>Aksi</th>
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

                    // Query untuk mengambil data dari tabel tim
                    $query = "SELECT id_tim, nama, jabatan, image FROM tim";

                    // Eksekusi query
                    $result = mysqli_query($koneksi, $query);

                    // Loop untuk menampilkan data
                    while ($row = mysqli_fetch_assoc($result)) {
                        echo "<tr>";
                        echo "<td>" . $row['id_tim'] . "</td>";
                        echo "<td>" . $row['nama'] . "</td>";
                        echo "<td>" . $row['jabatan'] . "</td>";
                        echo "<td><img src='assets/".$row['image'] . "' alt='Foto' width='100'></td>";
                        echo "<td><a href='edit-tim.php?id=" . $row['id_tim'] . "' class='btn btn-primary btn-sm'>Ubah</a> 
                        <a href='hapus-tim.php?id=" . $row['id_tim'] . "' class='btn btn-danger btn-sm'>Hapus</a></td>";
                        echo "</tr>"; 
                    }
                    ?>
                </tbody>
            </table>
        </div>
    </div>

    <!-- Bootstrap JS (optional) -->
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
</body>
</html>
