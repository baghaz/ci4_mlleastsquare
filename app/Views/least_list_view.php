<?php
// Format coefficients untuk display
$coefficientsArray = [];
if (isset($coefficients) && is_array($coefficients)) {
    foreach ($coefficients as $coef) {
        if (is_array($coef)) {
            $coefficientsArray = array_merge($coefficientsArray, $coef);
        } else {
            $coefficientsArray[] = $coef;
        }
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Data Least Square</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            padding: 20px;
        }

        .container {
            max-width: 1200px;
            margin: 0 auto;
            background: white;
            border-radius: 10px;
            box-shadow: 0 10px 40px rgba(0, 0, 0, 0.2);
            padding: 40px;
        }

        h1 {
            color: #333;
            margin-bottom: 10px;
            font-size: 28px;
        }

        .subtitle {
            color: #666;
            margin-bottom: 30px;
            font-size: 14px;
        }

        .nav-links {
            text-align: center;
            margin-bottom: 30px;
            padding-bottom: 20px;
            border-bottom: 2px solid #f0f0f0;
        }

        .nav-links a {
            display: inline-block;
            margin: 0 10px;
            padding: 8px 16px;
            background: #667eea;
            color: white;
            text-decoration: none;
            border-radius: 5px;
            font-size: 14px;
            transition: background 0.3s;
        }

        .nav-links a:hover {
            background: #764ba2;
        }

        .error {
            background: #fee;
            border: 1px solid #fcc;
            color: #c33;
            padding: 12px;
            border-radius: 5px;
            text-align: center;
        }

        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 20px;
            margin-bottom: 30px;
        }

        .stat-card {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 20px;
            border-radius: 10px;
            text-align: center;
        }

        .stat-label {
            font-size: 12px;
            text-transform: uppercase;
            letter-spacing: 1px;
            opacity: 0.9;
            margin-bottom: 10px;
        }

        .stat-value {
            font-size: 24px;
            font-weight: bold;
            word-break: break-all;
        }

        .coefficients-section {
            background: #f9f9f9;
            padding: 20px;
            border-radius: 10px;
            margin-bottom: 30px;
            border-left: 4px solid #667eea;
        }

        .coefficients-section h3 {
            color: #333;
            margin-bottom: 15px;
            font-size: 16px;
        }

        .coefficients-list {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(150px, 1fr));
            gap: 10px;
        }

        .coefficient-item {
            background: white;
            padding: 12px;
            border-radius: 5px;
            border: 1px solid #e0e0e0;
            text-align: center;
        }

        .coefficient-label {
            font-size: 12px;
            color: #666;
            margin-bottom: 5px;
        }

        .coefficient-value {
            font-size: 14px;
            font-weight: bold;
            color: #333;
            word-break: break-all;
        }

        .table-section {
            margin-top: 30px;
        }

        .table-section h3 {
            color: #333;
            margin-bottom: 15px;
            font-size: 18px;
        }

        .table-wrapper {
            overflow-x: auto;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
        }

        table {
            width: 100%;
            border-collapse: collapse;
            background: white;
        }

        thead {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
        }

        th {
            padding: 15px;
            text-align: left;
            font-weight: 600;
            font-size: 13px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        td {
            padding: 12px 15px;
            border-bottom: 1px solid #f0f0f0;
            font-size: 13px;
        }

        tbody tr:hover {
            background: #f9f9f9;
        }

        tbody tr:nth-child(even) {
            background: #fafafa;
        }

        .id-cell {
            font-weight: 600;
            color: #667eea;
        }

        .diagnosis-cell {
            font-weight: 600;
        }

        .prediction-cell {
            background: #e8f5e9;
            border-radius: 5px;
            padding: 8px 12px;
            font-weight: 600;
            color: #2e7d32;
        }

        .actual-cell {
            background: #f3e5f5;
            border-radius: 5px;
            padding: 8px 12px;
            font-weight: 600;
            color: #6a1b9a;
        }

        .no-data {
            text-align: center;
            padding: 40px;
            color: #999;
        }

        .info-box {
            background: #fffbf0;
            border-left: 4px solid #ff9800;
            padding: 15px;
            border-radius: 5px;
            font-size: 13px;
            color: #666;
            margin-top: 30px;
        }

        .info-box strong {
            color: #333;
        }

        @media (max-width: 768px) {
            .container {
                padding: 20px;
            }

            h1 {
                font-size: 24px;
            }

            .stats-grid {
                grid-template-columns: 1fr;
            }

            .table-wrapper {
                font-size: 12px;
            }

            th, td {
                padding: 10px;
            }

            .coefficients-list {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>📊 Daftar Data Least Square</h1>
        <p class="subtitle">Semua data dengan prediksi otomatis</p>

        <div class="nav-links">
            <a href="<?= base_url('leastsquare') ?>">Form Input</a>
            <a href="<?= base_url('leastsquare/leastview') ?>">Lihat Semua Data</a>
            <a href="<?= base_url('csv-upload') ?>" class="import-btn">Import CSV</a>
        </div>
        



        <?php if (isset($error)): ?>
            <div class="error">
                ⚠️ <?= $error ?>
            </div>
        <?php elseif (empty($data)): ?>
            <div class="error">
                ⚠️ Tidak ada data tersedia.
            </div>
        <?php else: ?>
            <div class="stats-grid">
                <div class="stat-card">
                    <div class="stat-label">Total Data</div>
                    <div class="stat-value"><?= count($data) ?></div>
                </div>

                <div class="stat-card">
                    <div class="stat-label">📌 Intercept (b₀)</div>
                    <div class="stat-value" style="font-size: 18px;"><?= number_format((float)($intercept ?? 0), 6) ?></div>
                    <div style="font-size: 11px; margin-top: 8px; opacity: 0.9;">dari $regression->getIntercept()</div>
                </div>
            </div>

            <!-- Output Lengkap dari Ketiga Method -->
            <div class="coefficients-section" style="background: linear-gradient(135deg, #e3f2fd 0%, #f3e5f5 100%); border-left: 4px solid #667eea;">
                <h3 style="color: #333; margin-bottom: 20px;">📊 Output Lengkap Model Regresi</h3>
                
                <!-- 1. Predict -->
                <div style="background: white; padding: 20px; border-radius: 8px; margin-bottom: 15px; border-left: 4px solid #4caf50;">
                    <div style="font-weight: 600; color: #333; margin-bottom: 10px;">1️⃣ $regression->predict()</div>
                    <div style="font-size: 13px; color: #666; margin-bottom: 10px;">Nilai prediksi untuk setiap data dalam dataset:</div>
                    <div class="coefficients-list">
                        <?php 
                        $predictCount = 0;
                        foreach ($data as $row): 
                            if ($predictCount < 5): // Tampilkan 5 prediksi pertama
                        ?>
                            <div class="coefficient-item" style="background: #f0f7ff;">
                                <div class="coefficient-label">Data <?= $row['id'] ?></div>
                                <div class="coefficient-value"><?= number_format((float)$row['predicted_diagnosis'], 4) ?></div>
                            </div>
                        <?php 
                            $predictCount++;
                            endif;
                        endforeach; 
                        if (count($data) > 5):
                        ?>
                            <div class="coefficient-item" style="background: #f0f7ff; text-align: center;">
                                <div class="coefficient-label">... dan <?= count($data) - 5 ?> data lainnya</div>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>

                <!-- 2. Intercept -->
                <div style="background: white; padding: 20px; border-radius: 8px; margin-bottom: 15px; border-left: 4px solid #2196f3;">
                    <div style="font-weight: 600; color: #333; margin-bottom: 10px;">2️⃣ $regression->getIntercept()</div>
                    <div style="font-size: 13px; color: #666; margin-bottom: 10px;">Nilai konstanta (b₀) dalam persamaan regresi:</div>
                    <div style="font-size: 20px; font-weight: bold; color: #2196f3; padding: 15px; background: #f0f7ff; border-radius: 5px;">
                        <?= number_format((float)($intercept ?? 0), 8) ?>
                    </div>
                    <div style="font-size: 12px; color: #999; margin-top: 10px;">Formula: Y = b₀ + b₁X₁ + b₂X₂ + ... + bₙXₙ</div>
                </div>

                <!-- 3. Coefficients -->
                <div style="background: white; padding: 20px; border-radius: 8px; border-left: 4px solid #ff9800;">
                    <div style="font-weight: 600; color: #333; margin-bottom: 10px;">3️⃣ $regression->getCoefficients()</div>
                    <div style="font-size: 13px; color: #666; margin-bottom: 10px;">Nilai slope (b₁, b₂, ...) untuk setiap variabel independen:</div>
                    <?php if (!empty($coefficientsArray)): ?>
                        <div class="coefficients-list">
                            <?php foreach ($coefficientsArray as $index => $coef): ?>
                                <div class="coefficient-item" style="background: #fff3e0;">
                                    <div class="coefficient-label">b<?= $index + 1 ?></div>
                                    <div class="coefficient-value"><?= number_format((float)$coef, 8) ?></div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    <?php endif; ?>
                </div>
            </div>

            <div class="table-section">
                <h3>📋 Data dengan Prediksi</h3>
                <div class="table-wrapper">
                    <table>
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Diagnosis Aktual</th>
                                <th>Prediksi</th>
                                <th>Selisih</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($data as $row): ?>
                                <tr>
                                    <td class="id-cell"><?= $row['id'] ?></td>
                                    <td class="actual-cell"><?= number_format((float)$row['actual_diagnosis'], 2) ?></td>
                                    <td class="prediction-cell"><?= number_format((float)$row['predicted_diagnosis'], 8) ?></td>
                                    <td><?= number_format(abs((float)$row['actual_diagnosis'] - (float)$row['predicted_diagnosis']), 8) ?></td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>

            <div class="info-box">
                <strong>ℹ️ Penjelasan:</strong><br>
                • <strong>ID:</strong> Identitas data (tidak digunakan dalam perhitungan)<br>
                • <strong>Diagnosis Aktual:</strong> Nilai target asli dari database<br>
                • <strong>Prediksi:</strong> Hasil prediksi dari model regresi least square<br>
                • <strong>Selisih:</strong> Perbedaan antara nilai aktual dan prediksi<br>
                • <strong>Koefisien:</strong> Parameter model regresi untuk setiap variabel independen
            </div>
        <?php endif; ?>
    </div>
</body>
</html>
