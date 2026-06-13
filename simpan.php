<?php

include 'session.php';
include 'koneksi.php';

/* AMBIL DATA */

$judul     = $_POST['judul'];
$penulis   = $_POST['penulis'];
$penerbit  = $_POST['penerbit'];
$tahun     = $_POST['tahun'];

/* UPLOAD GAMBAR */

$nama_file = $_FILES['gambar']['name'];
$tmp_file  = $_FILES['gambar']['tmp_name'];

move_uploaded_file(
$tmp_file,
"gambar/".$nama_file
);

/* SIMPAN DATABASE */

$query = mysqli_query($koneksi,

"INSERT INTO buku VALUES(
'',
'$judul',
'$penulis',
'$penerbit',
'$tahun',
'$nama_file'
)"

);

if($query){

    echo "
    <script>

    alert('Buku berhasil ditambahkan');

    window.location='index.php';

    </script>
    ";

}else{

    echo "
    <script>

    alert('Data gagal disimpan');

    window.location='tambah.php';

    </script>
    ";

}

?>