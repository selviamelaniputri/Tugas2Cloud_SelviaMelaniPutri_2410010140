<?php
// memulai sesi
session_start();
// menghapus semua session
session_destroy();
// mengarahkan ke halaman login
header("location: login.php");