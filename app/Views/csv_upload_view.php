<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Upload CSV - App Reviews</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        .upload-container {
            background: #f8f9fa;
            border-radius: 15px;
            padding: 30px;
            margin-top: 30px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
        }
        .upload-area {
            border: 2px dashed #007bff;
            border-radius: 10px;
            padding: 40px;
            text-align: center;
            background: #fff;
            transition: all 0.3s ease;
            cursor: pointer;
        }
        .upload-area:hover {
            border-color: #0056b3;
            background: #f8f9ff;
        }
        .upload-area.dragover {
            border-color: #28a745;
            background: #f0fff0;
        }
        .file-info {
            margin-top: 15px;
            padding: 10px;
            background: #e7f3ff;
            border-radius: 5px;
            display: none;
        }
        .progress {
            margin-top: 20px;
            display: none;
        }
        .requirements {
            background: #fff3cd;
            border: 1px solid #ffeaa7;
            border-radius: 8px;
            padding: 20px;
            margin-bottom: 20px;
        }
        .requirements h5 {
            color: #856404;
            margin-bottom: 10px;
        }
        .requirements ul {
            margin-bottom: 0;
            color: #856404;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-8">
                <div class="upload-container">
                    <h2 class="text-center mb-4">
                        <i class="fas fa-cloud-upload-alt"></i> Upload Data Kanker Payudara (CSV)
                    </h2>

                    <!-- Breadcrumb -->
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item"><a href="/">Home</a></li>
                            <li class="breadcrumb-item"><a href="/leastsquare">Least Square</a></li>
                            <li class="breadcrumb-item active">Upload Data Kanker</li>
                        </ol>
                    </nav>

                    <!-- Requirements -->
                    <div class="requirements">
                        <h5><i class="fas fa-info-circle"></i> Persyaratan File CSV:</h5>
                        <ul>
                            <li>File harus berformat CSV (.csv)</li>
                            <li>Ukuran file maksimal 800MB</li>
                            <li>Harus memiliki header dengan nama kolom yang sesuai</li>
                            <li>Field yang dibutuhkan: diagnosis (M/B), radius_mean, texture_mean, perimeter_mean, area_mean, smoothness_mean, compactness_mean, concavity_mean, concave_points_mean, symmetry_mean, fractal_dimension_mean, radius_se, texture_se, perimeter_se, area_se, smoothness_se, compactness_se, concavity_se, concave_points_se, symmetry_se, fractal_dimension_se, radius_worst, texture_worst, perimeter_worst, area_worst, smoothness_worst, compactness_worst, concavity_worst, concave_points_worst, symmetry_worst, fractal_dimension_worst</li>
                            <li>Field 'id' opsional (jika tidak disertakan akan dibuat otomatis)</li>
                            <li>Field 'diagnosis' harus diisi dengan 'M' (Malignant) atau 'B' (Benign)</li>
                            <li>Semua field numerik harus dalam format angka (gunakan titik sebagai desimal)</li>
                        </ul>
                    </div>

                    <!-- Alert Messages -->
                    <?php if (session()->getFlashdata('success')): ?>
                        <div class="alert alert-success alert-dismissible fade show" role="alert">
                            <i class="fas fa-check-circle"></i> <?= session()->getFlashdata('success') ?>
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    <?php endif; ?>

                    <?php if (session()->getFlashdata('error')): ?>
                        <div class="alert alert-danger alert-dismissible fade show" role="alert">
                            <i class="fas fa-exclamation-circle"></i> <?= session()->getFlashdata('error') ?>
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    <?php endif; ?>

                    <?php if (session()->getFlashdata('errors')): ?>
                        <div class="alert alert-danger alert-dismissible fade show" role="alert">
                            <i class="fas fa-exclamation-triangle"></i>
                            <strong>Terjadi kesalahan:</strong>
                            <ul class="mb-0">
                                <?php foreach (session()->getFlashdata('errors') as $error): ?>
                                    <li><?= $error ?></li>
                                <?php endforeach; ?>
                            </ul>
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    <?php endif; ?>

                    <!-- Upload Form -->
                    <form action="<?= base_url('csv-upload/upload') ?>" method="post" enctype="multipart/form-data" id="uploadForm">
                        <?= csrf_field() ?>
                        
                        <div class="upload-area" id="uploadArea">
                            <i class="fas fa-cloud-upload-alt fa-3x text-primary mb-3"></i>
                            <h5>Klik atau drag file CSV ke sini</h5>
                            <p class="text-muted">Format file: .csv, Maksimal: 800MB</p>
                            <input type="file" name="csv_file" id="csvFile" accept=".csv" style="display: none;">
                        </div>

                        <div class="file-info" id="fileInfo">
                            <strong>File dipilih:</strong> <span id="fileName"></span><br>
                            <strong>Ukuran:</strong> <span id="fileSize"></span>
                        </div>

                        <div class="progress" id="progressBar">
                            <div class="progress-bar progress-bar-striped progress-bar-animated" 
                                 role="progressbar" style="width: 0%"></div>
                        </div>

                        <div class="d-grid gap-2 mt-4">
                            <button type="submit" class="btn btn-primary btn-lg" id="uploadBtn" disabled>
                                <i class="fas fa-upload"></i> Upload CSV
                            </button>
                            <a href="/csv-upload/download-template" class="btn btn-outline-secondary">
                                <i class="fas fa-download"></i> Download Template CSV
                            </a>
                        </div>
                    </form>

                    <!-- Back Button -->
                    <div class="text-center mt-4">
                        <a href="<?= site_url('leastsquare') ?>" class="btn btn-outline-primary me-2">
                            <i class="fas fa-arrow-left"></i> Kembali ke Least Square
                        </a>
                        <a href="<?= site_url('csv-upload/download-template') ?>" class="btn btn-outline-success">
                            <i class="fas fa-file-download"></i> Unduh Template CSV
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal Konfirmasi -->
    <div class="modal fade" id="confirmModal" tabindex="-1" aria-labelledby="confirmModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header bg-warning text-dark">
                    <h5 class="modal-title" id="confirmModalLabel">
                        <i class="fas fa-exclamation-triangle"></i> Konfirmasi Upload
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <p><strong>Apakah Anda yakin ingin mengupload file ini?</strong></p>
                    <div class="alert alert-info" role="alert">
                        <p class="mb-2"><strong>File:</strong> <span id="confirmFileName"></span></p>
                        <p class="mb-0"><strong>Ukuran:</strong> <span id="confirmFileSize"></span></p>
                    </div>
                    <p class="text-muted mb-0">Pastikan file sudah sesuai dengan format yang diperlukan sebelum melanjutkan.</p>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                        <i class="fas fa-times"></i> Batal
                    </button>
                    <button type="button" class="btn btn-primary" id="confirmUploadBtn">
                        <i class="fas fa-check"></i> Ya, Upload Sekarang
                    </button>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const uploadArea = document.getElementById('uploadArea');
            const csvFile = document.getElementById('csvFile');
            const fileInfo = document.getElementById('fileInfo');
            const fileName = document.getElementById('fileName');
            const fileSize = document.getElementById('fileSize');
            const uploadBtn = document.getElementById('uploadBtn');
            const uploadForm = document.getElementById('uploadForm');
            const progressBar = document.getElementById('progressBar');
            const confirmModal = new bootstrap.Modal(document.getElementById('confirmModal'));
            const confirmFileName = document.getElementById('confirmFileName');
            const confirmFileSize = document.getElementById('confirmFileSize');
            const confirmUploadBtn = document.getElementById('confirmUploadBtn');

            let selectedFile = null;

            // Klik area upload
            uploadArea.addEventListener('click', function() {
                csvFile.click();
            });

            // Drag and drop
            uploadArea.addEventListener('dragover', function(e) {
                e.preventDefault();
                uploadArea.classList.add('dragover');
            });

            uploadArea.addEventListener('dragleave', function(e) {
                e.preventDefault();
                uploadArea.classList.remove('dragover');
            });

            uploadArea.addEventListener('drop', function(e) {
                e.preventDefault();
                uploadArea.classList.remove('dragover');
                
                const files = e.dataTransfer.files;
                if (files.length > 0 && files[0].name.endsWith('.csv')) {
                    csvFile.files = files;
                    handleFileSelect(files[0]);
                } else {
                    alert('File harus berformat CSV');
                }
            });

            // File input change
            csvFile.addEventListener('change', function(e) {
                if (e.target.files.length > 0) {
                    handleFileSelect(e.target.files[0]);
                }
            });

            function handleFileSelect(file) {
                if (file.size > 800 * 1024 * 1024) { // 800MB
                    alert('File terlalu besar. Maksimal 800MB');
                    csvFile.value = '';
                    return;
                }

                selectedFile = file;
                fileName.textContent = file.name;
                fileSize.textContent = formatFileSize(file.size);
                fileInfo.style.display = 'block';
                uploadBtn.disabled = false;
            }

            function formatFileSize(bytes) {
                if (bytes === 0) return '0 Bytes';
                const k = 1024;
                const sizes = ['Bytes', 'KB', 'MB', 'GB'];
                const i = Math.floor(Math.log(bytes) / Math.log(k));
                return parseFloat((bytes / Math.pow(k, i)).toFixed(2)) + ' ' + sizes[i];
            }

            // Form submit - tampilkan modal konfirmasi
            uploadForm.addEventListener('submit', function(e) {
                e.preventDefault();

                if (!csvFile.files.length) {
                    alert('Pilih file CSV terlebih dahulu');
                    return;
                }

                // Tampilkan data di modal
                confirmFileName.textContent = selectedFile.name;
                confirmFileSize.textContent = formatFileSize(selectedFile.size);

                // Tampilkan modal
                confirmModal.show();
            });

            // Tombol confirm di modal
            confirmUploadBtn.addEventListener('click', function() {
                confirmModal.hide();

                // Tampilkan progress bar
                progressBar.style.display = 'block';
                
                // Simulasi progress
                let progress = 0;
                const progressInterval = setInterval(function() {
                    progress += Math.random() * 30;
                    if (progress > 90) progress = 90;
                    progressBar.querySelector('.progress-bar').style.width = progress + '%';
                }, 500);

                // Submit form
                setTimeout(function() {
                    clearInterval(progressInterval);
                    progressBar.querySelector('.progress-bar').style.width = '100%';
                    uploadForm.submit();
                }, 500);
            });
        });
    </script>
</body>
</html>