<html>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Undian Kageyama</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #281E48 0%, #3d2e5f 50%, #281E48 100%);
            min-height: 100vh;
            height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            overflow: hidden;
            margin: 0;
            padding: 0;
        }

        @keyframes fadeInDown {
            from {
                opacity: 0;
                transform: translateY(-30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        @keyframes slideInLeft {
            from {
                opacity: 0;
                transform: translateX(-50px);
            }
            to {
                opacity: 1;
                transform: translateX(0);
            }
        }

        @keyframes pulse-glow {
            0%, 100% {
                box-shadow: 0 0 20px rgba(200,182,193,0.3);
            }
            50% {
                box-shadow: 0 0 40px rgba(200,182,193,0.6);
            }
        }

        .container {
            max-width: 900px;
            width: 100%;
            padding: 20px;
            text-align: center;
            animation: fadeInDown 0.8s ease-out;
            height: 100vh;
            display: flex;
            flex-direction: column;
            justify-content: center;
            overflow-y: auto;
            max-height: 100vh;
        }

        .header {
            margin-bottom: 25px;
        }

        .subtitle {
            font-size: 0.9em;
            letter-spacing: 2px;
            margin-bottom: 8px;
            opacity: 0.9;
            animation: fadeInDown 0.8s ease-out 0.1s both;
            color: #C8B6C1;
        }

        .title {
            font-size: 2.5em;
            font-weight: 900;
            text-transform: uppercase;
            letter-spacing: 3px;
            margin-bottom: 15px;
            animation: fadeInDown 0.8s ease-out 0.2s both;
            background: linear-gradient(135deg, #C8B6C1, #ffffff);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        .separator {
            width: 80px;
            height: 2px;
            background: linear-gradient(90deg, rgba(200,182,193,0.0), rgba(200,182,193,0.8), rgba(200,182,193,0.0));
            margin: 0 auto 20px;
            animation: fadeInUp 0.8s ease-out 0.3s both;
        }

        .description {
            font-size: 0.95em;
            line-height: 1.4;
            margin-bottom: 25px;
            opacity: 0.85;
            animation: fadeInUp 0.8s ease-out 0.4s both;
            color: rgba(255, 255, 255, 0.8);
        }

        .button-group {
            display: flex;
            flex-direction: column;
            gap: 12px;
            animation: slideInLeft 0.8s ease-out 0.5s both;
            margin-bottom: 20px;
        }

        .btn {
            display: inline-block;
            padding: 12px 30px;
            font-size: 0.9em;
            font-weight: 700;
            text-decoration: none;
            border: none;
            border-radius: 10px;
            cursor: pointer;
            letter-spacing: 1px;
            transition: all 0.3s ease;
            text-transform: uppercase;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.3);
        }

        .btn-primary {
            background: linear-gradient(90deg, #C8B6C1 0%, #b091a1 100%);
            color: #281E48;
        }

        .btn-primary:hover {
            background: linear-gradient(90deg, #b091a1 0%, #9a7a8f 100%);
            box-shadow: 0 6px 25px rgba(200,182,193,0.4);
            transform: translateY(-3px);
        }

        .btn-secondary {
            background: rgba(200,182,193,0.15);
            color: #C8B6C1;
            border: 2px solid #C8B6C1;
            font-size: 0.95em;
            padding: 13px 35px;
        }

        .btn-secondary:hover {
            background: rgba(200,182,193,0.25);
            box-shadow: 0 6px 25px rgba(200,182,193,0.3);
            transform: translateY(-3px);
        }

        .icon {
            margin-right: 8px;
        }

        .feature-section {
            margin-top: 20px;
            padding-top: 20px;
            border-top: 1px solid rgba(200,182,193,0.2);
            animation: fadeInUp 0.8s ease-out 0.6s both;
        }

        .features {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(150px, 1fr));
            gap: 15px;
            margin-top: 15px;
        }

        .feature-card {
            padding: 18px;
            background: rgba(200,182,193,0.08);
            border-radius: 12px;
            border: 1px solid rgba(200,182,193,0.2);
            transition: all 0.3s ease;
        }

        .feature-card:hover {
            background: rgba(200,182,193,0.15);
            border-color: #C8B6C1;
            transform: translateY(-5px);
            box-shadow: 0 10px 30px rgba(200,182,193,0.15);
        }

        .feature-icon {
            font-size: 2em;
            margin-bottom: 10px;
            color: #C8B6C1;
        }

        .feature-title {
            font-size: 0.95em;
            font-weight: 700;
            margin-bottom: 8px;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        .feature-text {
            font-size: 0.8em;
            opacity: 0.8;
            line-height: 1.4;
        }

        @media (max-width: 768px) {
            .title {
                font-size: 2em;
                letter-spacing: 2px;
            }

            .subtitle {
                font-size: 0.85em;
                letter-spacing: 1.5px;
            }

            .button-group {
                flex-direction: column;
            }

            .btn {
                width: 100%;
            }

            .features {
                grid-template-columns: 1fr;
            }

            .container {
                padding: 15px;
            }
        }
    </style>
</head>
<body>

    <div class="container">
        <div class="header">
            <div class="subtitle">SELAMAT DATANG KE</div>
            <h1 class="title">Undian Kageyama</h1>
            <div class="separator"></div>
        </div>

        <div class="description">
            Sistem Pemilihan Calon dengan Antarmuka Modern dan Aman
        </div>

        <div class="button-group">
            <a href="login.php" class="btn btn-primary">
                <i class="fas fa-sign-in-alt icon"></i>LOG MASUK PENGGUNA
            </a>
            <a href="borang_loginAdmin.php" class="btn btn-secondary">
                <i class="fas fa-user-shield icon"></i>ADMIN LOGIN
            </a>
        </div>

        <div class="feature-section">
            <h2 style="font-size: 1.5em; letter-spacing: 2px; text-transform: uppercase;">Fitur Utama</h2>
            <div class="features">
                <div class="feature-card">
                    <div class="feature-icon">
                        <i class="fas fa-vote-yea"></i>
                    </div>
                    <div class="feature-title">Pengundian</div>
                    <div class="feature-text">Pilih calon pilihan anda dengan mudah dan aman</div>
                </div>
                <div class="feature-card">
                    <div class="feature-icon">
                        <i class="fas fa-chart-bar"></i>
                    </div>
                    <div class="feature-title">Keputusan</div>
                    <div class="feature-text">Lihat hasil pengundian secara real-time</div>
                </div>
                <div class="feature-card">
                    <div class="feature-icon">
                        <i class="fas fa-shield-alt"></i>
                    </div>
                    <div class="feature-title">Keamanan</div>
                    <div class="feature-text">Data anda dilindungi dengan sistem keamanan terkini</div>
                </div>
            </div>
        </div>
    </div>

    <?php include __DIR__ . '/footer.php'; ?>

</body>
</html>