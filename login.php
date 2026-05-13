<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kageyama - Log Masuk Pengguna</title>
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
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            padding: 20px;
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

        @keyframes slideInUp {
            from {
                opacity: 0;
                transform: translateY(30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .container {
            max-width: 450px;
            width: 100%;
            animation: slideInUp 0.6s ease-out;
        }

        .back-link {
            display: inline-block;
            margin-bottom: 20px;
            color: #C8B6C1;
            text-decoration: none;
            font-weight: 600;
            font-size: 0.95em;
            transition: all 0.3s ease;
            letter-spacing: 0.5px;
        }

        .back-link:hover {
            color: #ffffff;
            transform: translateX(-5px);
        }

        @keyframes slideInUp {
            from { opacity:0; transform:translateY(30px); }
            to { opacity:1; transform:translateY(0); }
        }
        .form-card {
            background: rgba(40, 30, 72, 0.6);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(200, 182, 193, 0.2);
            border-radius: 15px;
            padding: 45px 35px 35px 35px;
            box-shadow: 0 8px 32px rgba(0, 0, 0, 0.3);
            animation: slideInUp 0.6s ease-out;
        }

        .form-title {
            font-size: 1.8em;
            font-weight: 900;
            text-align: center;
            margin-bottom: 8px;
            letter-spacing: 1px;
            text-transform: uppercase;
            background: linear-gradient(135deg, #C8B6C1, #ffffff);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        .separator {
            width: 60px;
            height: 2px;
            background: linear-gradient(90deg, rgba(200,182,193,0.0), rgba(200,182,193,0.6));
            margin: 0 auto 30px;
        }

        .form-group {
            margin-bottom: 22px;
            animation: slideInUp 0.6s ease-out;
        }

        .form-group:nth-child(2) { animation-delay: 0.1s; }
        .form-group:nth-child(3) { animation-delay: 0.2s; }

        label {
            display: block;
            margin-bottom: 8px;
            font-weight: 700;
            font-size: 0.95em;
            color: #C8B6C1;
            letter-spacing: 0.5px;
            text-transform: uppercase;
        }

        input[type="text"],
        input[type="password"] {
            width: 100%;
            padding: 12px 15px;
            background: rgba(255, 255, 255, 0.08);
            border: 2px solid rgba(200, 182, 193, 0.3);
            border-radius: 8px;
            color: #ffffff;
            font-size: 0.95em;
            outline: none;
            transition: all 0.3s ease;
            letter-spacing: 0.5px;
        }

        input[type="text"]::placeholder,
        input[type="password"]::placeholder {
            color: rgba(255, 255, 255, 0.4);
        }

        input[type="text"]:focus,
        input[type="password"]:focus {
            background: rgba(255, 255, 255, 0.12);
            border-color: #C8B6C1;
            box-shadow: 0 0 15px rgba(200, 182, 193, 0.2);
        }

        input[type="submit"] {
            width: 100%;
            padding: 13px 0;
            background: linear-gradient(90deg, #C8B6C1 0%, #b091a1 100%);
            color: #281E48;
            border: none;
            border-radius: 8px;
            font-size: 1em;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 1px;
            cursor: pointer;
            margin-top: 15px;
            transition: all 0.3s ease;
            box-shadow: 0 4px 15px rgba(200, 182, 193, 0.25);
        }

        input[type="submit"]:hover {
            background: linear-gradient(90deg, #b091a1 0%, #9a7a8f 100%);
            box-shadow: 0 6px 25px rgba(200, 182, 193, 0.4);
            transform: translateY(-2px);
        }

        input[type="submit"]:active {
            transform: translateY(0);
        }

        .signup-link {
            text-align: center;
            margin-top: 20px;
            padding-top: 20px;
            border-top: 1px solid rgba(200, 182, 193, 0.2);
        }

        .signup-link a {
            color: #C8B6C1;
            text-decoration: none;
            font-weight: 600;
            transition: all 0.3s ease;
        }

        .signup-link a:hover {
            color: #ffffff;
            text-decoration: underline;
        }

        @media (max-width: 600px) {
            .form-card {
                padding: 35px 25px 25px 25px;
            }

            .form-title {
                font-size: 1.5em;
            }

            input[type="text"],
            input[type="password"] {
                padding: 10px 12px;
                font-size: 0.9em;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <a href="index.php" class="back-link">&larr; Kembali</a>
        <div class="form-card">
            <h1 class="form-title">Log Masuk Pengguna</h1>
            <div class="separator"></div>
            <form action="proseslogin.php" method="post">
                <div class="form-group">
                    <label for="idpengguna"><i class="fas fa-user"></i> ID Pengguna</label>
                    <input type="text" id="idpengguna" name="idpengguna" placeholder="Masukkan ID Pengguna" pattern="\d{4}" title="Sila Masukkan 4 Aksara" required />
                </div>
                <div class="form-group">
                    <label for="katalaluanpengguna"><i class="fas fa-lock"></i> Kata Laluan</label>
                    <input type="password" id="katalaluanpengguna" 
                    name="katalaluanpengguna" 
                    placeholder="Masukkan Kata Laluan" pattern=".{5,20}" title="5 hingga 20 aksara sahaja" required />
                </div>
                <input type="submit" name="btnLog2" value="Log Masuk" />
            </form>
            <div class="signup-link">
                <p style="font-size: 0.9em; color: rgba(255, 255, 255, 0.7); margin-bottom: 10px;">Belum ada akaun?</p>
                <a href="borang_daftar.php"><i class="fas fa-user-plus"></i> Daftar Akaun Baharu</a>
            </div>
        </div>
    </div>
    <?php include __DIR__ . '/footer.php'; ?>
</body>
</html>