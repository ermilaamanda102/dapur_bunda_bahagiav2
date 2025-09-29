<?php
session_start();
session_unset();
session_destroy();

// Redirect ke halaman login admin
header("Location: admin_login.php");
exit;
