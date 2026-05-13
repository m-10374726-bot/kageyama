<?php
session_start();
include('db_conn.php');
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>Halaman Utama - Sistem Undian</title>
    <style>
        :root{ --sidebar-width: 280px; }
        *{ box-sizing:border-box; margin:0; padding:0; font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; }
        body{ display:flex; min-height:100vh; width:100%; background:url('aizen.png') no-repeat center center fixed; background-size:cover; background-color:#281E48; color:white; }
        #mainContent{ margin-left:var(--sidebar-width); flex-grow:1; padding:40px; display:flex; align-items:center; justify-content:center; }
        
        /* Animations */
        @keyframes fadeInDown {
          from { opacity:0; transform:translateY(-20px); }
          to { opacity:1; transform:translateY(0); }
        }
        @keyframes fadeInUp {
          from { opacity:0; transform:translateY(20px); }
          to { opacity:1; transform:translateY(0); }
        }
        @keyframes slideInLeft {
          from { opacity:0; transform:translateX(-30px); }
          to { opacity:1; transform:translateX(0); }
        }
        
        .glass-container{ 
          background:rgba(0,0,0,0.6); 
          padding:32px; 
          border-radius:12px; 
          max-width:820px; 
          width:100%; 
          text-align:center; 
          box-shadow:0 8px 32px rgba(0,0,0,0.4); 
          border:1px solid rgba(255,255,255,0.06);
          animation: slideInLeft 0.6s ease-out;
        }
        
        .page-title{ 
          font-size:32px; 
          font-weight:bold; 
          margin-bottom:8px; 
          text-transform:uppercase;
          animation: fadeInDown 0.5s ease-out;
        }
        
        .page-subtitle{ 
          margin-bottom:18px; 
          font-size:16px; 
          color:#e0e0e0;
          animation: fadeInDown 0.5s ease-out 0.1s both;
        }
        /* Decorative separator line under titles */
        .separator {
            height: 3px;
            border-radius: 6px;
            background: linear-gradient(90deg, rgba(200,182,193,0.95), rgba(200,182,193,0.35));
            margin: 12px 0 18px 0;
            box-shadow: 0 2px 8px rgba(0,0,0,0.25) inset;
        }
        
        .stats{ 
          margin:8px 0; 
          color:#e8e8e8;
          animation: fadeInUp 0.5s ease-out 0.2s both;
        }
        
        .cta-btn{ 
          display:inline-block; 
          margin-top:12px; 
          background:#fff; 
          color:#281E48; 
          padding:12px 26px; 
          border-radius:26px; 
          text-decoration:none; 
          font-weight:bold;
          transition: all 0.3s cubic-bezier(0.4, 0.0, 0.2, 1);
          animation: fadeInUp 0.5s ease-out 0.3s both;
        }
        
        .cta-btn:hover{ 
          opacity:0.9;
          transform: translateY(-3px);
          box-shadow: 0 6px 20px rgba(0,0,0,0.3);
        }
        
        .cta-btn:active {
          transform: translateY(-1px);
        }
        
        @media (max-width:768px){ 
          body{flex-direction:column;} 
          #mainContent{margin-left:0; padding:20px;} 
        }
    </style>
</head>
<body>
    <?php include('nav.php'); ?>
    <div id="mainContent">
        <div class="glass-container">
            <div class="page-title">Selamat Datang</div>
            <div class="page-subtitle">Undian Kapten Kelab Bola Tampar 2025</div>
            <div class="separator" aria-hidden="true"></div>
            <?php
            $totalCalon = 0; $totalUndi = 0;
            if (isset($conn)) {
                $q1 = mysqli_query($conn, "SELECT COUNT(*) AS c FROM calon");
                if ($q1 && $r = mysqli_fetch_assoc($q1)) $totalCalon = (int)$r['c'];
                $q2 = mysqli_query($conn, "SELECT COUNT(*) AS v FROM undian");
                if ($q2 && $r2 = mysqli_fetch_assoc($q2)) $totalUndi = (int)$r2['v'];
            }
            echo '<div class="stats">Jumlah Calon: <strong>' . $totalCalon . '</strong> &nbsp;|&nbsp; Jumlah Undi: <strong>' . $totalUndi . '</strong></div>';
            if (!isset($_SESSION['peranan']) || $_SESSION['peranan'] !== 'admin') {
                echo '<a class="cta-btn" href="borang_undi.php">Pergi ke Borang Undian</a>';
            } else {
                echo '<a class="cta-btn" href="calon.php">Urus Calon</a>';
            }
            ?>
        </div>
    </div>
    <?php include __DIR__ . '/footer.php'; ?>
</body>
</html>
