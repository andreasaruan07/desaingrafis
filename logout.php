<?php
require_once 'config/session.php';
require_once 'config/config.php';

session_destroy();
header('Location: ' . base_url('login.php'));
exit();
?>

