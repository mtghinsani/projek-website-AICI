<?php

$conn = mysqli_connect("localhost","root","","new_aici");

function query($query){
    global $conn;
    $result = mysqli_query($conn,$query);
    $rows = [];
    while($row = mysqli_fetch_assoc($result)){
        $rows [] = $row;
    }
    return $rows;
}

function tambah_tim($data){
    global $conn;
    
    $nama =htmlspecialchars($data["nama"]);
    $jabatan =htmlspecialchars($data["jabatan"]);
    $image =htmlspecialchars($data["image"]);

    $query = "INSERT INTO tim VALUES('','$nama','$jabatan','$image')";

    $mysqli = mysqli_query($conn,$query);

    return mysqli_affected_rows($conn);
}

function tambah_mitra($data){
    global $conn;
    
    $foto =htmlspecialchars($data["foto"]);

    $query = "INSERT INTO mitra VALUES('','$foto')";

    $mysqli = mysqli_query($conn,$query);

    return mysqli_affected_rows($conn);
}

function tambah_artikel($data){
    global $conn;
    
    $foto =htmlspecialchars($data["foto"]);
    $judul =htmlspecialchars($data["judul"]);
    $deskripsi =htmlspecialchars($data["deskripsi"]);
    $ulasan =htmlspecialchars($data["ulasan"]);

    $query = "INSERT INTO artikel VALUES('','$foto','$judul','$deskripsi','$ulasan','')";

    $mysqli = mysqli_query($conn,$query);

    return mysqli_affected_rows($conn);
}

?>