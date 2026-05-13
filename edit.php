<?php
session_start();
include("db_conn.php");

// Only allow admin
if (!isset($_SESSION['peranan']) || $_SESSION['peranan'] !== 'admin') {
    header('Location: calon.php');
    exit;
}

$error = '';
$success = '';

// Helper: sanitize
function e($s){ return htmlspecialchars($s, ENT_QUOTES, 'UTF-8'); }

// Ensure id provided
$id = isset($_REQUEST['id']) ? (int)$_REQUEST['id'] : 0;
if ($id <= 0) {
    header('Location: calon.php');
    exit;
}

// Fetch current calon
$stmt = mysqli_prepare($conn, "SELECT idcalon, namacalon, gambarcalon FROM calon WHERE idcalon = ?");
mysqli_stmt_bind_param($stmt, 'i', $id);
mysqli_stmt_execute($stmt);
$res = mysqli_stmt_get_result($stmt);
if (!$res || mysqli_num_rows($res) === 0) {
    header('Location: calon.php');
    exit;
}
$calon = mysqli_fetch_assoc($res);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama = isset($_POST['namacalon']) ? trim($_POST['namacalon']) : '';
    if ($nama === '') {
        $error = 'Sila masukkan nama calon.';
    } else {
        $newFilename = null;
        // Handle file upload
        if (isset($_FILES['gambarcalon']) && $_FILES['gambarcalon']['error'] !== UPLOAD_ERR_NO_FILE) {
            $file = $_FILES['gambarcalon'];
            if ($file['error'] !== UPLOAD_ERR_OK) {
                $error = 'Ralat muat naik fail.';
            } else {
                $allowed = ['image/jpeg','image/png','image/gif'];
                if (!in_array($file['type'], $allowed)) {
                    $error = 'Hanya format JPG, PNG atau GIF dibenarkan.';
                } elseif ($file['size'] > 2 * 1024 * 1024) {
                    $error = 'Saiz fail mestilah kurang daripada 2MB.';
                } else {
                    $ext = pathinfo($file['name'], PATHINFO_EXTENSION);
                    $newFilename = time() . '_' . bin2hex(random_bytes(6)) . '.' . $ext;
                    $destDir = __DIR__ . '/gambar/';
                    if (!is_dir($destDir)) mkdir($destDir, 0755, true);
                    $destPath = $destDir . $newFilename;
                    if (!move_uploaded_file($file['tmp_name'], $destPath)) {
                        $error = 'Gagal menyimpan fail gambar.';
                    }
                }
            }
        }

        if ($error === '') {
            // Begin update
            if ($newFilename !== null) {
                // Update name and gambarcalon
                $upd = mysqli_prepare($conn, "UPDATE calon SET namacalon = ?, gambarcalon = ? WHERE idcalon = ?");
                mysqli_stmt_bind_param($upd, 'ssi', $nama, $newFilename, $id);
            } else {
                // Update only name
                $upd = mysqli_prepare($conn, "UPDATE calon SET namacalon = ? WHERE idcalon = ?");
                mysqli_stmt_bind_param($upd, 'si', $nama, $id);
            }
            if (mysqli_stmt_execute($upd)) {
                // If uploaded and there was an old image file, attempt to delete it (but don't delete placeholder)
                if ($newFilename !== null && !empty($calon['gambarcalon'])) {
                    $old = __DIR__ . '/gambar/' . basename($calon['gambarcalon']);
                    if (file_exists($old) && is_file($old)) @unlink($old);
                }
                $success = 'Kemaskini berjaya disimpan.';
                // Refresh calon data
                $calon['namacalon'] = $nama;
                if ($newFilename !== null) $calon['gambarcalon'] = $newFilename;
            } else {
                $error = 'Gagal menyimpan ke pangkalan data.';
            }
        }
    }
}

?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Edit Calon</title>
    <style>
        body{font-family:Segoe UI, Tahoma, Arial; background:#281E48; color:#fff; margin:0; padding:40px;}
        .card{max-width:720px;margin:0 auto;background:rgba(0,0,0,0.25);padding:20px;border-radius:8px;border:1px solid rgba(255,255,255,0.08)}
        label{display:block;margin:10px 0 6px}
        input[type=text]{width:100%;padding:8px;border-radius:4px;border:1px solid #ccc}
        .row{display:flex;gap:16px;align-items:center}
        .thumb{width:120px;height:120px;object-fit:cover;border-radius:6px;border:1px solid #fff}
        .btn{display:inline-block;padding:8px 14px;background:#fff;color:#281E48;border-radius:4px;text-decoration:none;margin-top:12px}
        .err{color:#ffb3b3}
        .ok{color:#b3ffcf}
    </style>
</head>
<body>
    <div class="card">
        <h2>Edit Calon</h2>
        <?php if ($error): ?><p class="err"><?php echo e($error); ?></p><?php endif; ?>
        <?php if ($success): ?><p class="ok"><?php echo e($success); ?></p><?php endif; ?>

        <form method="post" enctype="multipart/form-data">
            <input type="hidden" name="id" value="<?php echo e($calon['idcalon']); ?>">

            <label for="namacalon">Nama Calon</label>
            <input type="text" name="namacalon" id="namacalon" value="<?php echo e($calon['namacalon']); ?>">

            <label>Gambar Sekarang</label>
            <?php
                $filename = !empty($calon['gambarcalon']) ? basename($calon['gambarcalon']) : '';
                $localPath = $filename && file_exists(__DIR__ . '/gambar/' . $filename) ? 'gambar/' . rawurlencode($filename) : 'gambar/placeholder.png';
            ?>
            <div class="row">
                <img src="<?php echo $localPath; ?>" class="thumb" alt="gambar calon" onerror="this.src='gambar/placeholder.png'">
                <div style="flex:1">
                    <label for="gambarcalon">Tukar Gambar (pilihan)</label>
                    <input type="file" name="gambarcalon" id="gambarcalon" accept="image/*">
                    <p style="font-size:12px;color:#ddd;margin-top:8px">Jenis: JPG/PNG/GIF. Maks 2MB.</p>
                </div>
            </div>

            <div style="margin-top:16px">
                <button type="submit" class="btn">Simpan</button>
                <a href="calon.php" class="btn" style="background:transparent;color:#fff;border:1px solid #fff;text-decoration:none;margin-left:8px;">Kembali</a>
            </div>
        </form>
    </div>
    <?php include('footer.php'); ?>
</body>
</html>
