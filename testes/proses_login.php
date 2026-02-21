<?php
include 'koneksi.php';

$username = $_POST['username'];
$password = $_POST['password'];


$query = mysqli_query($koneksi, "SELECT * FROM `logindanregister` WHERE username='$username'");
$data = mysqli_fetch_assoc($query);

if ($data){


    if(password_verify($password, $data['password'])) {
        header("location:login_berhasil.php");
    }else {
        echo "password salah";
    }

}else {
    echo "username tidak ditemukan";
}
?>