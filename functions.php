<?php
// koneksi ke database
$conn = mysqli_connect("localhost", "root", "", "phpdasar");

// cek koneksi
if(!$conn){
    die("Koneksi gagal: " . mysqli_connect_error());
}

function query($query){
    global $conn;

    $result = mysqli_query($conn, $query);

    // cek error query
    if(!$result){
        die("Query Error: " . mysqli_error($conn));
    }

    $rows = [];
    while($row = mysqli_fetch_assoc($result)){
        $rows[] = $row;
    }
    return $rows;
}

function tambah($data){
    global $conn;

    $niw   = htmlspecialchars($data["niw"]);
    $nama  = htmlspecialchars($data["nama"]);
    $email = htmlspecialchars($data["email"]);
    $asal  = htmlspecialchars($data["asal"]);
   
    // upload gambar
    $gambar = upload();
    if(!$gambar){
        return false;
    }
    $query = "INSERT INTO mahasiswa
              VALUES
              ('', '$niw', '$nama', '$email', '$asal', '$gambar')";

    mysqli_query($conn, $query);

    return mysqli_affected_rows($conn);
}

function upload(){

    $namaFile = $_FILES['gambar']['name'];
    $ukuranFile = $_FILES['gambar']['size'];
    $error = $_FILES['gambar']['error'];
    $tmpName = $_FILES['gambar']['tmp_name'];

    // cek tidak ada gambar
    if($error === 4){
        echo "<script>
            alert('Pilih gambar terlebih dahulu!');
             </script>";
        return false;
    }

    // cek ekstensi
    $ekstensiGambarValid = ['jpg','jpeg','png'];
    $ekstensiGambar = explode('.', $namaFile);
    $ekstensiGambar = strtolower(end($ekstensiGambar));

    if(!in_array($ekstensiGambar, $ekstensiGambarValid)){
        echo "<script>
            alert('Yang anda upload bukan gambar!');
              </script>";
        return false;
    }

    // cek jika ukuranya terlalu besar
    if($ukuranFile > 1000000){
        echo "<script>alert('Ukuran gambar terlalu besar!');</script>";
        return false;
    }

    // upload lolos pengecekan file
    // generate nama gambar baru
    $namaFileBaru = uniqid();
    $namaFileBaru .= '.';
    $namaFileBaru .=$ekstensiGambar;
   

    move_uploaded_file($tmpName, 'img/' . $namaFileBaru);

    return $namaFileBaru;
}


function hapus($id){
    global $conn;

    mysqli_query($conn, "DELETE FROM mahasiswa WHERE id = $id");

    return mysqli_affected_rows($conn);
}

function ubah($data){
    global $conn;

    $id    = $data["id"];
    $niw   = htmlspecialchars($data["niw"]);
    $nama  = htmlspecialchars($data["nama"]);
    $email = htmlspecialchars($data["email"]);
    $asal  = htmlspecialchars($data["asal"]);
    $gambarlama = htmlspecialchars_decode( $data["gambarLama"]);
    // cek apakah user pilih gambar baru apa tidak
    if( $_FILES['gambar']['error'] ===4){
        $gambar = $gambarlama;
    }   else  {
          $gambar= upload();
    }
  

    $query = "UPDATE mahasiswa SET
                niw = '$niw',
                nama = '$nama',
                email = '$email',
                asal = '$asal',
                gambar = '$gambar'
              WHERE id = $id";

    mysqli_query($conn, $query);

    return mysqli_affected_rows($conn);
}

function cari($keyword){
    $query = "SELECT * FROM mahasiswa
              WHERE
              nama LIKE '%$keyword%' OR
              niw LIKE '%$keyword%' OR
              email LIKE '%$keyword%' OR
              asal LIKE '%$keyword%'";

    return query($query);
}

function registrasi($data){
    global $conn;

    $username = strtolower(
        stripslashes($data["username"])
    );

    $password  = $data["password"];
    $password2 = $data["password2"];

    // cek username sudah ada
    $result = mysqli_query($conn,
        "SELECT username FROM user 
         WHERE username = '$username'"
    );

    if(mysqli_fetch_assoc($result)){
        echo "<script>
                alert('Username sudah terdaftar!');
              </script>";
        return false;
    }

    // cek konfirmasi password
    if($password !== $password2){
        echo "<script>
                alert('Konfirmasi password tidak sesuai!');
              </script>";
        return false;
    }

    // enkripsi password
    $password = password_hash(
        $password,
        PASSWORD_DEFAULT
    );

    // insert user
    mysqli_query($conn,
        "INSERT INTO user (username, password)
         VALUES ('$username', '$password')"
    );

    return mysqli_affected_rows($conn);
}
