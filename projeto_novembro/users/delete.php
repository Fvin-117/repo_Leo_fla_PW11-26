<?php
include 'function.php';
if (isset($_GET['id'])) delete($_GET['id']);
else header('location: index.php');