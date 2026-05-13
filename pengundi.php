<?php
session_start();

include ("db_conn.php"); // db connection for $conn
// Only admin is authorized to access this page
if (!isset($_SESSION['peranan']) || $_SESSION['peranan'] !== 'admin') {
    echo '<script>alert("Akses tidak dibenarkan. Hanya admin dibenarkan."); window.location.href="utama.php";</script>';
    exit();
}
// Initialize variables early to prevent undefined variable warnings in JavaScript
$kategori = isset($_POST['kategori']) ? $_POST['kategori'] : 'nama';
$carian_raw = isset($_POST['carian']) ? trim($_POST['carian']) : '';
?>
<?php
// Revised pengundi.php: match site design, safer search, improved layout
?>
<!DOCTYPE html>
<html lang="ms">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>Senarai Pengundi</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        :root{ --sidebar-width:280px; }
        *{box-sizing:border-box}
        body{margin:0;font-family:Segoe UI, Tahoma, Arial;min-height:100vh;background:#281E48;color:#fff;display:flex;overflow-x:hidden}

        /* Animations */
        @keyframes fadeInDown {
            from { opacity:0; transform:translateY(-20px); }
            to { opacity:1; transform:translateY(0); }
        }
        @keyframes fadeInUp {
            from { opacity:0; transform:translateY(20px); }
            to { opacity:1; transform:translateY(0); }
        }

        /* Sidebar (matching calon.php) */
        .sidebar{width:var(--sidebar-width);
        background:linear-gradient(180deg, rgba(200, 182, 193, 0.15) 0%, rgba(200, 182, 193, 0.08) 100%);
        backdrop-filter:blur(15px);display:flex;flex-direction:column;color:#fff;position:fixed;height:100%;
        top:0;left:0;z-index:10;box-shadow: 2px 0 20px rgba(0, 0, 0, 0.4);border-right:1px solid rgba(200, 182, 193, 0.2);}
        .profile-section{display:none;}
        .profile-icon{width:50px;height:50px;background:linear-gradient(135deg, #E8D4E1 0%, #F0E0EA 100%);
        border-radius:50%;position:relative;box-shadow: 0 2px 8px rgba(0, 0, 0, 0.15);border:2px solid rgba(255, 255, 255, 0.3);}
        .profile-icon::before{content:'';position:absolute;top:8px;left:0;right:0;margin:auto;width:18px;height:18px;border-radius:50%;
        background:#281E48}
        .profile-icon::after{content:'';position:absolute;bottom:3px;left:0;right:0;margin:auto;width:28px;height:16px;
        border-radius:14px 14px 0 0;background:#281E48}
        .nav-links{display:flex;flex-direction:column}
        .nav-item{padding:22px 12px;color:#fff;text-decoration:none;text-transform:uppercase;font-weight:600;letter-spacing:0.4px;
        text-align:center;border-bottom:1px solid rgba(255, 255, 255, 0.1);display:flex;align-items:center;justify-content:center;
        transition:all 0.3s ease;font-size:1rem;}
        .nav-item:hover{background:rgba(255,255,255,0.12);transform:translateX(4px)}
        .nav-item {
            animation: navFadeIn 0.4s ease-out;
            animation-fill-mode: both;
        }

        .nav-item:nth-child(1) { animation-delay: 0.05s; }
        .nav-item:nth-child(2) { animation-delay: 0.1s; }
        .nav-item:nth-child(3) { animation-delay: 0.15s; }
        .nav-item:nth-child(4) { animation-delay: 0.2s; }

        @keyframes navFadeIn {
            from {
                opacity: 0;
                transform: translateX(-20px);
            }
            to {
                opacity: 1;
                transform: translateX(0);
            }
        }

        /* Main content */
        .main-content{margin-left:var(--sidebar-width);flex:1;padding:36px 40px;background:url('aizen.png') no-repeat center center fixed;
        background-size:cover;background-color:#281E48;min-height:100vh;overflow-y:auto;overflow-x:hidden}
        .card{background:rgba(0,0,0,0.35);padding:18px;border-radius:8px;border:1px solid rgba(255,255,255,0.06);
        max-width:1100px;margin:0 auto;animation:fadeInUp 0.5s ease-out}
        .page-title{font-size:26px;margin:0 0 8px;animation:fadeInDown 0.5s ease-out}
        .page-sub{color:#ddd;margin-bottom:18px;animation:fadeInDown 0.5s ease-out 0.1s both}
        /* Decorative separator line under titles */
        .separator {
            height: 3px;
            border-radius: 6px;
            background: linear-gradient(90deg, rgba(200,182,193,0.95), rgba(200,182,193,0.35));
            margin: 12px 0 18px 0;
            box-shadow: 0 2px 8px rgba(0,0,0,0.25) inset;
        }

        /* Controls */
        @keyframes slideInUp {
            from { opacity:0; transform:translateY(30px); }
            to { opacity:1; transform:translateY(0); }
        }
        .controls{display:flex;
        gap:12px;align-items:center;justify-content:space-between;margin-bottom:12px;animation:slideInUp 0.5s ease-out 0.15s both}
        .search-group{display:flex;gap:8px;align-items:center;flex-wrap:wrap}
        select,input[type=text]{
            padding:10px 12px;
            border-radius:6px;
            border:2px solid rgba(255,255,255,0.3);
            background:rgba(0,0,0,0.4);
            color:#fff;
            transition:all 0.2s ease;
            font-size:14px;
            min-height:40px;
        }
        select {
            cursor:pointer;
            min-width:160px;
            background:rgba(40,30,72,0.7);
            border:2px solid rgba(255,255,255,0.4);
        }
        select option {
            background:#281E48;
            color:#fff;
            padding:8px;
        }
        select:hover {
            border-color:rgba(255,255,255,0.6);
            background:rgba(40,30,72,0.9);
        }
        select:focus,input[type=text]:focus{
            border-color:#fff;
            box-shadow:0 0 12px rgba(255,255,255,0.3);
            outline:none;
        }
        input::placeholder{color:#aaa}
        .btn{padding:8px 12px;border-radius:6px;background:#fff;color:#281E48;text-decoration:none;border:none;cursor:pointer;
        transition:all 0.3s cubic-bezier(0.4,0,0.2,1)}
        .btn:hover{transform:translateY(-2px);box-shadow:0 4px 12px rgba(0,0,0,0.3)}
        .btn:active{transform:translateY(0)}
        .btn-outline{background:transparent;border:1px solid #fff;color:#fff}
        .btn-outline:hover{background:rgba(255,255,255,0.1)}

        /* Table */
        .table-wrap{overflow:auto;margin-top:8px;animation:fadeInUp 0.5s ease-out 0.2s both;max-height:400px;border-radius:6px;
        border:1px solid rgba(255,255,255,0.1);overflow-x:hidden}
        table{width:100%;border-collapse:collapse;color:#fff;table-layout:auto}
        tbody tr{transition:all 0.2s ease}
        tbody tr:hover{background:rgba(255,255,255,0.08);transform:translateX(4px)}
        th,td{padding:10px 12px;text-align:left;border-bottom:1px solid rgba(255,255,255,0.06)}
        th{background:transparent;text-align:center}
        td.center{text-align:center}
        tr:nth-child(even){background:rgba(255,255,255,0.02)}

        /* Upload area */
        .upload{margin-top:18px;padding:16px;border-radius:6px;border:2px dashed rgba(255,255,255,0.3);display:flex;align-items:center;
        gap:12px;transition:all 0.3s ease;animation:fadeInUp 0.5s ease-out 0.25s both;background:rgba(0,0,0,0.2)}
        .upload:hover{border-color:rgba(255,255,255,0.5);background:rgba(255,255,255,0.03)}
        .muted{color:#bbb;font-size:13px}
        
        /* Status message styling */
        .status-message {
            padding: 12px 15px;
            margin: 15px 0;
            border-radius: 6px;
            background: rgba(255,255,255,0.08);
            border-left: 4px solid rgba(200,182,193,0.8);
            animation: fadeInUp 0.5s ease-out;
        }

        @media(max-width:720px){:root{--sidebar-width:220px}.controls{flex-direction:column;align-items:stretch}}

        /* Print only the user table */
        @media print {
            /* Hide everything first */
            body * { visibility: hidden !important; }
            /* Make the table visible */
            .table-wrap, .table-wrap * { visibility: visible !important; }
            /* Position table at top left */
            .table-wrap { position: absolute !important; top: 0; left: 0; width: 100% !important; }
        }
    </style>
</head>
<body>
    <?php include("nav.php"); ?>
    <main class="main-content">
        <div class="card">
            <h2 class="page-title">Senarai Pengundi</h2>
            <div class="page-sub">Urus pengguna dan muat naik data pengundi</div>
            <div class="separator" aria-hidden="true"></div>

            <div class="controls">
                <form method="post" style="flex:1">
                    <div class="search-group">
                        <select name="kategori" id="kategori" title="Pilih kategori carian">
                            <option value="nama">Nama Pengguna</option>
                            <option value="no">ID Pengguna</option>
                        </select>
                        <input type="text" name="carian" placeholder="Masukkan teks carian" value="<?php echo isset($_POST['carian'])?
                        htmlspecialchars($_POST['carian'],ENT_QUOTES):''; ?>">
                        <button type="submit" name="cari" class="btn"><i class="fas fa-search"></i> Cari</button>
                        <a href="pengundi.php" class="btn btn-outline"><i class="fas fa-redo"></i> Reset</a>
                    </div>
                </form>
                <div>
                    <button class="btn" onclick="window.print()"><i class="fas fa-print"></i> Cetak</button>
                </div>
            </div>

            <?php
            // Build query safely
            if (!empty($carian_raw) && isset($_POST['cari'])) {
                if ($kategori === 'no') {
                    $sql = "SELECT * FROM pengguna WHERE idpengguna = '" . 
                    mysqli_real_escape_string($conn, $carian_raw) . "' ORDER BY idpengguna";
                } else {
                    $sql = "SELECT * FROM pengguna WHERE namapengguna LIKE '%" .
                     mysqli_real_escape_string($conn, $carian_raw) . "%' ORDER BY namapengguna";
                }
            } else {
                $sql = "SELECT * FROM pengguna ORDER BY idpengguna";
            }

            $res = mysqli_query($conn, $sql);
            
            // Display search status if applicable
            if (!empty($carian_raw) && isset($_POST['cari'])) {
                echo '<div class="status-message">';
                echo 'Hasil carian untuk: <strong>' . htmlspecialchars($carian_raw, ENT_QUOTES) . '</strong> dalam kategori: ';
                echo $kategori === 'no' ? '<strong>ID Pengguna</strong>' : '<strong>Nama Pengguna</strong>';
                echo '</div>';
            }
            if (!$res) {
                echo '<div class="status-message" style="border-left-color: #ff6b6b; background: rgba(255,107,107,0.1);">';
                echo '<strong>Ralat pangkalan data:</strong> ' . htmlspecialchars(mysqli_error($conn));
                echo '</div>';
            }
            if ($res && mysqli_num_rows($res) > 0) {
                echo '<div class="table-wrap"><table><thead><tr><th style="width:70px">Bil</th>
                <th style="width:160px">ID Pengguna</th><th>Nama Pengguna</th><th style="width:120px">Tindakan</th></tr></thead><tbody>';
                $i = 0;
                while ($row = mysqli_fetch_assoc($res)) {
                    $i++;
                    echo '<tr>';
                    echo '<td class="center">' . $i . '</td>';
                    echo '<td class="center">' . htmlspecialchars($row['idpengguna'], ENT_QUOTES) . '</td>';
                    echo '<td>' . htmlspecialchars($row['namapengguna'], ENT_QUOTES) . '</td>';
                    echo '<td class="center">';
                    echo '<button class="btn btn-outline" onclick="window.print()">Cetak</button>';
                    echo '</td>';
                    echo '</tr>';
                }
                echo '</tbody></table></div>';
            } else {
                echo '<div class="status-message">';
                if (!empty($carian_raw) && isset($_POST['cari'])) {
                    echo 'Tiada rekod pengundi ditemukan untuk carian anda.';
                } else {
                    echo 'Tiada rekod pengundi.';
                }
                echo '</div>';
            }
            ?>

            <div class="section-separator"></div>

            <div class="upload">
                <div style="flex:1">
                    <div style="font-weight:600; font-size:16px; margin-bottom:8px;">
                        <i class="fas fa-upload"></i> Muat Naik Data Pengundi (.csv)
                    </div>
                    <div class="muted">Pilih fail CSV yang mengandungi data pengundi.</div>
                </div>
                <form action="proses_memuatnaik.php" method="post" enctype="multipart/form-data"
                 style="display:flex;gap:8px;align-items:center">
                    <input type="file" name="file_csv" accept=".csv" required>
                    <button type="submit" name="upload" class="btn">
                        <i class="fas fa-cloud-upload-alt"></i> Muat Naik
                    </button>
                </form>
            </div>

        </div>
    </main>
    <?php include __DIR__ . '/footer.php'; ?>
    
    <script>
        // Set the selected option in dropdown based on previous selection
        document.addEventListener('DOMContentLoaded', function() {
            const kategori = "<?php echo htmlspecialchars($kategori, ENT_QUOTES); ?>";
            const selectElement = document.getElementById('kategori');
            
            if (selectElement) {
                for (let option of selectElement.options) {
                    if (option.value === kategori) {
                        option.selected = true;
                        break;
                    }
                }
            }
        });
    </script>
</body>
</html>