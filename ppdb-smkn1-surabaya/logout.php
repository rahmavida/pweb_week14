<?php
require_once 'fungsi.php';

$_SESSION = [];
session_destroy();
header('Location: index.php');
exit;
