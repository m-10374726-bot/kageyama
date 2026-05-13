<?php

include("session.php");
include("db_conn.php"); // provides $conn

// Ensure session is started
if (session_status() === PHP_SESSION_NONE) session_start();

// Get inputs and validate
$id = isset($_POST['id']) ? trim($_POST['id']) : '';
$namac = isset($_POST['nama']) ? trim($_POST['nama']) : '';

if ($id === '' || $namac === '') {
    echo '<script>alert("Sila isi semua medan yang diperlukan."); window.location.href="borang_calon.php";</script>';
    exit();
}

// Ensure a file was uploaded
if (!isset($_FILES['gmbr']) || $_FILES['gmbr']['error'] !== UPLOAD_ERR_OK) {
    echo '<script>alert("Sila pilih gambar untuk calon."); window.location.href="borang_calon.php";</script>';
    exit();
}

// Handle file upload safely
$originalFilename = basename($_FILES['gmbr']['name']);
$ext = strtolower(pathinfo($originalFilename, PATHINFO_EXTENSION));
$allowed = ['jpg','jpeg','png','gif'];
if (!in_array($ext, $allowed)) {
    echo '<script>alert("Format gambar tidak disokong. Gunakan jpg, jpeg, png atau gif."); window.location.href="borang_calon.php";</script>';
    exit();
}

$safeFilename = preg_replace('/[^A-Za-z0-9._-]/', '_', $originalFilename);
$uniqueFilename = time() . '_' . bin2hex(random_bytes(3)) . '_' . $safeFilename;
$destination = __DIR__ . '/gambar/' . $uniqueFilename;

if (!move_uploaded_file($_FILES['gmbr']['tmp_name'], $destination)) {
    echo '<script>alert("Gagal memuat naik gambar. Sila cuba lagi."); window.location.href="borang_calon.php";</script>';
    exit();
}

// Check for duplicate idcalon
$checkSql = "SELECT COUNT(*) AS cnt FROM calon WHERE idcalon = ?";
if ($stmt = mysqli_prepare($conn, $checkSql)) {
    mysqli_stmt_bind_param($stmt, 's', $id);
    mysqli_stmt_execute($stmt);
    mysqli_stmt_bind_result($stmt, $cnt);
    mysqli_stmt_fetch($stmt);
    mysqli_stmt_close($stmt);
    if ($cnt > 0) {
        // Remove uploaded file to keep things tidy
        if (file_exists($destination)) @unlink($destination);
        echo '<script>alert("ID Calon sudah wujud. Sila gunakan ID lain."); window.location.href="borang_calon.php";</script>';
        exit();
    }
} else {
    echo 'Ralat: ' . mysqli_error($conn);
    exit();
}

// Insert using prepared statement
$insertSql = "INSERT INTO calon (idcalon, namacalon, gambarcalon) VALUES (?, ?, ?)";
if ($stmt = mysqli_prepare($conn, $insertSql)) {
    mysqli_stmt_bind_param($stmt, 'sss', $id, $namac, $uniqueFilename);
    $ok = mysqli_stmt_execute($stmt);
    mysqli_stmt_close($stmt);
    if ($ok) {
        echo '<script>alert("Calon baharu berjaya disimpan!"); window.location.href="calon.php";</script>';
        exit();
    } else {
        // Insert failed; remove uploaded file
        if (file_exists($destination)) @unlink($destination);
        echo '<script>alert("Gagal menyimpan calon dalam pangkalan data: ' . mysqli_error($conn) . '"); window.location.href="borang_calon.php";</script>';
        exit();
    }
} else {
    echo 'Ralat: ' . mysqli_error($conn);
    exit();
}

// Close connection (not strictly necessary, but good practice)
mysqli_close($conn);

?>
<?php

include("session.php");
include("db_conn.php"); // Add this line to get $conn

// Dapatkan data input pada borang_calon.php
$id = $_POST['id'];
$namac = $_POST['nama'];

// Untuk dapatkan maklumat file gambar yang di upload
$fileExt = strtolower(pathinfo($_FILES["gmbr"]["name"], PATHINFO_EXTENSION));
$gambar = $_FILES["gmbr"]["name"];
$tempname = $_FILES["gmbr"]["tmp_name"];
$folder = "gambar/" . $gambar;

// Simpan gambar dalam folder
move_uploaded_file($tempname, $folder);

// Simpan data calon dalam jadual PD
$mysql = "INSERT INTO calon (idcalon, namacalon, gambarcalon) VALUES ('$id', '$namac', '$gambar')";

if (mysqli_query($conn, $mysql)) {
    // Papar popup mesej jika maklumat calon berjaya simpan
    echo '<script>alert("Calon baharu berjaya disimpan!");
    window.location.href="calon.php";
    </script>';
} else {
    echo "Error: " . mysqli_error($conn);
}

// Tutup sambungan PD
mysqli_close($conn);

?>
