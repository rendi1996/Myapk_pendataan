<?php
session_start();


if ( !isset($_SESSION["login"]) ) {
     header("location: login.php");
     exit;

}

require 'functions.php';

// ambil data di ur
$id = $_GET["id"];


// query data mahasiswa bedasarkan id
$id = (int)$_GET['id'];
$mhs = query(query: "SELECT * FROM mahasiswa WHERE id = $id")[0];


// cek apakah tombol submit ditekan apa belum
if (isset($_POST["submit"])) {

    // cek apakah data berhasil diubah
    if (ubah(data: $_POST) > 0) {
        echo "
             <script>
               alert('data berhasil di ubah!') 
               document.location.href = 'index.php'
             </script>
             
             ";
    } else {
        echo"
             <script>
               alert('data berhasil gagal di ubah!') 
               document.location.href = 'index.php'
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
    <title>Ubah Data Pelangan</title>
   <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <h1>Ubah Data Pelangan</h1>

    <form action="" method="post" enctype="multipart/form-data">
        <input type="hidden" name="id" value="<?= $mhs["id"];?>">
        <input type="hidden" name="gambarLama" value="<?= $mhs["gambar"]; ?>">
        <ul>
            <li>
                <label for="niw">NIW :</label>
                <input type="text" name="niw" id="niw" 
                required value="<?=$mhs ["niw"];?>">
            </li>
            <li>
                <label for="nama">Nama :</label>
                <input type="text" name="nama" id="nama"
                 value="<?=$mhs ["nama"];?>">
            </li>
            <li>
                <label for="email">Email :</label>
                <input type="text" name="email" id="email"
                value="<?=$mhs ["email"];?>">
            </li>
            <li>
                <label for="asal">Asal :</label>
                <input type="text" name="asal" id="asal"
                value="<?=$mhs ["asal"];?>">
            </li>
            <li>
                <label for="gambar">Gambar :</label>

                <div class="preview-wrapper">
                    <img src="img/<?= $mhs['gambar']; ?>" alt="">
                </div>

                <input type="file" name="gambar" id="gambar">
            </li>

            <li>
                <button type="submit" name="submit">Ubah Data!</button>
            </li>
        </ul>

    </form>



</body>
</html>