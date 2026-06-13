<?php

include 'session.php';
include 'koneksi.php';

$id         = $_POST['id'];
$judul      = $_POST['judul'];
$penulis    = $_POST['penulis'];
$penerbit   = $_POST['penerbit'];
$tahun      = $_POST['tahun'];

$gambar = $_FILES['gambar']['name'];
$tmp    = $_FILES['gambar']['tmp_name'];

if($gambar != ""){

    move_uploaded_file(
    $tmp,
    "gambar/".$gambar
    );

    mysqli_query($koneksi,

    "UPDATE buku SET

    judul='$judul',
    penulis='$penulis',
    penerbit='$penerbit',
    tahun='$tahun',
    gambar='$gambar'

    WHERE id='$id'"

    );

}else{

    mysqli_query($koneksi,

    "UPDATE buku SET

    judul='$judul',
    penulis='$penulis',
    penerbit='$penerbit',
    tahun='$tahun'

    WHERE id='$id'"

    );

}

header("location:index.php");

?>