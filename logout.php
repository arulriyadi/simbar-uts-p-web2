<?php
/**
 * logout.php
 * Mematikan sesi admin lalu kembali ke halaman login (Fitur A).
 */

session_start();
$_SESSION = [];
session_destroy();

header('Location: login.php');
exit;
