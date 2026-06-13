<?php

include 'session.php';
include 'koneksi.php';

$id = $_GET['id'];

$data = mysqli_query($koneksi,
"SELECT * FROM buku
WHERE id='$id'");

$d = mysqli_fetch_array($data);

?>

<!DOCTYPE html>
<html>
<head>

<title>Edit Buku</title>

<link rel="stylesheet"
href="style.css">

</head>
<body>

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


<div class="main">

<div class="topbar">

<h1>Edit Buku</h1>

<button class="toggle-theme"
onclick="darkMode()">

🌙 Dark Mode

</button>

</div>

<div class="form-box">

<form action="update.php"
method="POST"
enctype="multipart/form-data">

<input type="hidden"
name="id"
value="<?php echo $d['id']; ?>">

<input type="text"
name="judul"
value="<?php echo $d['judul']; ?>"
required>

<input type="text"
name="penulis"
value="<?php echo $d['penulis']; ?>"
required>

<input type="text"
name="penerbit"
value="<?php echo $d['penerbit']; ?>"
required>

<input type="number"
name="tahun"
value="<?php echo $d['tahun']; ?>"
required>

<label>Gambar Buku</label>

<br><br>

<img src="gambar/<?php echo $d['gambar']; ?>"

width="120"

class="img-buku">

<br><br>

<input type="file"
name="gambar">

<button type="submit">

💾 Update Buku

</button>

</form>

</div>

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