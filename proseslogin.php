<?php
session_start();
include("db_conn.php");

// ===== ADMIN LOGIN =====
if (isset($_POST['btnLog1'])) {
    $logid = $_POST['logid'];
    $pwdA = $_POST['passA'];

    // Hardcoded admin credentials
    if ($logid == "amigo" && $pwdA == "585831014") {
        $_SESSION['peranan'] = "admin";
        $_SESSION['login'] = $logid;
        $_SESSION['nama'] = "Admin";
        echo '<script>alert("Selamat datang admin"); window.location.href="utama.php";</script>';
        exit();
    } else {
        echo '<script>alert("Login ID atau Kata Laluan SALAH!!"); window.location.href="borang_loginAdmin.php";</script>';
        exit();
    }
}

// ===== USER LOGIN =====
elseif (isset($_POST['btnLog2'])) {
    // Get input from login form
    $idpengguna = $_POST['idpengguna'];
    $katalaluanpengguna = $_POST['katalaluanpengguna'];

    // Use prepared statement for security
    $sql = "SELECT * FROM pengguna WHERE idpengguna=? AND katalaluanpengguna=?";
    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, "ss", $idpengguna, $katalaluanpengguna);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    if ($data = mysqli_fetch_assoc($result)) {
        $_SESSION['peranan'] = "pengguna";
        $_SESSION['idpengguna'] = $data['idpengguna'];
        $_SESSION['nama'] = $data['namapengguna'];
        $welcome = htmlspecialchars($data['namapengguna'], ENT_QUOTES);
        echo "<script>alert('Login Berjaya! Selamat Datang {$welcome}'); window.location.href='utama.php';</script>";
        exit();
    } else {
        echo '<script>alert("ID Pengguna atau Kata Laluan SALAH!!"); window.location.href="login.php"; </script>';
        exit();
    }
    mysqli_stmt_close($stmt);
}

mysqli_close($conn);
?>