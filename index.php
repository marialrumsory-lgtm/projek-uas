<?php

include 'session.php';
include 'koneksi.php';

$data = mysqli_query($koneksi,
"SELECT * FROM buku");

?>

<!DOCTYPE html>
<html>
<head>

<title>Data Buku</title>

<link rel="stylesheet"
href="style.css">

</head>
<body>

<!-- SIDEBAR -->

<div class="sidebar">

<h2>📚 PERPUS</h2>

<ul>

<li>
<a href="dashboard.php">
🏠 Dashboard
</a>
</li>

<li>
<a href="index.php">
📖 Data Buku
</a>
</li>

<li>
<a href="tambah.php">
➕ Tambah Buku
</a>
</li>

<li>
<a href="logout.php">
🚪 Logout
</a>
</li>

</ul>

</div>

<!-- MAIN -->

<div class="main">

<div class="topbar">

<div>

<h1>Data Buku</h1>

<p>
Kelola semua data buku
</p>

</div>

<button class="toggle-theme"
onclick="darkMode()">

🌙 Dark Mode

</button>

</div>

<a href="tambah.php"
class="btn">

➕ Tambah Buku

</a>

<table>

<tr>

<th>No</th>
<th>Judul</th>
<th>Penulis</th>
<th>Penerbit</th>
<th>Tahun</th>
<th>Cover</th>
<th>Aksi</th>


</tr>

<?php

$no = 1;

while($d = mysqli_fetch_array($data)){

?>

<tr>

<td><?php echo $no++; ?></td>

<td><?php echo $d['judul']; ?></td>

<td><?php echo $d['penulis']; ?></td>

<td><?php echo $d['penerbit']; ?></td>

<td><?php echo $d['tahun']; ?></td>

<td>

<img src="gambar/<?php echo $d['gambar']; ?>"

class="img-buku">

</td>

<td>

<a href="edit.php?id=<?php echo $d['id']; ?>"
class="edit">

Edit

</a>

<a href="hapus.php?id=<?php echo $d['id']; ?>"
class="hapus">

Hapus

</a>

</td>

</a>

</td>

</tr>

<?php } ?>

</table>

</div>

<script>

function darkMode(){

document.body.classList.toggle(
"dark-mode"
);

}

</script>

</body>
</html>