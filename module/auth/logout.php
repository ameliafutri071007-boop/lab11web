<?php
$_SESSION = [];
session_destroy();

header("Location: /lab10_php_oop/auth/login");
exit;
?>
