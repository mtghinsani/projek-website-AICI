<?php
$koneksi = mysqli_connect("localhost", "root", "", "new_aici");

if (mysqli_connect_errno()) {
    echo "Failed to connect to MySQL: " . mysqli_connect_error();
    exit();
}

if (isset($_GET['id'])) {
    $id_artikel = $_GET['id'];

    $query = "DELETE FROM artikel WHERE id_artikel = '$id_artikel'";

    if (mysqli_query($koneksi, $query)) {
        header("Location: admin-artikel.php");
        exit();
    } else {
        echo "Error: " . $query . "<br>" . mysqli_error($koneksi);
    }
}

mysqli_close($koneksi);
?>