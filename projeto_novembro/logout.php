<?php
include 'config.php';
$_SESSION = [];
session_destroy();
header('Location: ' . BASEURL . 'index.php');
exit;