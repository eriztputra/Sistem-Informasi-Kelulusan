<?php

session_start();

session_unset();

session_destroy();

header("Location: /kelulusan/login.php");
exit;
?>
