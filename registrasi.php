<?php
require 'functions.php';

    if(isset($_POST["register"])){

    if( registrasi($_POST) > 0 ){
        echo "<script>
                alert('user baru berhasil di tambahkan!')
              </script>";
    } else{
        echo mysqli_error($conn);
    }
    }

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Halaman Registrasi</title>
    <link rel="stylesheet" href="CSS/registrasi.css">
</head>

    <body class="register-page">

    <h1 class="register-title">Daftar Akun</h1>

    <form action="" method="post" class="register-form">
        <ul>
            <li>
                <label>Username :</label>
                <input type="text" name="username">
            </li>


        <li>
            <label>Password :</label>
            <input type="password" name="password">
        </li>

        <li>
            <label>Konfirmasi Password :</label>
            <input type="password" name="password2">
        </li>

        <li>
            <button type="submit" name="register">
                Daftar Akun
            </button>
        </li>
    </ul>


</form>

</body>
</html>



    