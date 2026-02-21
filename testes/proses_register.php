<?php
include 'koneksi.php';

$username = $_POST['username'];
$passsword = $_POST['password'];
$nama = $_POST['nama'];
$email = $_POST['email'];

$hash_password = password_hash($passsword, PASSWORD_DEFAULT);

$chek = mysqli_query($koneksi, "SELECT * FROM `logindanregister` WHERE username='$username'");

$cekemail =mysqli_query($koneksi, "SELECT * FROM `logindanregister` WHERE email='$email'");

if (mysqli_num_rows($cekemail) > 0) {
    echo "email sudah tersedia";
    exit;
}


if (mysqli_num_rows($chek) > 0) {
    echo "akun sudah tersedia";

}else {
    $registrasi= mysqli_query($koneksi, "INSERT INTO `logindanregister`( `username`, `password`, `nama`, `email`) VALUES ('$username','$hash_password','$nama','$email')");
    

    if ($registrasi){
    header("location:login.php");
}else {
    echo "Registrasi gagal";
   }
}
?>
