<?php
include "koneksi.php";

if (isset($_POST['submit'])) {

    $nama_lengkap = $_POST['nama_lengkap'];
    $email    = $_POST['email'];
    $password = $_POST['password'];

    $sql = "INSERT INTO tb_users1(nama_lengkap,email,password)
              VALUES('$nama_lengkap', '$email', '$password')";

    $query = mysqli_query($koneksi, $sql);
    echo 'berhasil';
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Form Registrasi</title>
</head>
<body>

<center>
<h2>Registrasi Akun</h2>
<form action="daftar.php" method="POST">

    <input type="text" name="nama_lengkap" placeholder="masukkan nama"><br><br>
    <input type="email" name="email" placeholder="masukkan email"><br><br>
    <input type="password" name="password" placeholder="masukkan pass"><br><br>
    <button type="submit" name="submit">Daftar</button>

</form>
</center>
</body>
</html>