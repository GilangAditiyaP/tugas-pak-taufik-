<?php

 include 'koneksi.php';
  $login = mysqli_query($koneksi, "SELECT * FROM `logindanregister`");

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>berhasil</title>
</head>
<body>
    <table border="1">
        <tr>
            <td>id</td>
            <td>username</td>
            <td>Nama</td>
            <td>Email</td>
        </tr>

        <?php

        foreach($login as $user){
            ?>
            <tr>
                <td><?= $user['id'] ?></td>
                <td><?= $user['username'] ?></td>
                <td><?= $user['nama'] ?></td>
                <td><?= $user['email'] ?></td>
            </tr>
            <?php
        }
        ?>
    
    </table>
</body>
</html>