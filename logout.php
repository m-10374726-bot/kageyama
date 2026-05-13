<?php
session_start();
if (isset($_POST['confirm_logout'])) {
    session_unset();
    session_destroy();
    header('Location: login.php');
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Log Keluar</title>
    <style>
        body {
            margin: 0;
            padding: 0;
            min-height: 100vh;
            width: 100vw;
            background: url('aizen.png') center center/cover no-repeat fixed;
            display: flex;
            align-items: center;
            justify-content: center;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        .logout-container {
            background: rgba(40, 30, 72, 0.85);
            border-radius: 18px;
            box-shadow: 0 8px 32px rgba(0,0,0,0.25);
            padding: 48px 36px 36px 36px;
            display: flex;
            flex-direction: column;
            align-items: center;
            animation: fadeSlideIn 0.5s ease;
            min-width: 340px;
        }
        .logout-title {
            color: #fff;
            font-size: 2.1rem;
            font-weight: 700;
            margin-bottom: 18px;
            letter-spacing: 1px;
            text-align: center;
        }
        .logout-message {
            color: #C8B6C1;
            font-size: 1.15rem;
            margin-bottom: 38px;
            text-align: center;
        }
        .logout-actions {
            display: flex;
            gap: 24px;
            width: 100%;
            justify-content: center;
        }
        .logout-btn, .cancel-btn {
            padding: 14px 38px;
            font-size: 1.1rem;
            font-weight: 600;
            border-radius: 8px;
            border: none;
            cursor: pointer;
            transition: background 0.2s, color 0.2s, transform 0.2s;
        }
        .logout-btn {
            background: linear-gradient(90deg, #C8B6C1 0%, #281E48 100%);
            color: #fff;
        }
        .logout-btn:hover {
            background: linear-gradient(90deg, #281E48 0%, #C8B6C1 100%);
            color: #fff;
            transform: translateY(-2px);
        }
        .cancel-btn {
            background: rgba(200, 182, 193, 0.15);
            color: #fff;
            border: 1px solid #C8B6C1;
        }
        .cancel-btn:hover {
            background: rgba(200, 182, 193, 0.35);
            color: #fff;
            transform: translateY(-2px);
        }
        @keyframes fadeSlideIn {
            from { opacity: 0; transform: translateY(40px); }
            to { opacity: 1; transform: translateY(0); }
        }
    </style>
</head>
<body>
    <form method="post" class="logout-container">
        <div class="logout-title">Log Keluar</div>
        <div class="logout-message">Adakah anda pasti ingin log keluar?</div>
        <div class="logout-actions">
            <button type="submit" name="confirm_logout" class="logout-btn">Ya, Log Keluar</button>
            <a href="utama.php" class="cancel-btn" style="text-decoration:none;display:inline-block;line-height:normal;">Batal</a>
        </div>
    </form>
</body>
</html>

