<?php
if (session_status() === PHP_SESSION_NONE && !headers_sent()) {
    session_start();
}

$current = basename($_SERVER['PHP_SELF']);
function active($file) {
    global $current;
    return $current == $file ? 'active' : '';
}
?>
<!-- nav.php: Sidebar partial. Styles are included so this file can be included anywhere inside a page's <head> or <body>. -->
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
        }

        
        #menuTepi {
            width: var(--sidebar-width);
            background: linear-gradient(180deg, rgba(200, 182, 193, 0.15) 0%, rgba(200, 182, 193, 0.08) 100%);
            backdrop-filter: blur(15px);
            display: flex;
            flex-direction: column;
            flex-shrink: 0;
            color: white;
            height: 100vh;
            position: fixed;
            left: 0;
            top: 0;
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
            display: block;
            position: relative;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.15);
            border: 2px solid rgba(255, 255, 255, 0.3);
        }
        .profile-icon::before {
            content: '';
            position: absolute;
            top: 9px; left: 14px;
            width: 18px; height: 18px;
            border-radius: 50%;
            background: #281E48;
        }
        .profile-icon::after {
            content: '';
            position: absolute;
            bottom: 3px; left: 9px;
            width: 28px; height: 16px;
            border-radius: 14px 14px 0 0;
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

        .logout-link-container {
            margin-top: auto;
            width: 100%;
            padding-bottom: 0;
            border-top: 2px solid rgba(200, 182, 193, 0.3);
            margin-top: 120px;
            padding-top: 60px;
        }

        .logout-link-container a {
            margin: 0;
            border-bottom: none;
            background: rgba(200, 182, 193, 0.15);
            color: white;
            font-weight: 700;
            border-top: none;
            padding: 20px 12px;
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
        }

        .logout-link-container a:hover {
            background: rgba(200, 182, 193, 0.3);
            transform: translateX(4px);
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

        #menuTepi a:nth-child(2) { animation-delay: 0.05s; }
        #menuTepi a:nth-child(3) { animation-delay: 0.1s; }
        #menuTepi a:nth-child(4) { animation-delay: 0.15s; }
        #menuTepi a:nth-child(5) { animation-delay: 0.2s; }
        #menuTepi a:nth-child(6) { animation-delay: 0.25s; }
        #menuTepi a:nth-child(7) { animation-delay: 0.3s; }

        .logout-link-container {
            margin-top: auto;
            width: 100%;
            padding-bottom: 0;
            border-top: 2px solid rgba(200, 182, 193, 0.3);
            margin-top: 120px;
            padding-top: 60px;
            animation: navFadeIn 0.4s ease-out 0.35s both;
        }

        

        @keyframes fadeSlideIn {
            from {
                opacity: 0;
                transform: translateY(40px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        
        @media (max-width: 768px) {
            body { flex-direction: column; }
            #menuTepi { width: 100%; height: auto; position: relative; }
            .profile-icon-area { display: none; }
            .main-content { margin-left: 0; width: 100%; height: 60vh; }
            .welcome-text { font-size: 2rem; }
        }
    </style>

    <div id="menuTepi">
        <div class="profile-icon-area">
            <span class="profile-icon"></span>
        </div>

        <?php
        $role = isset($_SESSION['peranan']) ? $_SESSION['peranan'] : '';

        if ($role == "admin") {
            echo "<a href='utama.php' class='" . active('utama.php') . "'>HALAMAN UTAMA</a>";
            echo "<a href='calon.php' class='" . active('calon.php') . "'>CALON</a>";
            echo "<a href='pengundi.php' class='" . active('pengundi.php') . "'>PENGUNDI</a>";
            echo "<a href='keputusan.php' class='" . active('keputusan.php') . "'>KEPUTUSAN</a>";
        } else {
            echo "<a href='utama.php' class='" . active('utama.php') . "'>HALAMAN UTAMA</a>";
            echo "<a href='borang_undi.php' class='" . active('borang_undi.php') . "'>UNDI</a>";
            echo "<a href='keputusan.php' class='" . active('keputusan.php') . "'>KEPUTUSAN</a>";
        }
        ?>

        <div class="logout-link-container">
            <a href="logout.php">LOG KELUAR</a>
        </div>
    </div>

    <!-- Note: The page's main content should be in the including file (e.g. utama.php) -->
    
    <!-- End of nav partial -->