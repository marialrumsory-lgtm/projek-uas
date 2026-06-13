<?php

include 'session.php';
include 'koneksi.php';

?>

<!DOCTYPE html>
<html>
<head>

    <title>Tambah Buku</title>

    <!-- HUBUNGKAN CSS -->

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

    <!-- TOPBAR -->

    <div class="topbar">

        <div>

            <h1>
                Tambah Buku
            </h1>

            <p>
                Tambahkan data buku baru 📚
            </p>

        </div>

        <!-- DARK MODE -->

        <button class="toggle-theme"
        onclick="darkMode()">

            🌙 Dark Mode

        </button>

    </div>

    <!-- FORM -->

    <div class="form-box">

        <form action="simpan.php"
        method="POST"
        enctype="multipart/form-data">

            <!-- JUDUL -->

            <input type="text"
            name="judul"
            placeholder="Judul Buku"
            required>

            <!-- PENULIS -->

            <input type="text"
            name="penulis"
            placeholder="Nama Penulis"
            required>

            <!-- PENERBIT -->

            <input type="text"
            name="penerbit"
            placeholder="Nama Penerbit"
            required>

            <!-- TAHUN -->

            <input type="number"
            name="tahun"
            placeholder="Tahun Terbit"
            required>

            <!-- UPLOAD GAMBAR -->

            <label class="upload-label">

                📸 Upload Cover Buku

            </label>

            <input type="file"
            name="gambar"
            required>

            <!-- BUTTON -->

            <button type="submit">

                💾 Simpan Buku

            </button>

        </form>

    </div>

</div>

<!-- JAVASCRIPT -->

<script>

/* DARK MODE */

function darkMode(){

    document.body.classList.toggle(
    "dark-mode"
    );

}

</script>

</body>
</html>