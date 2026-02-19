<?php
session_start();
require 'functions.php';

// cek cookie
if (isset($_COOKIE['id']) && isset($_COOKIE['key'])) {
    $id = $_COOKIE['id'];
    $key = $_COOKIE['key'];

    // ambil username bedasarkan id
    $result = mysqli_query($conn, "SELECT username FROM user WHERE 
        id = $id");
    $row = mysqli_fetch_array($result);

    // cek cookie dan username
    if( $key === hash('sha256', $row['username']) ) {
        $_SESSION['login'] = true;
    }
 
}


if (isset($_SESSION["login"]) ) {
    header("location: index.php");
    exit;
}


if (isset($_POST["login"])) {

    $username = $_POST["username"];
    $password = $_POST["password"];

    $result = mysqli_query($conn,
        "SELECT * FROM user WHERE username = '$username'"
    );

    if (mysqli_num_rows($result) === 1) {

        $row = mysqli_fetch_assoc($result);

        if (password_verify($password, $row["password"])) {
            // set sesion 
            $_SESSION["login"] = true;

            // cek rember me
            if (isset($_POST['remember'])) {
                // buat cookie
                setcookie('id', $row['id'], time() + 60);
                setcookie( 'key', hash('sha256', $row ['username']),
                    time()+60);
                 
            }

            header("Location: index.php");
            exit;
        }
    }

    $error = true;
}
?>
     

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Halaman Login</title>
    <link rel="stylesheet" href="CSS/login.css">
</head>

<body>

<div class="container">
    <h1>LOGIN</h1>

<?php if (isset($error)) : ?>
    <p class="error">Username / Password Salah!</p>
<?php endif; ?>


    <form action="" method="post" class="login-card">
    <ul>
        <li>
            <label for="username">Username</label>
            <input type="text" name="username" id="username">
        </li>

        <li>
            <label for="password">Password</label>
            <input type="password" name="password" id="password">
        </li>

       <li class="remember-item">
            <input type="checkbox" name="remember" id="remember">
             <label for="remember">Remember Me</label>
        </li>

        <li>
            <button type="submit" name="login">Login</button>
        </li>
    </ul>
    </form>

</div>

</body>
</html>
