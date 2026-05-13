<?php
session_start();
// 1. FIXED: Add the database connection file so $conn is defined
include("db_conn.php"); 

include("session.php");

// 2. FIXED: Check if the session key exists and fix spelling (idpengguna)
if (!isset($_SESSION['idpengguna'])) {
    // If no user is logged in, redirect to login or show error
    die("Ralat: Sila login terlebih dahulu.");
}

$noP = $_SESSION['idpengguna']; // Fixed spelling from 'idpengunna' to 'idpengguna'

// Check if 'calon' data was sent
if (!isset($_POST['calon'])) {
    die("Ralat: Tiada calon dipilih.");
}
$idC = $_POST['calon']; 

// --- Logic Begins ---

// Semak sama ada pengundi telah mengundi atau belum
$semak = "SELECT idpengguna FROM undian WHERE idpengguna = '$noP'";

// This line failed before because $conn was missing. It works now.
$result = mysqli_query($conn, $semak) or die(mysqli_error($conn));

if (mysqli_num_rows($result) > 0) // Changed to > 0 to be safer
{
    echo '<script>
        alert("Anda sudah mengundi!");
        window.location.href="keputusan.php";
        </script>';
}
else
{
    // Jika pengundi belum mengundi, simpan data undian
    $mysql = "INSERT INTO undian (idpengguna, idcalon) VALUES ('$noP', '$idC')";
    
    if (mysqli_query($conn, $mysql))
    {
        echo '<script>
            alert("Terima kasih kerana mengundi!");
            window.location.href="keputusan.php";
            </script>';
    }
    else
    {
        echo "Error : " . mysqli_error($conn);
    }
}

// Tutup sambungan DB
mysqli_close($conn);
?>