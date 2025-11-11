<?php
/**
 * FILE: views/employee_overview.php
 * FUNGSI: Menampilkan ringkasan data karyawan
 * Gunakan fungsi agregat: COUNT(), SUM(), AVG()
 */

include 'views/header.php';

// Query PostgreSQL untuk mengambil data ringkasan
$query = "
    SELECT 
        COUNT(*) AS total_karyawan,
        SUM(salary) AS total_gaji_bulanan,
        ROUND(AVG(EXTRACT(YEAR FROM AGE(CURRENT_DATE, hire_date))), 2) AS rata_masa_kerja
    FROM employees
";

$stmt = $db->prepare($query);
$stmt->execute();
$data = $stmt->fetch(PDO::FETCH_ASSOC);
?>

<h2>👥 Ringkasan Karyawan</h2>

<p style="margin-bottom: 1rem; color: #555;">
    Halaman ini menampilkan total jumlah karyawan, total gaji per bulan, dan rata-rata masa kerja di perusahaan.
</p>

<div class="dashboard-cards">
    <div class="card">
        <h3>👤 Total Karyawan</h3>
        <div class="number">
            <?php echo $data['total_karyawan']; ?> orang
        </div>
    </div>

    <div class="card">
        <h3>💰 Total Gaji Per Bulan</h3>
        <div class="number">
            Rp <?php echo number_format($data['total_gaji_bulanan'], 0, ',', '.'); ?>
        </div>
    </div>

    <div class="card">
        <h3>⏳ Rata-rata Masa Kerja</h3>
        <div class="number">
            <?php echo $data['rata_masa_kerja']; ?> tahun
        </div>
    </div>
</div>

<?php include 'views/footer.php'; ?>
