<?php
session_name("admin_session"); 
session_start();
session_unset();
session_destroy();
header("Location: Admin_Login.php");
exit();
?>
