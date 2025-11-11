<?php
include 'views/header.php';
?>

<h2>📊 Statistik Gaji per Departemen</h2>
<p style="color:#666; margin-bottom:1rem;">Menggunakan fungsi <code>AVG()</code>, <code>MAX()</code>, <code>MIN()</code>, dan <code>GROUP BY</code>.</p>

<table class="data-table">
    <thead>
        <tr>
            <th>Departemen</th>
            <th>Rata-rata Gaji</th>
            <th>Gaji Terendah</th>
            <th>Gaji Tertinggi</th>
            
        </tr>
    </thead>
    <tbody>
        <?php
        $query = "SELECT department, ROUND(AVG(salary)) AS avg_salary,
                         MAX(salary) AS max_salary, MIN(salary) AS min_salary
                  FROM employees GROUP BY department ORDER BY department";
        $stmt = $db->prepare($query);
        $stmt->execute();
        while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
            echo "<tr>
                    <td>{$row['department']}</td>
                    <td>Rp " . number_format($row['avg_salary'], 0, ',', '.') . "</td>
                    <td>Rp " . number_format($row['min_salary'], 0, ',', '.') . "</td>
                    <td>Rp " . number_format($row['max_salary'], 0, ',', '.') . "</td>
                 </tr>";
        }
        ?>
    </tbody>
</table>

<?php include 'views/footer.php'; ?>
