<?php
session_start();
include("db_conn.php");
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Senarai Calon</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        :root { 
            --sidebar-width: 280px;
        }

        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            padding: 0;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            display: flex;
            min-height: 100vh;
            background-color: #281E48;
        }

        
        .sidebar {
            width: var(--sidebar-width);
            background: linear-gradient(180deg, rgba(200, 182, 193, 0.15) 0%, rgba(200, 182, 193, 0.08) 100%);
            backdrop-filter: blur(15px);
            display: flex;
            flex-direction: column;
            color: white;
            flex-shrink: 0;
            position: fixed;
            height: 100%;
            top: 0;
            left: 0;
            z-index: 10;
            box-shadow: 2px 0 20px rgba(0, 0, 0, 0.4);
            border-right: 1px solid rgba(200, 182, 193, 0.2);
        }

        
        .profile-section {
            display: none;
        }

        
        .profile-icon {
            width: 50px;
            height: 50px;
            background: linear-gradient(135deg, #E8D4E1 0%, #F0E0EA 100%);
            border-radius: 50%;
            position: relative;
            display: flex;
            align-items: center;
            justify-content: center;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.15);
            border: 2px solid rgba(255, 255, 255, 0.3);
        }
        .profile-icon::before {
            content: '';
            position: absolute;
            top: 8px;
            width: 18px;
            height: 18px;
            background: #281E48;
            border-radius: 50%;
        }
        .profile-icon::after {
            content: '';
            position: absolute;
            bottom: 3px;
            width: 28px;
            height: 16px;
            background: #281E48;
            border-radius: 14px 14px 0 0;
        }

        .nav-links {
            display: flex;
            flex-direction: column;
            width: 100%;
        }

        .nav-item {
            padding: 22px 12px;
            color: white;
            text-decoration: none;
            text-transform: uppercase;
            font-weight: 600;
            letter-spacing: 0.4px;
            text-align: center;
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
            transition: all 0.3s ease;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1rem;
        }

        .nav-item:hover {
            background-color: rgba(255, 255, 255, 0.12);
            transform: translateX(4px);
        }

        .nav-item.active {
            background: rgba(40, 30, 72, 0.6);
            font-weight: 700;
            border-left: 3px solid #C8B6C1;
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
            padding-left: 9px;
        }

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

        .nav-item {
            animation: navFadeIn 0.4s ease-out;
            animation-fill-mode: both;
        }

        .nav-item:nth-child(1) { animation-delay: 0.05s; }
        .nav-item:nth-child(2) { animation-delay: 0.1s; }
        .nav-item:nth-child(3) { animation-delay: 0.15s; }
        .nav-item:nth-child(4) { animation-delay: 0.2s; }                @keyframes navFadeIn {
            from {
                opacity: 0;
                transform: translateX(-20px);
            }
            to {
                opacity: 1;
                transform: translateX(0);
            }
        }

        .nav-item {
            animation: navFadeIn 0.4s ease-out;
            animation-fill-mode: both;
        }

        .nav-item:nth-child(1) { animation-delay: 0.05s; }
        .nav-item:nth-child(2) { animation-delay: 0.1s; }
        .nav-item:nth-child(3) { animation-delay: 0.15s; }
        .nav-item:nth-child(4) { animation-delay: 0.2s; }

        .logout-section {
            margin-top: auto;
            width: 100%;
            padding-bottom: 0;
            border-top: 2px solid rgba(200, 182, 193, 0.3);
            margin-top: 120px;
            padding-top: 60px;
            animation: navFadeIn 0.4s ease-out 0.25s both;
        }

        .logout-section a {
            border-top: none;
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
            padding: 20px 12px;
            background: rgba(200, 182, 193, 0.15);
            font-weight: 700;
        }

        .logout-section a:hover {
            background: rgba(200, 182, 193, 0.3);
            transform: translateX(4px);
        }

        .main-content {
            margin-left: var(--sidebar-width);
            flex-grow: 1;
            background: url('aizen.png') no-repeat center center fixed;
            background-size: cover;
            background-color: #281E48;
            padding: 2.5rem;
            color: white;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            align-items: center;
        }

        .page-title {
            font-size: 2rem;
            font-weight: bold;
            text-decoration: underline;
            margin-bottom: 0.625rem;
            text-align: center;
            animation: fadeInDown 0.5s ease-out;
        }

        .page-subtitle {
            font-size: 1rem;
            text-transform: uppercase;
            margin-bottom: 1.875rem;
            letter-spacing: 1px;
            text-align: center;
            animation: fadeInDown 0.5s ease-out 0.1s both;
        }

        
        .separator {
            height: 0.1875rem;
            border-radius: 0.375rem;
            background: linear-gradient(90deg, rgba(200,182,193,0.95), rgba(200,182,193,0.35));
            margin: 0.75rem auto 1.125rem auto;
            width: 60%;
            box-shadow: 0 0.125rem 0.5rem rgba(0,0,0,0.25) inset;
        }

        .table-container {
            width: 90%;
            max-width: 62.5rem;
            animation: fadeInUp 0.5s ease-out 0.2s both;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin: 0 auto;
            border: 0.125rem solid white;
        }

        tr {
            transition: all 0.2s ease;
        }

        tbody tr:hover {
            background-color: rgba(255, 255, 255, 0.1);
            transform: translateX(0.25rem);
        }

        th, td {
            border: 0.125rem solid white;
            padding: 0.625rem;
            text-align: left;
            color: white;
            font-size: 0.9375rem;
        }

        th:nth-child(1), td:nth-child(1) { width: 3.125rem; text-align: center; } 
        
        th {
            background-color: transparent;
            font-weight: normal;
            text-align: center;
        }

        
        @keyframes slideInUp {
            from { opacity:0; transform:translateY(30px); }
            to { opacity:1; transform:translateY(0); }
        }
        .btn-wrapper {
            width: 90%; 
            max-width: 62.5rem; 
            text-align: right; 
            margin-bottom: 0.9375rem;
            animation: slideInUp 0.5s ease-out 0.15s both;
        }

        .btn-tambah {
            background-color: transparent;
            border: 0.0625rem solid white;
            color: white;
            padding: 0.5rem 1rem;
            border-radius: 0.25rem;
            cursor: pointer;
            font-size: 0.875rem;
            text-decoration: none;
            display: inline-block;
            transition: all 0.3s cubic-bezier(0.4, 0.0, 0.2, 1);
        }

        .btn-tambah:hover {
            background-color: white;
            color: #281E48;
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.3);
        }

        .btn-tambah:active {
            transform: translateY(0);
        }

        
        .action-icon {
            color: white;
            transition: all 0.2s cubic-bezier(0.4, 0.0, 0.2, 1);
            cursor: pointer;
            font-size: 18px;
        }
        
        .action-icon:hover {
            transform: scale(1.3) rotate(10deg);
            color: #ffeb3b;
            filter: drop-shadow(0 0 6px rgba(255, 235, 59, 0.6));
        }
    </style>
</head>
<body>

    <div class="sidebar">
        <div class="profile-section">
            <span class="profile-icon"></span>
        </div>

        <div class="nav-links">
            <a href="utama.php" class="nav-item <?php echo basename($_SERVER['PHP_SELF']) == 'utama.php' ? 'active' : ''; ?>">HALAMAN UTAMA</a>
            <?php if (isset($_SESSION['peranan']) && $_SESSION['peranan'] == 'admin'): ?>
            <a href="calon.php" class="nav-item <?php echo basename($_SERVER['PHP_SELF']) == 'calon.php' ? 'active' : ''; ?>">CALON</a>
            <a href="pengundi.php" class="nav-item <?php echo basename($_SERVER['PHP_SELF']) == 'pengundi.php' ? 'active' : ''; ?>">PENGUNDI</a>
            <?php else: ?>
            <a href="borang_undi.php" class="nav-item <?php echo basename($_SERVER['PHP_SELF']) == 'borang_undi.php' ? 'active' : ''; ?>">UNDI</a>
            <?php endif; ?>
            <a href="keputusan.php" class="nav-item <?php echo basename($_SERVER['PHP_SELF']) == 'keputusan.php' ? 'active' : ''; ?>">KEPUTUSAN</a>
        </div>
        
        <div class="logout-section">
             <a href="logout.php" class="nav-item">LOG KELUAR</a>
        </div>
    </div>

    <div class="main-content">
        <div class="page-title">Tambah Calon</div>
        <div class="page-subtitle">SENARAI CALON</div>
        <div class="separator" aria-hidden="true"></div>

        <div class="btn-wrapper">
            <button class="btn-tambah" onclick="window.location.href='borang_calon.php'">+ Tambah Calon</button>
        </div>

        <div class="table-container">
            <?php
            if (isset($conn)) {
                $query = "SELECT * FROM calon ORDER BY namacalon";
                $result = mysqli_query($conn, $query);
                $bil = 0;

                if ($result && mysqli_num_rows($result) > 0) {
                    echo "<table>";
                    
                    $isAdmin = (isset($_SESSION['peranan']) && $_SESSION['peranan'] == 'admin');

                    echo "<tr>
                            <th>Bil</th>
                            <th>Gambar</th>
                            <th>Nama Calon</th>";
                    if ($isAdmin) {
                        echo "<th>Edit</th>
                              <th>Padam</th>";
                    }
                    echo "</tr>";

                    while($row = mysqli_fetch_assoc($result)) {
                        $bil++;
                        $filename = isset($row['gambarcalon']) ? basename($row['gambarcalon']) : '';
                        $localPath = __DIR__ . '/gambar/' . $filename;
                        if ($filename && file_exists($localPath)) {
                            $baseUrl = str_replace('\\','/', rtrim(dirname($_SERVER['SCRIPT_NAME']), '/\\'));
                            $gmbr = ($baseUrl !== '/' && $baseUrl !== '.') ? $baseUrl . '/gambar/' . rawurlencode($filename) : '/gambar/' . rawurlencode($filename);
                        } else {
                            $gmbr = 'gambar/placeholder.png';
                        }
                        
                        echo "<tr>";
                        echo "<td>$bil</td>";
                        echo "<td style='text-align:center;'>
                                <img src='$gmbr' width='50' height='50' 
                                style='object-fit:cover; border-radius:4px; border:1px solid white;'
                                  onerror=\"this.onerror=null;this.src='gambar/placeholder.png';\">
                              </td>";
                        echo "<td>" . htmlspecialchars($row['namacalon']) . "</td>";
                        
                        if ($isAdmin) {
                            echo "<td style='text-align:center;'>
                                    <a href='edit.php?id=" . urlencode($row['idcalon']) . "'>
                                        <i class='fas fa-edit action-icon' title='Edit'></i>
                                    </a>
                                  </td>";
                            echo "<td style='text-align:center;'>
                                    <a href='padam.php?idcalon=" . urlencode($row['idcalon']) . "' onclick=\"return confirm('Padam calon ini?');\">
                                        <i class='fas fa-trash-alt action-icon' title='Padam'></i>
                                    </a>
                                  </td>";
                        }
                        echo "</tr>";
                    }
                    echo "</table>";
                } else {
                    echo "<table>";
                    for($i=0; $i<6; $i++){
                        echo "<tr><td style='height:40px;'>&nbsp;</td><td></td><td></td>";
                        if(isset($isAdmin) && $isAdmin) { echo "<td></td><td></td>"; }
                        echo "</tr>";
                    }
                    echo "</table>";
                    echo "<p style='text-align:center; margin-top:10px; color: #ccc;'>Tiada rekod calon.</p>";
                }
            } else {
                echo "<p style='color:red; text-align:center;'>Ralat: Pangkalan data tidak bersambung.</p>";
            }
            ?>
        </div>
    </div>
    <?php include __DIR__ . '/footer.php'; ?>
</body>
</html>