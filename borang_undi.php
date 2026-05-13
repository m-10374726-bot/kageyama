<?php
session_start();
include("db_conn.php");
$current = basename($_SERVER['PHP_SELF']);
function active($file) {
    global $current;
    return $current == $file ? 'active' : '';
}
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Borang Undian</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        :root { --sidebar-width: 280px; }

        body {
            display: flex;
            min-height: 100vh;
            width: 100%;
            background-color: #281E48;
            color: white;
            overflow-x: hidden;
        }

        #menuTepi {
            width: var(--sidebar-width);
            background: linear-gradient(180deg, rgba(200, 182, 193, 0.15) 0%, rgba(200, 182, 193, 0.08) 100%);
            backdrop-filter: blur(15px);
            display: flex;
            flex-direction: column;
            flex-shrink: 0;
            height: 100vh;
            position: fixed;
            top: 0;
            left: 0;
            z-index: 100;
            box-shadow: 2px 0 20px rgba(0, 0, 0, 0.4);
            border-right: 1px solid rgba(200, 182, 193, 0.2);
        }

        .profile-icon-area {
            display: none;
        }

        .profile-icon {
            width: 50px;
            height: 50px;
            background: linear-gradient(135deg, #E8D4E1 0%, #F0E0EA 100%);
            border-radius: 50%;
            position: relative;
            display: block;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.15);
            border: 2px solid rgba(255, 255, 255, 0.3);
        }
        .profile-icon::before {
            content: ''; position: absolute;
            top: 8px; left: 50%; transform: translateX(-50%);
            width: 18px; height: 18px;
            border-radius: 50%;
            background: #281E48;
        }
        .profile-icon::after {
            content: ''; position: absolute;
            bottom: 3px; left: 50%; transform: translateX(-50%);
            width: 28px; height: 16px;
            border-radius: 23px 23px 0 0;
            background: #281E48;
        }

        #menuTepi a {
            display: flex;
            align-items: center;
            justify-content: center;
            text-align: center;
            text-decoration: none;
            color: white;
            font-size: 1rem;
            font-weight: 600;
            text-transform: uppercase;
            padding: 22px 12px;
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
            transition: all 0.3s ease;
            letter-spacing: 0.4px;
        }

        #menuTepi a:hover {
            background-color: rgba(255, 255, 255, 0.12);
            transform: translateX(4px);
        }

        #menuTepi a.active {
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

        #menuTepi a {
            animation: navFadeIn 0.4s ease-out;
            animation-fill-mode: both;
        }

        #menuTepi a:nth-child(1) { animation-delay: 0.05s; }
        #menuTepi a:nth-child(2) { animation-delay: 0.1s; }
        #menuTepi a:nth-child(3) { animation-delay: 0.15s; }
        #menuTepi a:nth-child(4) { animation-delay: 0.2s; }

        .logout-link-container {
            margin-top: auto;
            width: 100%;
            padding-bottom: 0;
            border-top: 2px solid rgba(200, 182, 193, 0.3);
            margin-top: 120px;
            padding-top: 60px;
            animation: navFadeIn 0.4s ease-out 0.25s both;
        }
        .logout-link-container a {
            border-top: none;
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
            padding: 20px 12px;
            background: rgba(200, 182, 193, 0.15);
            font-weight: 700;
        }

        .logout-link-container a:hover {
            background: rgba(200, 182, 193, 0.3);
            transform: translateX(4px);
        }

        #mainContent {
            margin-left: var(--sidebar-width);
            flex-grow: 1;
            position: relative;
            background: url('aizen.png') no-repeat center center fixed;
            background-size: cover;
            background-color: #281E48;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            padding: 40px;
            min-height: 100vh;
        }

        .page-title {
            font-size: 36px;
            font-weight: bold;
            text-transform: uppercase;
            margin-bottom: 10px;
            text-align: center;
            letter-spacing: 1px;
            text-decoration: underline;
        }
        
        .page-subtitle {
            font-size: 18px;
            margin-bottom: 60px;
            text-align: center;
            opacity: 0.9;
        }

        @keyframes slideInUp {
            from { opacity:0; transform:translateY(30px); }
            to { opacity:1; transform:translateY(0); }
        }
        .candidates-container {
            display: flex;
            flex-wrap: wrap;
            justify-content: center;
            gap: 60px;
            width: 100%;
            max-width: 1200px;
            animation: slideInUp 0.6s ease-out;
        }

        .candidate-item {
            display: flex;
            flex-direction: column;
            align-items: center;
            width: 200px;
            text-align: center;
        }

        .candidate-img-wrapper {
            width: 150px;
            height: 150px;
            border-radius: 50%;
            overflow: hidden;
            margin-bottom: 20px;
            border: 4px solid rgba(255,255,255,0.1);
            transition: transform 0.3s, border-color 0.3s;
        }

        .candidate-item:hover .candidate-img-wrapper {
            transform: scale(1.05);
            border-color: white;
        }

        .candidate-img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .candidate-name {
            font-size: 1.3em;
            font-weight: bold;
            text-transform: uppercase;
            margin-bottom: 15px;
            letter-spacing: 1px;
            min-height: 1.2em;
        }

        input[type="radio"] {
            appearance: none;
            -webkit-appearance: none;
            width: 25px;
            height: 25px;
            border: 2px solid white;
            border-radius: 50%;
            outline: none;
            cursor: pointer;
            position: relative;
            background-color: transparent;
            transition: all 0.2s;
        }

        input[type="radio"]:checked {
            background-color: white;
            border-color: white;
        }

        input[type="radio"]:checked::after {
            content: '';
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            width: 12px;
            height: 12px;
            background-color: #281E48;
            border-radius: 50%;
        }

        .btn-submit {
            margin-top: 70px;
            padding: 15px 50px;
            font-size: 16px;
            font-weight: bold;
            color: #281E48;
            background-color: white;
            border: none;
            border-radius: 30px;
            cursor: pointer;
            text-transform: uppercase;
            letter-spacing: 1px;
            transition: transform 0.2s, background-color 0.2s;
            box-shadow: 0 4px 10px rgba(0,0,0,0.3);
        }

        .btn-submit:hover {
            background-color: #C8B6C1;
            color: white;
            transform: translateY(-2px);
        }

        @media (max-width: 768px) {
            body { flex-direction: column; }
            #menuTepi { width: 100%; height: auto; position: relative; }
            #mainContent { margin-left: 0; padding: 20px; }
            .profile-icon-area { display: none; }
            .candidates-container { gap: 40px; }
        }
    </style>
</head>
<body>

    <!-- SIDEBAR -->
    <div id="menuTepi">
        <div class="profile-icon-area">
            <span class="profile-icon"></span>
        </div>

        <?php
        if (isset($_SESSION['peranan']) && $_SESSION['peranan'] == "admin") {
            echo '<a href="utama.php" class="'.active("utama.php").'">HALAMAN UTAMA</a>';
            echo '<a href="calon.php" class="'.active("calon.php").'">CALON</a>';
            echo '<a href="pengundi.php" class="'.active("pengundi.php").'">PENGUNDI</a>';
            echo '<a href="keputusan.php" class="'.active("keputusan.php").'">KEPUTUSAN</a>';
        } else {
            echo '<a href="utama.php" class="'.active("utama.php").'">HALAMAN UTAMA</a>';
            echo '<a href="borang_undi.php" class="'.active("borang_undi.php").'">UNDI</a>';
            echo '<a href="keputusan.php" class="'.active("keputusan.php").'">KEPUTUSAN</a>';
        }
        ?>

        <div class="logout-link-container">
            <a href="logout.php">LOG KELUAR</a>
        </div>
    </div>

    <!-- MAIN CONTENT -->
    <div id="mainContent">
        
        <div class="page-title">Borang Undian</div>
        <div class="page-subtitle">Sila pilih SATU calon yang paling layak</div>

        <?php
        if (isset($conn)) {
            $query = "SELECT * FROM calon ORDER BY namacalon";
            $result = mysqli_query($conn, $query);

            if ($result && mysqli_num_rows($result) > 0) {
                echo "<form method='post' action='proses_undi.php' style='width:100%; display:flex; flex-direction:column; align-items:center;'>";
                
                echo "<div class='candidates-container'>";

                while($row = mysqli_fetch_assoc($result)) {
                    $gmbr = isset($row['gambarcalon']) && $row['gambarcalon'] ? "gambar/" . htmlspecialchars($row['gambarcalon']) : 'gambar/placeholder.png';
                    $id = $row['idcalon'];

                    echo "<div class='candidate-item'>";
                    
                    echo "<div class='candidate-img-wrapper'>";
                    echo "<img src='$gmbr' class='candidate-img' onerror=\"this.onerror=null;this.src='https://via.placeholder.com/150/cccccc/000000?text=IMG';\">";
                    echo "</div>";
                    
                    echo "<div class='candidate-name'>" . htmlspecialchars($row['namacalon']) . "</div>";
                    
                    echo "<input type='radio' id='calon$id' name='calon' value='$id' required>";
                    
                    echo "</div>";
                }

                echo "</div>";

                echo "<button type='submit' name='btnUndi' class='btn-submit'>HANTAR UNDIAN</button>";
                echo "</form>";

            } else {
                echo "<p style='color: #ccc; margin-top:50px;'>Tiada calon didaftarkan.</p>";
            }
        } else {
            echo "<p style='color: #ffaaaa; margin-top:50px;'>Ralat: Pangkalan data tidak bersambung.</p>";
        }
        ?>

    </div>

    <?php include('footer.php'); ?>
</body>
</html>