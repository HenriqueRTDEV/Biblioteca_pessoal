<?php
require __DIR__ . '/protege.php';
$_SESSION = [];
session_destroy();
header('Location: index.php');
exit;
