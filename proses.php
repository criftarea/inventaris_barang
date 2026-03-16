<?php
include 'koneksi.php';

if (isset($_POST['login'])) {
    $email = $_POST['email'];
    $pass = $_POST['pass'];

    $sql = mysqli_query($koneksi, "SELECT * FROM user WHERE email='$email' AND password='$pass'");

    $ketemu = $sql ->num_rows; //$ketemu = 1

    if ($ketemu >= 1) {
        header("location:index.php");
    } else {
        header("location:login.php");
    }
}

?>