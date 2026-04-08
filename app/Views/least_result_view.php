<?php
// Format coefficients untuk display
$coefficientsArray = [];
if (is_array($coefficients)) {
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
    <title>Hasil Perhitungan Least Square</title>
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
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 20px;
        }

        .container {
            background: white;
            border-radius: 10px;
            box-shadow: 0 10px 40px rgba(0, 0, 0, 0.2);
            max-width: 700px;
            width: 100%;
            padding: 40px;
        }

        h1 {
            color: #333;
            margin-bottom: 10px;
            text-align: center;
            font-size: 28px;
        }

        .subtitle {
            text-align: center;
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

        .results-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 20px;
            margin-bottom: 30px;
        }

        .result-card {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 25px;
            border-radius: 10px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
            text-align: center;
        }

        .result-card.full {
            grid-column: 1 / -1;
        }

        .result-label {
            font-size: 12px;
            text-transform: uppercase;
            letter-spacing: 1px;
            opacity: 0.9;
            margin-bottom: 10px;
        }

        .result-value {
            font-size: 32px;
            font-weight: bold;
            word-break: break-all;
        }

        .result-value.small {
            font-size: 18px;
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

        .input-data-section {
            background: #f0f7ff;
            padding: 20px;
            border-radius: 10px;
            margin-bottom: 30px;
            border-left: 4px solid #667eea;
        }

        .input-data-section h3 {
            color: #333;
            margin-bottom: 15px;
            font-size: 16px;
        }

        .input-data-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(120px, 1fr));
            gap: 10px;
        }

        .input-item {
            background: white;
            padding: 10px;
            border-radius: 5px;
            border: 1px solid #ddd;
            text-align: center;
        }

        .input-label {
            font-size: 11px;
            color: #666;
            margin-bottom: 5px;
        }

        .input-value {
            font-size: 13px;
            font-weight: bold;
            color: #333;
        }

        .button-group {
            display: flex;
            gap: 10px;
            justify-content: center;
        }

        button, a.btn {
            padding: 12px 30px;
            border: none;
            border-radius: 5px;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s;
            text-decoration: none;
            display: inline-block;
        }

        .btn-back {
            background: #667eea;
            color: white;
            flex: 1;
        }

        .btn-back:hover {
            background: #764ba2;
            transform: translateY(-2px);
            box-shadow: 0 5px 20px rgba(102, 126, 234, 0.4);
        }

        .btn-list {
            background: #f0f0f0;
            color: #333;
            flex: 1;
        }

        .btn-list:hover {
            background: #e0e0e0;
        }

        .info-box {
            background: #fffbf0;
            border-left: 4px solid #ff9800;
            padding: 15px;
            border-radius: 5px;
            font-size: 13px;
            color: #666;
            margin-top: 20px;
        }

        .info-box strong {
            color: #333;
        }

        @media (max-width: 600px) {
            .results-grid {
                grid-template-columns: 1fr;
            }

            .container {
                padding: 20px;
            }

            h1 {
                font-size: 24px;
            }

            .result-value {
                font-size: 24px;
            }

            .button-group {
                flex-direction: column;
            }

            .coefficients-list {
                grid-template-columns: 1fr;
            }

            .input-data-grid {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>✅ Hasil Perhitungan</h1>
        <p class="subtitle">Hasil analisis regresi least square</p>

        <div class="nav-links">
            <a href="<?= base_url('leastsquare') ?>">Form Input</a>
            <a href="<?= base_url('leastsquare/leastview') ?>">Lihat Semua Data</a>
            <a href="<?= base_url('csv-upload') ?>" class="import-btn">Import CSV</a>
        </div>

        <!-- Output Lengkap dari Ketiga Method -->
        <div style="background: linear-gradient(135deg, #e3f2fd 0%, #f3e5f5 100%); padding: 30px; border-radius: 10px; margin-bottom: 30px;">
            <h2 style="color: #333; margin-bottom: 25px; text-align: center;">📊 Output Lengkap Model Regresi</h2>
            
            <!-- 1. Predict -->
            <div style="background: white; padding: 25px; border-radius: 8px; margin-bottom: 20px; border-left: 5px solid #4caf50; box-shadow: 0 2px 8px rgba(0,0,0,0.1);">
                <div style="font-weight: 700; color: #333; margin-bottom: 15px; font-size: 16px;">1️⃣ $regression->predict()</div>
                <div style="font-size: 13px; color: #666; margin-bottom: 15px;">Nilai prediksi diagnosis berdasarkan data input:</div>
                <div style="font-size: 32px; font-weight: bold; color: #4caf50; padding: 20px; background: #f1f8f4; border-radius: 8px; text-align: center;">
                    <?= number_format($prediction, 6) ?>
                </div>
                <div style="font-size: 12px; color: #999; margin-top: 10px; text-align: center;">
                    Interpretasi: Nilai prediksi diagnosis (0 = B/Benign, 1 = M/Malignant)
                </div>
            </div>

            <!-- 2. Intercept -->
            <div style="background: white; padding: 25px; border-radius: 8px; margin-bottom: 20px; border-left: 5px solid #2196f3; box-shadow: 0 2px 8px rgba(0,0,0,0.1);">
                <div style="font-weight: 700; color: #333; margin-bottom: 15px; font-size: 16px;">2️⃣ $regression->getIntercept()</div>
                <div style="font-size: 13px; color: #666; margin-bottom: 15px;">Nilai konstanta (b₀) dalam persamaan regresi linear:</div>
                <div style="font-size: 28px; font-weight: bold; color: #2196f3; padding: 20px; background: #f0f7ff; border-radius: 8px; text-align: center;">
                    <?= number_format($intercept, 8) ?>
                </div>
                <div style="font-size: 12px; color: #999; margin-top: 10px; text-align: center;">
                    Formula: Y = b₀ + b₁X₁ + b₂X₂ + ... + bₙXₙ
                </div>
            </div>

            <!-- 3. Coefficients -->
            <div style="background: white; padding: 25px; border-radius: 8px; border-left: 5px solid #ff9800; box-shadow: 0 2px 8px rgba(0,0,0,0.1);">
                <div style="font-weight: 700; color: #333; margin-bottom: 15px; font-size: 16px;">3️⃣ $regression->getCoefficients()</div>
                <div style="font-size: 13px; color: #666; margin-bottom: 15px;">Nilai slope (b₁, b₂, ...) untuk setiap variabel independen:</div>
                <div class="coefficients-list">
                    <?php foreach ($coefficientsArray as $index => $coef): ?>
                        <div class="coefficient-item" style="background: #fff3e0;">
                            <div class="coefficient-label">b<?= $index + 1 ?></div>
                            <div class="coefficient-value"><?= number_format($coef, 8) ?></div>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>

        <div class="input-data-section">
            <h3>📥 Data Input yang Digunakan</h3>
            <div class="input-data-grid">
                <?php foreach ($inputData as $index => $value): ?>
                    <div class="input-item">
                        <div class="input-label">X<?= $index + 1 ?></div>
                        <div class="input-value"><?= number_format($value, 4) ?></div>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>

        <div class="info-box">
            <strong>ℹ️ Catatan Penting:</strong><br>
            • Prediksi diagnosis menggunakan nilai antara 0 (B/Benign) dan 1 (M/Malignant)<br>
            • Intercept adalah nilai konstanta dalam model regresi linear<br>
            • Koefisien menunjukkan pengaruh setiap variabel independen terhadap hasil prediksi<br>
            • Semakin besar nilai absolut koefisien, semakin besar pengaruhnya
        </div>

        <div class="button-group">
            <a href="<?= base_url('leastsquare') ?>" class="btn-back">← Kembali ke Form</a>
            <a href="<?= base_url('leastsquare/leastview') ?>" class="btn-list">📊 Lihat Semua Data</a>
        </div>
    </div>
</body>
</html>
