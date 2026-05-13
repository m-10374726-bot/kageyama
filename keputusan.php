<?php
session_start();
include("db_conn.php");
?>
<html>
<head>
<style>
    :root {
        --sidebar-width: 280px;
        --dark-purple: #2a1b47;
        --progress-bg: #1f2937;
        --progress-fill-start: #3dd6e6;
        --progress-fill-end: #1d4ed8;
    }

    @keyframes fadeInDown {
        from { opacity: 0; transform: translateY(-20px); }
        to { opacity: 1; transform: translateY(0); }
    }
    @keyframes slideInLeft {
        from { opacity: 0; transform: translateX(-30px); }
        to { opacity: 1; transform: translateX(0); }
    }
    @keyframes slideInUp {
        from { opacity: 0; transform: translateY(30px); }
        to { opacity: 1; transform: translateY(0); }
    }
    @keyframes scaleIn {
        from { opacity: 0; transform: scale(0.95); }
        to { opacity: 1; transform: scale(1); }
    }

    body {
        margin: 0;
        font-family: sans-serif;
        background-color: var(--dark-purple);
    }
    #mainbody {
        background: url('aizen.png') no-repeat center center fixed;
        background-size: cover;
        background-color: #281E48;
        padding: 1.875rem;
        display: flex;
        flex-direction: column;
        min-height: 85vh;
        color: white;

        margin-left: var(--sidebar-width); 
        width: calc(100% - var(--sidebar-width));
        box-sizing: border-box;
    }
    #tajuk {
        font-size: 2.25rem;
        font-weight: bold;
        text-align: center;
        margin-bottom: 2.5rem;
        text-transform: uppercase;
        text-decoration: underline;
        letter-spacing: 1px;
        animation: slideInLeft 0.6s ease-out;
    }
    .separator {
        height: 0.1875rem;
        border-radius: 0.375rem;
        background: linear-gradient(90deg, rgba(200,182,193,0.95), rgba(200,182,193,0.35));
        margin: 0.75rem auto 1.125rem auto;
        width: 50%;
        box-shadow: 0 0.125rem 0.5rem rgba(0,0,0,0.25) inset;
    }
    .result-item {
        display: flex;
        align-items: center;
        margin-bottom: 1.5625rem;
        padding: 0.625rem;
        transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        animation: slideInUp 0.5s ease-out backwards;
    }
    .result-item:nth-child(1) { animation-delay: 0.1s; }
    .result-item:nth-child(2) { animation-delay: 0.2s; }
    .result-item:nth-child(3) { animation-delay: 0.3s; }
    .result-item:nth-child(4) { animation-delay: 0.4s; }
    .result-item:nth-child(5) { animation-delay: 0.5s; }
    .result-item:nth-child(n+6) { animation-delay: 0.6s; }
    .result-item:hover {
        transform: translateX(0.5rem);
        background: rgba(255, 255, 255, 0.05);
        border-radius: 0.375rem;
    }
    .rank-num {
        font-size: 1.75rem;
        font-weight: bold;
        margin-right: 1.25rem;
        min-width: 1.875rem;
        transition: all 0.3s ease;
    }
    .result-item:hover .rank-num {
        color: #ffeb3b;
        transform: scale(1.2);
    }
    .candidate-img-container {
        width: 5rem;
        height: 5rem;
        border-radius: 50%;
        overflow: hidden;
        margin-right: 1.5625rem;
        border: 0.1875rem solid rgba(255, 255, 255, 0.2);
        flex-shrink: 0;
        transition: all 0.3s ease;
    }
    .result-item:hover .candidate-img-container {
        transform: scale(1.1);
        border-color: rgba(255, 235, 59, 0.5);
    }
    .candidate-img-container img {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }
    .progress-track {
        flex-grow: 1;
        background-color: var(--progress-bg);
        height: 2.1875rem;
        border-radius: 1.25rem;
        overflow: hidden;
        box-shadow: inset 0 0.125rem 0.3125rem rgba(0,0,0,0.3);
    }
    .progress-fill {
        height: 100%;
        background: linear-gradient(to right, var(--progress-fill-start), var(--progress-fill-end));
        border-radius: 1.25rem;
        display: flex;
        transition: width 0.6s cubic-bezier(0.25, 0.46, 0.45, 0.94);
        align-items: center;
        justify-content: center;
        transition: width 0.5s ease-in-out;
    }
    .percentage-text {
        color: white;
        font-weight: bold;
        font-size: 1rem;
        text-shadow: 0.0625rem 0.0625rem 0.125rem rgba(0,0,0,0.5);
    }

    .candidate-name {
        font-size: 1.125rem;
        font-weight: bold;
        margin-right: 1.125rem;
        color: white;
        text-transform: uppercase;
        min-width: 12.5rem;
    }
    .error-msg {
        color: #ff6b6b;
        text-align: center;
        font-weight: bold;
        background: rgba(0,0,0,0.5);
        padding: 10px;
        border-radius: 5px;
    }
    @media (max-width: 768px) {
        #mainbody {
             margin-left: 0;
             width: 100%;
        }
        .candidate-img-container { width: 60px; height: 60px; margin-right: 15px; }
        .rank-num { font-size: 24px; margin-right: 10px; }
    }
</style>
</head>
<body>
<?php include("nav.php"); ?>
<div id="mainbody">
    <div id="tajuk">KEPUTUSAN UNDIAN</div>
    <div class="separator" aria-hidden="true"></div>
    <?php
    $totalQuery = "SELECT COUNT(*) as total_votes FROM undian";
    $totalResult = mysqli_query($conn, $totalQuery);
    $totalRow = mysqli_fetch_assoc($totalResult);
    $totalVotes = ($totalRow['total_votes'] > 0) ? $totalRow['total_votes'] : 1;
    $query = "SELECT T.namacalon, 
                     T.gambarcalon, 
                     COUNT(U.idcalon) AS jumlah_undi 
              FROM calon AS T
              LEFT JOIN undian AS U ON T.idcalon = U.idcalon 
              GROUP BY T.idcalon, T.namacalon, T.gambarcalon
              ORDER BY jumlah_undi DESC";

    $result = mysqli_query($conn, $query);
    if (!$result) {
        echo "<p class='error-msg'>SQL Error: " . mysqli_error($conn) . "</p>";
        echo "<p align='center' style='color:#ccc;'>Please make sure your 'calon' table has an image column (e.g., 'gambarcalon').</p>";
    } 
    else {
        if (mysqli_num_rows($result) > 0) {
            $rank = 1;
            
            while ($row = mysqli_fetch_assoc($result)) {
                $voteCount = $row['jumlah_undi'];
                $percentage = round(($voteCount / $totalVotes) * 100, 1);

                $filename = isset($row['gambarcalon']) ? basename($row['gambarcalon']) : '';
                $fileSystemPath = __DIR__ . '/gambar/' . $filename;
                if ($filename && file_exists($fileSystemPath)) {
                    $imagePath = 'gambar/' . rawurlencode($filename);
                } else {
                    $localPlaceholder = __DIR__ . '/gambar/placeholder.png';
                    if (file_exists($localPlaceholder)) {
                        $imagePath = 'gambar/placeholder.png';
                    } else {
                        $imagePath = 'https://via.placeholder.com/80/cccccc/ffffff?text=No+Img';
                    }
                }
                ?>
                <div class="result-item">
                    <div class="rank-num"><?php echo $rank; ?>.</div>

                    <div class="candidate-img-container">
                        <img src="<?php echo $imagePath; ?>" onerror="this.onerror=null;this.src='gambar/placeholder.png';" 
                        alt="<?php echo htmlspecialchars($row['namacalon']); ?>">
                    </div>

                    <div class="candidate-name"><?php echo htmlspecialchars($row['namacalon']); ?></div>

                    <div class="progress-track">
                        <?php if ($voteCount > 0) { ?>
                            <div class="progress-fill" style="width: <?php echo $percentage; ?>%;">
                                <span class="percentage-text"><?php echo $percentage; ?>% (<?php echo $voteCount; ?> undi)</span>
                            </div>
                        <?php } else { ?>
                            <div style="display: flex; align-items: center; padding-left: 15px;">
                                <span class="percentage-text" style="color: #888;">0% (0 undi)</span>
                            </div>
                        <?php } ?>
                    </div>
                </div>

                <?php
                $rank++;
            }
        } else {
            echo "<center><p>Tiada calon didaftarkan.</p></center>";
        }
    }
    ?>
</div>

<?php 
include("footer.php"); 
?>

<?php
if (isset($conn)) {
    mysqli_close($conn);
}
?>
</body>
</html>     