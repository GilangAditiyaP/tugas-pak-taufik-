<?php
include "koneksi.php";

?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>register</title>
</head>
<body>
    <tr>
        <td>
            <h1 align="center">Registrasi</h1>
        </td>
    </tr>

    <form action="proses_register.php" method="post">
        <table align="center" border= "1" cellpedding="10" cellspacing="0">
            <tr>
        </tr>

                <td>username</td>
                <td><input type ="text" name ="username"></td>
        </tr>
             <tr>
                <td>password</td>
                <td><input type ="password" name ="password"></td>
        </tr>
             <tr>
                <td>nama</td>
                <td><input type ="text" name ="nama"></td>
                        <tr>
                <td>email</td>
                <td><input type ="email" name ="email"></td>
        </tr>
            <td>
                <a href="koneksi.php"><button type="submit" name="Register">Register</button></a>
                sudah punya akun?<a href="login.php">login</a>
            </td>
        </tr>
            </tr>
         </table>
    </form>
</body>
</html>