<?php
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Borang Tambah Calon</title>
    <style>
        :root { 
            --sidebar-width: 280px; 
            --dark-purple: #281E48;
            --mauve: #C8B6C1;
            --accent: #cbb2be;
        }

        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: url('aizen.png') no-repeat center center fixed;
            background-size: cover;
            background-color: #281E48;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        @keyframes fadeInDown {
            from { opacity: 0; transform: translateY(-20px); }
            to { opacity: 1; transform: translateY(0); }
        }
        @keyframes fadeInUp {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }
        @keyframes slideInRight {
            from { opacity: 0; transform: translateX(30px); }
            to { opacity: 1; transform: translateX(0); }
        }

        body::before {
            content: '';
            position: fixed;
            top: 0; left: 0; right: 0; bottom: 0;
            background: rgba(0,0,0,0.35);
            z-index: 0;
        }

        #mainbody {
            background: rgba(0,0,0,0.4);
            backdrop-filter: blur(8px);
            padding: 2.5rem 2rem;
            margin: 2.5rem;
            border-radius: 0.75rem;
            max-width: 32.5rem;
            min-height: auto;
            box-shadow: 0 0.5rem 2rem rgba(0,0,0,0.4);
            border: 0.0625rem solid rgba(200,182,193,0.2);
            position: relative;
            z-index: 1;
            animation: slideInRight 0.6s ease-out;
            color: white;
        }

        #tajuk {
            font-size: 1.75rem;
            font-weight: bold;
            text-align: center;
            margin-bottom: 0.5rem;
            text-transform: uppercase;
            letter-spacing: 1px;
            animation: fadeInDown 0.5s ease-out;
        }

        .subtitle {
            text-align: center;
            font-size: 0.8125rem;
            color: #ddd;
            margin-bottom: 1.25rem;
            animation: fadeInDown 0.5s ease-out 0.1s both;
        }

        .separator {
            height: 0.125rem;
            background: linear-gradient(90deg, rgba(200,182,193,0.95), rgba(200,182,193,0.35));
            margin: 1rem 0 1.5rem 0;
            border-radius: 0.375rem;
            box-shadow: 0 0.125rem 0.5rem rgba(0,0,0,0.25) inset;
        }

        .form-group {
            margin-bottom: 1.125rem;
            animation: fadeInUp 0.5s ease-out backwards;
        }
        .form-group:nth-child(2) { animation-delay: 0.15s; }
        .form-group:nth-child(3) { animation-delay: 0.2s; }
        .form-group:nth-child(4) { animation-delay: 0.25s; }

        label {
            display: block;
            font-weight: 600;
            margin-bottom: 0.5rem;
            color: #e8e8e8;
            font-size: 0.875rem;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        input[type="text"], input[type="file"] {
            width: 100%;
            padding: 0.75rem 0.875rem;
            border: 0.125rem solid rgba(200,182,193,0.3);
            border-radius: 0.5rem;
            font-size: 0.875rem;
            background: rgba(0,0,0,0.3);
            color: white;
            transition: all 0.3s ease;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        input[type="text"]::placeholder,
        input[type="file"]::placeholder {
            color: #999;
        }

        input[type="text"]:focus,
        input[type="file"]:focus {
            border-color: rgba(200,182,193,0.8);
            background: rgba(0,0,0,0.5);
            box-shadow: 0 0 12px rgba(200,182,193,0.2);
            outline: none;
        }

        input[type="file"] {
            padding: 0.625rem 0.75rem;
        }

        input[type="file"]::file-selector-button {
            padding: 0.5rem 1rem;
            margin-right: 0.75rem;
            background: var(--mauve);
            color: var(--dark-purple);
            border: none;
            border-radius: 0.375rem;
            cursor: pointer;
            font-weight: 600;
            transition: all 0.3s ease;
        }

        input[type="file"]::file-selector-button:hover {
            background: #d4c7ce;
            transform: translateY(-0.125rem);
            box-shadow: 0 0.25rem 0.75rem rgba(0,0,0,0.3);
        }

        .button-group {
            display: flex;
            gap: 0.75rem;
            margin-top: 1.75rem;
            animation: fadeInUp 0.5s ease-out 0.3s both;
        }

        input[type="submit"],
        .btn-cancel {
            flex: 1;
            padding: 0.8125rem 1.25rem;
            border: none;
            border-radius: 0.5rem;
            font-size: 0.875rem;
            font-weight: bold;
            cursor: pointer;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        input[type="submit"] {
            background: linear-gradient(135deg, var(--mauve) 0%, #b091a1 100%);
            color: var(--dark-purple);
            box-shadow: 0 0.25rem 0.75rem rgba(200,182,193,0.3);
        }

        input[type="submit"]:hover {
            transform: translateY(-0.1875rem);
            box-shadow: 0 0.375rem 1.25rem rgba(200,182,193,0.4);
            background: linear-gradient(135deg, #d4c7ce 0%, #c4a5b5 100%);
        }

        input[type="submit"]:active {
            transform: translateY(-0.0625rem);
        }

        .btn-cancel {
            background: transparent;
            border: 0.125rem solid rgba(200,182,193,0.5);
            color: rgba(200,182,193,0.9);
        }

        .btn-cancel:hover {
            background: rgba(200,182,193,0.1);
            border-color: rgba(200,182,193,0.8);
            transform: translateY(-0.125rem);
        }

        .info-text {
            font-size: 0.75rem;
            color: #aaa;
            margin-top: 0.5rem;
        }

        @media (max-width: 768px) {
            #mainbody {
                margin-left: 20px;
                margin-right: 20px;
                max-width: 100%;
                padding: 30px 20px;
            }
            .button-group {
                flex-direction: column;
            }
        }

        table {
            display: none;
        }
    </style>
    <link rel="stylesheet" href="scale.css">
</head>
<body>
<?php include("nav.php"); ?>
<div id="mainbody">
    <form action="proses_calon.php" method="POST" enctype="multipart/form-data">
        <div id="tajuk">Tambah Calon</div>
        <div class="subtitle">Borang Pendaftaran Calon Baru</div>
        <div class="separator"></div>

        <div class="form-group">
            <label for="id">ID Calon</label>
            <input type="text" id="id" name="id" placeholder="Cth: C001" required>
            <div class="info-text">Masukkan ID unik untuk calon ini</div>
        </div>

        <div class="form-group">
            <label for="nama">Nama Calon</label>
            <input type="text" id="nama" name="nama" placeholder="Nama penuh calon" required>
            <div class="info-text">Sila masukkan nama lengkap</div>
        </div>

        <div class="form-group">
            <label for="gmbr">Gambar Calon</label>
            <input type="file" id="gmbr" name="gmbr" accept=".png, .jpg, .jpeg" required>
            <div class="info-text">Format: PNG, JPG, atau JPEG (Maksimum 5MB)</div>
        </div>

        <div class="button-group">
            <input type="submit" name="simpan" value="SIMPAN CALON">
            <a href="calon.php" class="btn-cancel" style="text-decoration:none;display:flex;align-items:center;justify-content:center;">BATAL</a>
        </div>
    </form>
</div>
<?php include __DIR__ . '/footer.php'; ?>
<script src="scale.js"></script>
</body>
</html>