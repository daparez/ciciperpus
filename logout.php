<?php
session_start();

// Hapus semua variabel session
$_SESSION = [];

// Hancurkan session
session_destroy();

// Redirect ke halaman login dengan pesan sukses
header("Location: auth/login.php?msg=logout_success");
exit;