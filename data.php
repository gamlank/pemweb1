<?php
    // Menangkap data dari form login
    $inputemail = $_POST['email'];
    $inputpw = $_POST['password'];

    // Menampilkan data secara sederhana
    echo "<h2>Data Login Berhasil Diterima</h2>";
    echo "Email: " . $inputemail . "<br>";
    echo "Password: " . $inputpw;
?>