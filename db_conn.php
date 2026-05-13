<?php
$db_host = '127.0.0.1';
$db_user = 'root';
$db_pwd = '';
$db_name = 'kageyama'; 

$conn = mysqli_connect($db_host, $db_user, $db_pwd, $db_name);

if (!$conn) {
    die('Connect Error: ' . mysqli_connect_error());
}

mysqli_set_charset($conn, "utf8mb4");

?>