<?php
session_start();
if (!isset($_SESSION['peranan'])) {
    header("Location: index.php");
    exit();
}
?>