<?php

include 'session.php';
include 'koneksi.php';

/* AMBIL ID DARI URL */

$id = $_GET['id'];

/* QUERY HAPUS DATA */

$query = mysqli_query($koneksi,

"DELETE FROM buku WHERE id='$id'"

);

/* CEK BERHASIL ATAU TIDAK */

if($query){

    echo "
    <script>

    alert('Data buku berhasil dihapus');

    window.location='index.php';

    </script>
    ";

}else{

    echo "
    <script>

    alert('Data gagal dihapus');

    window.location='index.php';

    </script>
    ";

}

?>