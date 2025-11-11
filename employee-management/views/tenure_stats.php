<?php
/**
 * FILE: views/tenure_stats.php
 * FUNGSI: Menampilkan jumlah karyawan berdasarkan masa kerja
 * Kategori: Junior (<1 tahun), Middle (1–3 tahun), Senior (>3 tahun)
 */

include 'views/header.php';

// Query menghitung masa kerja karyawan
$query = "
    SELECT 
        CASE
            WHEN EXTRACT(YEAR FROM AGE(CURRENT_DATE, hire_date)) < 1 THEN 'Junior (<1 tahun)'
            WHEN EXTRACT(YEAR FROM AGE(CURRENT_DATE, hire_date)) BETWEEN 1 AND 3 THEN 'Middle (1-3 tahun)'
            ELSE 'Senior (>3 tahun)'
        END AS kategori_masa_kerja,
        COUNT(*) AS total_employees
    FROM employees
    GROUP BY kategori_masa_kerja
    ORDER BY kategori_masa_kerja
";

$stmt = $db->prepare($query);
$stmt->execute();
$tenure_stats = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<h2>⏳ Statistik Masa Kerja Karyawan</h2>

<p style="margin-bottom: 1rem; color: #555;">
   Data ini dikelompokkan berdasarkan lama masa kerja karyawan di perusahaan.
</p>

<?php if (count($tenure_stats) > 0): ?>
    <table class="data-table">
        <thead>
            <tr>
                <th>Kategori Masa Kerja</th>
                <th>Jumlah Karyawan</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($tenure_stats as $row): ?>
            <tr>
                <td><strong><?php echo htmlspecialchars($row['kategori_masa_kerja']); ?></strong></td>
                <td style="text-align:center;"><?php echo $row['total_employees']; ?> orang</td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
    
  <!-- Visualisasi -->
<div style="margin-top: 2rem;">
    <h3>Visualisasi Jumlah Karyawan per Kategori</h3>
    <?php 
    $max_value = max(array_column($tenure_stats, 'total_employees')); 
    foreach ($tenure_stats as $row): 
    ?>
        <div style="margin: 0.5rem 0;">
            <div style="display:flex;justify-content:space-between;">
                <span><?php echo htmlspecialchars($row['kategori_masa_kerja']); ?></span>
                <span><?php echo $row['total_employees']; ?> orang</span>
            </div>
            <div style="background:#eee;border-radius:4px;height:20px;">
                <div style="
                    background:#27ae60;
                    height:100%;
                    border-radius:4px;
                    width:<?php echo ($row['total_employees'] / $max_value * 100); ?>%
                "></div>
            </div>
        </div>
    <?php endforeach; ?>
</div>
<?php else: ?>
    <p>Tidak ada data masa kerja karyawan yang tersedia.</p>
<?php endif; ?>

<?php include 'views/footer.php'; ?>
