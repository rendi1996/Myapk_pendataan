<?php
session_start();


if ( !isset($_SESSION["login"]) ) {
     header("location: login.php");
     exit;

}

require_once 'functions.php';
$mahasiswa = query(query: "SELECT * FROM mahasiswa");

// tombol cari ditekan
if(isset($_POST["cari"])){
    $mahasiswa = cari(keyword: $_POST["keyword"]);
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Halaman Admin</title>

    <!-- CSS -->
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
<div class="container">
    <a href="logout.php" class="logout">Logout</a>  
    <a href="cetak.php" target="_blank">Cetak</a>

    <h1>Daftar Pelanggan</h1>

    <a href="tambah.php" class="btn tambah">
        + Tambah Data Pelanggan
    </a>

    <br><br>

    <!-- Form Search -->
    <form action="" method="post" id="searchForm">

        <input type="text" name="keyword"
               placeholder="Masukkan keyword..."
               autocomplete="off" id="keyword">

        <button type="submit" name="cari" id="tombol-cari">
            Cari
        </button>
        <link rel="stylesheet" href="css/loader.css">
        <img src="img/loader.gif" class="loader">
    </form>

    <br>
    <div id="container">
    <!-- Tabel -->
    <table border="1" cellpadding="10" cellspacing="0">
        <tr>
            <th>No.</th>
            <th>Aksi</th>
            <th>NIW</th>
            <th>Gambar</th>
            <th>Nama</th>
            <th>Email</th>
            <th>Asal</th>
        </tr>

        <?php $i = 1; ?>
        <?php foreach($mahasiswa as $row): ?>
        <tr>
            <td><?= $i; ?></td>

            <td>
                <a href="ubah.php?id=<?= $row["id"]; ?>">Ubah</a> 
                <a href="hapus.php?id=<?= $row["id"]; ?>"
                   onclick="return confirm('Apa anda yakin menghapus data tersebut?');">
                   Hapus
                </a>
            </td>

            <td><?= $row["niw"]; ?></td>

            <td>
                <img src="img/<?= $row["gambar"]; ?>" width="50">
            </td>

            <td><?= $row["nama"]; ?></td>
            <td><?= $row["email"]; ?></td>
            <td><?= $row["asal"]; ?></td>
        </tr>
        <?php $i++; ?>
        <?php endforeach; ?>

    </table>
    </div>
</div>
<script src="js/jquery-4.0.0.js"></script>
<script src="js/script.js"></script>
</body>
</html>
