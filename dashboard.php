<?php

include 'session.php';
include 'koneksi.php';

/* TOTAL BUKU */

$total_buku = mysqli_num_rows(
mysqli_query($koneksi,
"SELECT * FROM buku")
);

?>

<!DOCTYPE html>
<html>
<head>

    <title>Dashboard Perpus</title>

    <!-- CSS -->
    <link rel="stylesheet" href="style.css">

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
                Dashboard
            </h1>

            <p>
                Selamat datang,
                <b>
                <?php echo $_SESSION['username']; ?>
                </b>
            </p>

        </div>

        <!-- DARK MODE -->

        <button class="toggle-theme"
        onclick="darkMode()">

            🌙 Dark Mode

        </button>

    </div>

    <!-- CARD -->

    <div class="cards">

        <div class="card">

            <h3>Total Buku</h3>

            <h1>
                <?php echo $total_buku; ?>
            </h1>

        </div>

        <div class="card">

            <h3>Status Sistem</h3>

            <h1>
                Online
            </h1>

        </div>

        <div class="card">

            <h3>User Login</h3>

            <h1>
                Admin
            </h1>

        </div>

    </div>

    <!-- JAM -->

    <div class="clock-box">

        <div class="clock" id="clock">
            00:00:00
        </div>

        <div class="date" id="date">
            Tanggal
        </div>

    </div>

    <!-- KALENDER -->

    <div class="calendar-box">

        <h2>📅 Kalender</h2>

        <div class="calendar">

            <div>Min</div>
            <div>Sen</div>
            <div>Sel</div>
            <div>Rab</div>
            <div>Kam</div>
            <div>Jum</div>
            <div>Sab</div>

            <div>1</div>
            <div>2</div>
            <div>3</div>
            <div>4</div>
            <div>5</div>
            <div>6</div>
            <div>7</div>

            <div>8</div>
            <div>9</div>
            <div>10</div>
            <div>11</div>
            <div>12</div>
            <div>13</div>
            <div>14</div>

            <div>15</div>
            <div>16</div>
            <div>17</div>
            <div>18</div>
            <div>19</div>
            <div>20</div>
            <div>21</div>

            <div>22</div>
            <div>23</div>
            <div>24</div>
            <div>25</div>
            <div>26</div>
            <div>27</div>
            <div>28</div>

            <div>29</div>
            <div>30</div>

        </div>

    </div>

    <!-- WELCOME -->

    <div class="welcome">

    <h2>

        Selamat Datang,
        <?php echo $_SESSION['username']; ?> 👋

    </h2>

    <br>

    <p>

        Halo
        <b>
        <?php echo $_SESSION['username']; ?>
        </b>,

        selamat datang di sistem
        perpustakaan Digital 📚

    </p>

    <br>


<!-- OWNER -->

<div class="owner">

    <h3>
        👩‍💻 Pemilik Website
    </h3>

    <p>

        Maria L Rumsory

    </p>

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

/* JAM DIGITAL */

function updateClock(){

    const now = new Date();

    let jam =
    String(now.getHours()).padStart(2,'0');

    let menit =
    String(now.getMinutes()).padStart(2,'0');

    let detik =
    String(now.getSeconds()).padStart(2,'0');

    document.getElementById(
    "clock"
    ).innerHTML =
    jam + ":" + menit + ":" + detik;

    document.getElementById(
    "date"
    ).innerHTML =
    now.toDateString();

}

setInterval(updateClock,1000);

updateClock();

</script>

</body>
</html>