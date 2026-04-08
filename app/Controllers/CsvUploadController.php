<?php

namespace App\Controllers;

use App\Models\LeastModel;

class CsvUploadController extends BaseController
{
    protected $leastModel;

    public function __construct()
    {
        $this->leastModel = new LeastModel();
    }

    public function index()
    {
        return view('csv_upload_view');
    }

    public function upload()
    {
        $validation = \Config\Services::validation();
        
        // Validasi file upload
        $validation->setRules([
            'csv_file' => [
                'rules' => 'uploaded[csv_file]|max_size[csv_file,800240]|ext_in[csv_file,csv]',
                'errors' => [
                    'uploaded' => 'File CSV harus diupload',
                    'max_size' => 'Ukuran file maksimal 800MB',
                    'ext_in' => 'File harus berformat CSV'
                ]
            ]
        ]);

        if (!$validation->withRequest($this->request)->run()) {
            return redirect()->back()->withInput()->with('errors', $validation->getErrors());
        }

        $csvFile = $this->request->getFile('csv_file');
        
        if (!$csvFile->isValid()) {
            return redirect()->back()->with('error', 'File upload gagal');
        }

        $successCount = 0;
        $errorCount = 0;
        $errors = [];

        try {
            $handle = fopen($csvFile->getTempName(), 'r');
            if ($handle === false) {
                throw new \Exception('Gagal membuka file CSV');
            }

            // Baca header
            $headers = fgetcsv($handle, 0, ',', '"', '\\');
            if ($headers === false) {
                fclose($handle);
                throw new \Exception('File CSV tidak valid atau kosong');
            }

            // Bersihkan header
            $headers = array_map(function($header) {
                $header = trim($header, "\xEF\xBB\xBF\t\n\r\0\x0B \"'`");
                $header = preg_replace('/[^a-zA-Z0-9_]/', '_', $header);
                $header = preg_replace('/_+/', '_', $header);
                return trim($header, '_');
            }, $headers);

            $lineNumber = 1; // Baris 1 adalah header

            // Baca baris per baris
            while (($row = fgetcsv($handle, 0, ',', '"', '\\')) !== false) {
                $lineNumber++;
                
                // Skip baris kosong
                if (empty(array_filter($row))) {
                    continue;
                }

                // Normalisasi jumlah kolom
                $headerCount = count($headers);
                $rowCount = count($row);
                
                if ($rowCount > $headerCount) {
                    $row = array_slice($row, 0, $headerCount);
                } elseif ($rowCount < $headerCount) {
                    $row = array_pad($row, $headerCount, '');
                }

                // Gabungkan header dengan nilai
                $rowData = array_combine($headers, $row);
                
                // Siapkan data untuk insert
                $insertData = [];
                foreach ($rowData as $key => $value) {
                    $insertData[$key] = $this->formatFieldValue($key, $value);
                }

                // Pastikan diagnosis ada dan valid
                if (empty($insertData['diagnosis'])) {
                    $errors[] = "Baris $lineNumber: Kolom diagnosis tidak boleh kosong";
                    $errorCount++;
                    continue;
                }

                // Konversi diagnosis ke format yang benar (M/B)
                $diagnosis = strtoupper(trim($insertData['diagnosis']));
                if ($diagnosis === 'M' || $diagnosis === '1') {
                    $insertData['diagnosis'] = 'M';
                } elseif ($diagnosis === 'B' || $diagnosis === '0') {
                    $insertData['diagnosis'] = 'B';
                } else {
                    $errors[] = "Baris $lineNumber: Nilai diagnosis tidak valid. Gunakan M/B atau 1/0";
                    $errorCount++;
                    continue;
                }

                try {
                    // FIX: Jika ID kosong atau 0, gunakan auto-increment dengan unset
                    // Jika ID ada, gunakan nilai dari CSV
                    if (empty($insertData['id'])) {
                        unset($insertData['id']);
                    }
                    // Jika ID ada, biarkan tetap (akan digunakan dari CSV)
                    
                    // Insert data baru
                    $this->leastModel->insert($insertData);
                    $successCount++;
                } catch (\Exception $e) {
                    $errors[] = "Baris $lineNumber: " . $e->getMessage();
                    $errorCount++;
                }
            }
            
            fclose($handle);

            $message = "Upload CSV berhasil! Data berhasil diproses: $successCount, Gagal: $errorCount";
            
            if (!empty($errors)) {
                $errorMessages = array_slice($errors, 0, 10);
                $message .= "\n\nDetail error (10 pertama):\n" . implode("\n", $errorMessages);
                if (count($errors) > 10) {
                    $message .= "\n... dan " . (count($errors) - 10) . " error lainnya";
                }
            }

            if ($errorCount > 0) {
                return redirect()->back()->with('error', $message);
            }

            return redirect()->to('/csv-upload')->with('success', $message);

        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Error: ' . $e->getMessage());
        }
    }

    /**
     * Format nilai field sesuai tipe data database
     */
    private function formatFieldValue($field, $value)
    {
        if ($value === '' || $value === null) {
            return null;
        }

        // Konversi ke tipe data yang sesuai
        if ($field === 'id') {
            $intValue = (int)$value;
            // Return null if value is 0 atau empty (untuk auto-increment)
            return $intValue > 0 ? $intValue : null;
        }
        
        // Semua field numerik kecuali diagnosis
        if ($field !== 'diagnosis') {
            return (float)$value;
        }
        
        return $value;
    }

    /**
     * Download contoh file CSV
     */
    public function downloadTemplate()
    {
        $headers = [
            'id',
            'diagnosis',
            'radius_mean', 'texture_mean', 'perimeter_mean', 'area_mean',
            'smoothness_mean', 'compactness_mean', 'concavity_mean', 'concave_points_mean',
            'symmetry_mean', 'fractal_dimension_mean',
            'radius_se', 'texture_se', 'perimeter_se', 'area_se',
            'smoothness_se', 'compactness_se', 'concavity_se', 'concave_points_se',
            'symmetry_se', 'fractal_dimension_se',
            'radius_worst', 'texture_worst', 'perimeter_worst', 'area_worst',
            'smoothness_worst', 'compactness_worst', 'concavity_worst', 'concave_points_worst',
            'symmetry_worst', 'fractal_dimension_worst'
        ];

        // Buat contoh data
        $sampleData = [
            [
                '', // id (biarkan kosong untuk auto-increment)
                'M', // diagnosis (M = malignant, B = benign)
                '17.99', '10.38', '122.8', '1001', // mean features
                '0.1184', '0.2776', '0.3001', '0.1471',
                '0.2419', '0.07871',
                '1.095', '0.9053', '8.589', '153.4', // se features
                '0.006399', '0.04904', '0.05373', '0.01587',
                '0.03003', '0.006193',
                '25.38', '17.33', '184.6', '2019', // worst features
                '0.1622', '0.6656', '0.7119', '0.2654',
                '0.4601', '0.1189'
            ]
        ];

        // Set header untuk download
        header('Content-Type: text/csv');
        header('Content-Disposition: attachment; filename="cancer_data_template.csv"');
        
        // Buat file CSV
        $output = fopen('php://output', 'w');
        
        // Tulis header
        fputcsv($output, $headers, ',', '"', '\\');
        
        // Tulis data contoh
        foreach ($sampleData as $row) {
            fputcsv($output, $row, ',', '"', '\\');
        }
        
        fclose($output);
        exit;
    }
}