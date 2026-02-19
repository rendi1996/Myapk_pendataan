<?php
session_start();


if ( !isset($_SESSION["login"]) ) {
     header("location: login.php");
     exit;

}

require 'functions.php';

// cek apakah tombol submit ditekan
if (isset($_POST["submit"])) {

    // cek apakah data berhasil ditambahkan
    if (tambah($_POST) > 0) {
        echo "
             <script>
               alert('Data berhasil ditambahkan!');
               document.location.href = 'index.php';
             </script>
             ";
    } else {
        echo "
             <script>
               alert('Data gagal ditambahkan!');
               document.location.href = 'index.php';
             </script>
             ";
    }

}
?>



<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Data Pelangan</title>
   <link rel="stylesheet" href="css/style.css">

</head>
<body>
    <div class="container">
    <h1>Tambah Data Pelangan</h1>
    <form action="" method="post" enctype="multipart/form-data">
        <ul>
            <li>
                <label for="niw">NIW :</label>
                <input type="text" name="niw" id="niw" 
                required>
            </li>
            <li>
                <label for="nama">Nama :</label>
                <input type="text" name="nama" id="nama">
            </li>
            <li>
                <label for="email">Email :</label>
                <input type="text" name="email" id="email">
            </li>
            <li>
                <label for="asal">Asal :</label>
                <input type="text" name="asal" id="asal">
            </li>
            <li>
                <label for="gambar">Gambar :</label>
                <input type="file" name="gambar" id="gambar">
            </li>
            <li>
                <button type="submit" name="submit">Tambah Data!</button>
            </li>
        </ul>

    </form>
    </div>



</body>
</html>