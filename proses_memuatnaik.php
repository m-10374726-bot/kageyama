<?php
include ("session.php");
include ("db_conn.php");
$jenis = array(
    'text/x-comma-separated-values',
    'text/comma-separated-values',
    'application/x-csv',
    'text/csv',
    'text/plain',
    'application/csv',
    'application/vnd.ms-excel'); 
$file = $_FILES["file_csv"]["tmp_name"];

if (in_array($_FILES['file_csv']['type'], $jenis))
{
    $file_open = fopen($file, "r");
    while(($data = fgetcsv($file_open)) !== FALSE)
    {
        $no = $data[0];
        $nama = $data[1];
        $pwd = $data[2];
        $sql = "SELECT * FROM pengguna
            WHERE idpengguna='$no'";
        $res = mysqli_query($conn, $sql) or die(mysqli_error($conn));
if (mysqli_num_rows($res) >= 1)
{
    echo '<script>
        alert("ID Pengguna sudah wujud!");
        window.location.href="pengundi.php";
        </script>';
}
else {
    $mysql="INSERT INTO pengguna
        (idpengguna, namapengguna, katalaluanpengguna)
        VALUES
        ('$no', '$nama', '$pwd')";
    if (mysqli_query($conn, $mysql))
    {
        echo '<script>
            alert("Berjaya muat naik data maklumat pengundi!");
            window.location.href="pengundi.php";
            </script>';
    }
    else {
        echo "Error : " . mysqli_error($conn);
    }
}


fclose($file_open);

    } 

} 
else
{
    echo '<script>alert("Pilih fail .CSV sahaja!");
        window.location.href="pengundi.php";
        </script>';
}


mysqli_close($conn);
?>