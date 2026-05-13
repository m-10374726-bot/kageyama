<?php
include('session.php');

include('db_conn.php'); 

if (!isset($_SESSION['peranan']) || $_SESSION['peranan'] !== 'admin') {
    echo '<script>alert("Akses tidak dibenarkan. Hanya admin boleh memadam."); window.location.href="calon.php";</script>';
    exit();
}

$id = 0;
if (isset($_GET['idcalon'])) {
    $id = intval($_GET['idcalon']);
} elseif (isset($_GET['id'])) {
    $id = intval($_GET['id']);
}
if ($id <= 0) {
    echo '<script>alert("ID tidak sah."); window.location.href="calon.php";</script>';
    exit();
}

$selectSql = "SELECT gambarcalon FROM calon WHERE idcalon = ? LIMIT 1";
if ($stmt = mysqli_prepare($conn, $selectSql)) {
    mysqli_stmt_bind_param($stmt, 'i', $id);
    mysqli_stmt_execute($stmt);
    mysqli_stmt_bind_result($stmt, $gmbr);
    if (!mysqli_stmt_fetch($stmt)) {
        mysqli_stmt_close($stmt);
        echo '<script>alert("Rekod tidak dijumpai."); window.location.href="calon.php";</script>';
        exit();
    }
    mysqli_stmt_close($stmt);
} else {
    echo "Ralat: " . mysqli_error($conn);
    exit();
}

$lokasi = trim("gambar/" . $gmbr);

$deleteSql = "DELETE FROM calon WHERE idcalon = ?";
if ($stmt = mysqli_prepare($conn, $deleteSql)) {
    mysqli_stmt_bind_param($stmt, 'i', $id);
    mysqli_stmt_execute($stmt);
    $affected = mysqli_stmt_affected_rows($stmt);
    mysqli_stmt_close($stmt);
    if ($affected > 0) {
        if ($gmbr && file_exists($lokasi)) {
            @unlink($lokasi);
        }
        echo '<script>alert("Calon berjaya dipadam!"); window.location.href="calon.php";</script>';
        exit();
    } else {
        echo '<script>alert("Padam gagal. Tiada rekod dipadam."); window.location.href="calon.php";</script>';
        exit();
    }
} else {
    echo "Ralat: " . mysqli_error($conn);
    exit();
}

mysqli_close($conn);
?>