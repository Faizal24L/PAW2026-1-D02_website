<?php
    session_start();
    // meniadakan session yang telah di deklarasikan
    unset($_SESSION['isLogin']);
    unset($_SESSION['id_user']);
    unset($_SESSION['id_role']);

    // di arahkan ke login jika telah logout
    header("location:../authentication/login.php");
?>