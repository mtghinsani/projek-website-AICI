<?php
$koneksi = mysqli_connect("localhost", "root", "", "new_aici");

if (mysqli_connect_errno()) {
    echo "Failed to connect to MySQL: " . mysqli_connect_error();
    exit();
}

if (isset($_GET['id'])) {
    $id_mitra = $_GET['id'];

    $query = "DELETE FROM mitra WHERE id_mitra = '$id_mitra'";

    if (mysqli_query($koneksi, $query)) {
        header("Location: admin-mitra.php");
        exit();
    } else {
        echo "Error: " . $query . "<br>" . mysqli_error($koneksi);
    }
}

mysqli_close($koneksi);
?>