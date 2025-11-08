<?php
session_name("user_session");
session_start();
session_unset();
session_destroy();
header("Location: Employee_Login.php");
exit();
?>
