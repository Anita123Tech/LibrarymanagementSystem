<?php
session_start();
session_unset();
session_destroy();
header("Location: Admin.php"); // back to login page
exit();
?>
