<?php
include("db_conn.php");
// Dapatkan input pengguna dari borang
$idpengguna = $_POST['idpengguna'];
$namapengguna = $_POST['namapengguna'];
$katalaluanpengguna = $_POST['katalaluanpengguna'];
// Semak jika idpengguna telah wujud dalam jadual pengguna
$semak = "SELECT idpengguna FROM pengguna WHERE idpengguna = '$idpengguna'";
$result = mysqli_query($conn, $semak) or die(mysqli_error($conn));
// Jika idpengguna sudah wujud, papar mesej popup
if (mysqli_num_rows($result) == 1) {
    echo '<script>
    alert("Akaun anda telah didaftarkan!!");
    window.location.href="borang_daftar.php";
    </script>';
} else {
    // Jika idpengguna belum wujud, simpan data dalam jadual pengguna
    $mysql = "INSERT INTO pengguna (idpengguna, namapengguna, katalaluanpengguna)
     VALUES ('$idpengguna', '$namapengguna', '$katalaluanpengguna')";
    if (mysqli_query($conn, $mysql)) {
        // Popup mesej jika berjaya daftar akaun
        echo '<script>
        alert("Berjaya Daftar Akaun Baharu!!");
        window.location.href="login.php";
        </script>';
    } else {
        echo '<script>
        alert("Ralat pendaftaran: ' . mysqli_error($conn) . '");
        window.location.href="borang_daftar.php";
        </script>';
    }
}
mysqli_close($conn);
?>
