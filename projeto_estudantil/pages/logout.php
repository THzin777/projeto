<?php
session_start();
session_destroy();

define('BASE_URL', '/projeto_estudantil');
header('Location: ' . BASE_URL . '/index.php');
exit;
