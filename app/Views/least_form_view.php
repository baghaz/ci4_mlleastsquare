<?php
$model = new \App\Models\LeastModel();
$sampleData = $model->first();
$fields = [];
if ($sampleData) {
    foreach ($sampleData as $key => $value) {
        if ($key !== 'id' && $key !== 'diagnosis') {
            $fields[] = $key;
        }
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Form Perhitungan Least Square</title>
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
            max-width: 600px;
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

        .error {
            background: #fee;
            border: 1px solid #fcc;
            color: #c33;
            padding: 12px;
            border-radius: 5px;
            margin-bottom: 20px;
            text-align: center;
        }

        .form-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 20px;
            margin-bottom: 30px;
        }

        .form-group {
            display: flex;
            flex-direction: column;
        }

        .form-group.full {
            grid-column: 1 / -1;
        }

        label {
            font-weight: 600;
            color: #333;
            margin-bottom: 8px;
            font-size: 14px;
            text-transform: capitalize;
        }

        input[type="number"],
        input[type="text"] {
            padding: 12px;
            border: 2px solid #e0e0e0;
            border-radius: 5px;
            font-size: 14px;
            transition: border-color 0.3s;
        }

        input[type="number"]:focus,
        input[type="text"]:focus {
            outline: none;
            border-color: #667eea;
            box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.1);
        }

        .button-group {
            display: flex;
            gap: 10px;
            justify-content: center;
            margin-top: 30px;
        }

        button {
            padding: 12px 30px;
            border: none;
            border-radius: 5px;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s;
        }

        .btn-submit {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            flex: 1;
        }

        .btn-submit:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 20px rgba(102, 126, 234, 0.4);
        }

        .btn-reset {
            background: #f0f0f0;
            color: #333;
            flex: 1;
        }

        .btn-reset:hover {
            background: #e0e0e0;
        }

        .info-box {
            background: #f9f9f9;
            border-left: 4px solid #667eea;
            padding: 15px;
            margin-top: 30px;
            border-radius: 5px;
            font-size: 13px;
            color: #666;
        }

        .info-box strong {
            color: #333;
        }

        .output-section {
            background: linear-gradient(135deg, #e3f2fd 0%, #f3e5f5 100%);
            padding: 30px;
            border-radius: 10px;
            margin-top: 30px;
            display: none;
        }

        .output-section.show {
            display: block;
        }

        .output-section h2 {
            color: #333;
            margin-bottom: 25px;
            text-align: center;
            font-size: 22px;
        }

        .output-box {
            background: white;
            padding: 25px;
            border-radius: 8px;
            margin-bottom: 20px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.1);
        }

        .output-box.predict {
            border-left: 5px solid #4caf50;
        }

        .output-box.intercept {
            border-left: 5px solid #2196f3;
        }

        .output-box.coefficients {
            border-left: 5px solid #ff9800;
        }

        .output-box-title {
            font-weight: 700;
            color: #333;
            margin-bottom: 15px;
            font-size: 16px;
        }

        .output-box-desc {
            font-size: 13px;
            color: #666;
            margin-bottom: 15px;
        }

        .output-value {
            font-size: 28px;
            font-weight: bold;
            padding: 20px;
            border-radius: 8px;
            text-align: center;
        }

        .output-value.predict {
            color: #4caf50;
            background: #f1f8f4;
        }

        .output-value.intercept {
            color: #2196f3;
            background: #f0f7ff;
        }

        .coefficients-list {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(120px, 1fr));
            gap: 10px;
        }

        .coefficient-item {
            background: #fff3e0;
            padding: 12px;
            border-radius: 5px;
            border: 1px solid #ffe0b2;
            text-align: center;
        }

        .coefficient-label {
            font-size: 12px;
            color: #666;
            margin-bottom: 5px;
        }

        .coefficient-value {
            font-size: 13px;
            font-weight: bold;
            color: #333;
            word-break: break-all;
        }

        @media (max-width: 600px) {
            .form-grid {
                grid-template-columns: 1fr;
            }

            .container {
                padding: 20px;
            }

            h1 {
                font-size: 24px;
            }

            .button-group {
                flex-direction: column;
            }

            .coefficients-list {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>📊 Perhitungan Least Square</h1>
        <p class="subtitle">Input data untuk prediksi diagnosis</p>

        <div class="nav-links">
            <a href="<?= base_url('leastsquare') ?>">Form Input</a>
            <a href="<?= base_url('leastsquare/leastview') ?>">Lihat Semua Data</a>
            <a href="<?= base_url('csv-upload') ?>" class="import-btn">Import CSV</a>
        </div>

        <?php if (isset($error)): ?>
            <div class="error">
                ⚠️ <?= $error ?>
            </div>
        <?php endif; ?>

        <?php if (empty($fields)): ?>
            <div class="error">
                ⚠️ Tidak ada field tersedia. Pastikan data sudah ada di database.
            </div>
        <?php else: ?>
            <form method="POST" action="<?= base_url('leastsquare/calculate') ?>">
                <?= csrf_field() ?>
                
                <div class="form-grid">
                    <?php foreach ($fields as $field): ?>
                        <div class="form-group">
                            <label for="<?= $field ?>"><?= ucfirst(str_replace('_', ' ', $field)) ?></label>
                            <input 
                                type="number" 
                                id="<?= $field ?>" 
                                name="<?= $field ?>" 
                                step="0.01"
                                required
                                placeholder="Masukkan nilai"
                                value="<?= isset($sampleData[$field]) ? $sampleData[$field] : '' ?>"
                            >
                        </div>
                    <?php endforeach; ?>
                </div>

                <div class="button-group">
                    <button type="submit" class="btn-submit">🚀 Hitung Prediksi</button>
                    <button type="reset" class="btn-reset">↻ Reset</button>
                </div>
            </form>

            <div class="info-box">
                <strong>ℹ️ Informasi:</strong><br>
                Form ini menggunakan data training dari semua record di database untuk menghitung model regresi least square. Masukkan nilai untuk setiap field dan klik "Hitung Prediksi" untuk mendapatkan hasil prediksi.
            </div>

            <!-- Output Section (Hidden by default) -->
            <div id="outputSection" class="output-section">
                <h2>📊 Output Lengkap Model Regresi</h2>
                
                <!-- Predict Output -->
                <div class="output-box predict">
                    <div class="output-box-title">1️⃣ $regression->predict()</div>
                    <div class="output-box-desc">Nilai prediksi diagnosis berdasarkan data input:</div>
                    <div id="predictValue" class="output-value predict">-</div>
                    <div style="font-size: 12px; color: #999; margin-top: 10px; text-align: center;">
                        Interpretasi: 0 = B/Benign, 1 = M/Malignant
                    </div>
                </div>

                <!-- Intercept Output -->
                <div class="output-box intercept">
                    <div class="output-box-title">2️⃣ $regression->getIntercept()</div>
                    <div class="output-box-desc">Nilai konstanta (b₀) dalam persamaan regresi linear:</div>
                    <div id="interceptValue" class="output-value intercept">-</div>
                    <div style="font-size: 12px; color: #999; margin-top: 10px; text-align: center;">
                        Formula: Y = b₀ + b₁X₁ + b₂X₂ + ... + bₙXₙ
                    </div>
                </div>

                <!-- Coefficients Output -->
                <div class="output-box coefficients">
                    <div class="output-box-title">3️⃣ $regression->getCoefficients()</div>
                    <div class="output-box-desc">Nilai slope (b₁, b₂, ...) untuk setiap variabel independen:</div>
                    <div id="coefficientsContainer" class="coefficients-list">
                        <!-- Coefficients akan ditampilkan di sini -->
                    </div>
                </div>
            </div>
        <?php endif; ?>
    </div>

    <script>
        // Tangkap form submission
        document.querySelector('form').addEventListener('submit', function(e) {
            e.preventDefault();
            
            // Collect form data (includes CSRF token)
            const formData = new FormData(this);
            
            // Send AJAX request
            fetch('<?= base_url('leastsquare/calculate') ?>', {
                method: 'POST',
                body: formData,
                headers: {
                    'X-Requested-With': 'XMLHttpRequest',
                    'X-CSRF-TOKEN': document.querySelector('input[name="<?= csrf_token() ?>"]').value
                }
            })
            .then(response => {
                if (!response.ok) {
                    throw new Error('HTTP error, status = ' + response.status);
                }
                return response.text();
            })
            .then(text => {
                try {
                    const data = JSON.parse(text);
                    if (data.success) {
                        // Display predict
                        document.getElementById('predictValue').textContent = data.prediction.toFixed(6);
                        
                        // Display intercept
                        document.getElementById('interceptValue').textContent = data.intercept.toFixed(8);
                        
                        // Display coefficients
                        const coeffContainer = document.getElementById('coefficientsContainer');
                        coeffContainer.innerHTML = '';
                        data.coefficients.forEach((coef, index) => {
                            const item = document.createElement('div');
                            item.className = 'coefficient-item';
                            item.innerHTML = `
                                <div class="coefficient-label">b${index + 1}</div>
                                <div class="coefficient-value">${coef.toFixed(8)}</div>
                            `;
                            coeffContainer.appendChild(item);
                        });
                        
                        // Show output section
                        document.getElementById('outputSection').classList.add('show');
                        
                        // Scroll to output
                        setTimeout(() => {
                            document.getElementById('outputSection').scrollIntoView({ behavior: 'smooth' });
                        }, 100);
                    } else {
                        alert('Error: ' + (data.message || 'Terjadi kesalahan'));
                    }
                } catch (e) {
                    console.error('JSON Parse Error:', e);
                    console.error('Response text:', text);
                    alert('Error parsing response: ' + e.message);
                }
            })
            .catch(error => {
                console.error('Fetch Error:', error);
                alert('Terjadi kesalahan saat menghitung prediksi: ' + error.message);
            });
        });
    </script>
</body>
</html>
