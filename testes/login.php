<?php
include "koneksi.php"
?>





<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>login web</title>
</head>
<body>
    <form action="proses_login.php" method="post">
        <tr>
            <td >
        <h1 colspan="2" align="center">Login</h1>
            </td>
        </tr>
        <table align="center"  border= "1" cellpedding="10" cellspacing="0">
            <tr>
                <td>username</td>
                <td><input type ="text" name ="username"></td>
        </tr>
             <tr>
                <td>password</td>
                <td><input type ="password" name ="password"></td>
        </tr>
        <tr>
            <td>
                <a href="login_berhasil.php"><button type="submit" name="Login">Login</button></a>
                belum ada akun?<a href="daftar.php">daftar</a>
            </td>
        </tr>
        </table>
    </form>
</body>
</html>