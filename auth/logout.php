<?php
session_start();
session_unset();
session_destroy();
header("Location: /stockim/auth/login.php");
exit;
?>