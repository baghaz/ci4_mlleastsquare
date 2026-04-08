<?php

namespace App\Controllers;

use App\Models\LeastModel;
use Phpml\Regression\LeastSquares;

class LeastSquareController extends BaseController
{
    public function index()
    {
        // Form perhitungan manual
        return view('least_form_view');
    }

    public function calculate()
    {
        // Set JSON header
        header('Content-Type: application/json; charset=utf-8');
        
        try {
            // Check request method
            $method = strtolower($this->request->getMethod());
            if ($method !== 'post') {
                http_response_code(405);
                echo json_encode([
                    'success' => false, 
                    'message' => 'Method not allowed. Expected POST, got ' . strtoupper($method)
                ]);
                exit;
            }
            $model = new LeastModel();
            
            // Get all data untuk training
            $allData = $model->findAll();
            
            if (empty($allData)) {
                http_response_code(400);
                echo json_encode([
                    'success' => false,
                    'message' => 'Data tidak tersedia untuk training.'
                ]);
                exit;
            }

            // Prepare samples (semua kolom kecuali id dan diagnosis)
            $samples = [];
            $targets = [];
            
            foreach ($allData as $row) {
                $sample = [];
                foreach ($row as $key => $value) {
                    // Skip id dan diagnosis
                    if ($key !== 'id' && $key !== 'diagnosis') {
                        $sample[] = (float)$value;
                    }
                }
                $samples[] = $sample;
                // Encode diagnosis: M = 1, B = 0
                $diagnosis = $row['diagnosis'];
                $targets[] = ($diagnosis === 'M' || $diagnosis === 1) ? 1 : 0;
            }

            // Train regression model
            $regression = new LeastSquares();
            $regression->train($samples, $targets);

            // Get input dari form
            $inputData = [];
            $fields = array_keys($allData[0]);
            
            foreach ($fields as $field) {
                if ($field !== 'id' && $field !== 'diagnosis') {
                    $inputData[] = (float)$this->request->getPost($field);
                }
            }

            // Predict
            $prediction = $regression->predict([$inputData]);
            $intercept = $regression->getIntercept();
            $coefficients = $regression->getCoefficients();

            // Format coefficients untuk JSON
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

            http_response_code(200);
            echo json_encode([
                'success' => true,
                'prediction' => (float)($prediction[0] ?? 0),
                'intercept' => (float)$intercept,
                'coefficients' => array_map('floatval', $coefficientsArray)
            ]);
            exit;
        } catch (\Exception $e) {
            http_response_code(500);
            echo json_encode([
                'success' => false,
                'message' => 'Error: ' . $e->getMessage()
            ]);
            exit;
        }
    }

    public function leastview()
    {
        // View untuk menampilkan semua data dengan perhitungan otomatis
        $model = new LeastModel();
        $allData = $model->findAll();

        if (empty($allData)) {
            return view('least_list_view', [
                'data' => [],
                'error' => 'Data tidak tersedia.'
            ]);
        }

        // Prepare samples untuk training
        $samples = [];
        $targets = [];
        
        foreach ($allData as $row) {
            $sample = [];
            foreach ($row as $key => $value) {
                if ($key !== 'id' && $key !== 'diagnosis') {
                    $sample[] = (float)$value;
                }
            }
            $samples[] = $sample;
            // Encode diagnosis: M = 1, B = 0
            $diagnosis = $row['diagnosis'];
            $targets[] = ($diagnosis === 'M' || $diagnosis === 1) ? 1 : 0;
        }

        // Train regression model
        $regression = new LeastSquares();
        $regression->train($samples, $targets);

        // Get coefficients dan intercept untuk ditampilkan
        $intercept = $regression->getIntercept();
        $coefficients = $regression->getCoefficients();

        // Hitung predictions untuk semua data
        $dataWithPredictions = [];
        foreach ($allData as $row) {
            $sample = [];
            foreach ($row as $key => $value) {
                if ($key !== 'id' && $key !== 'diagnosis') {
                    $sample[] = (float)$value;
                }
            }
            $prediction = $regression->predict([$sample]);
            
            $row['predicted_diagnosis'] = $prediction[0] ?? 0;
            // Encode diagnosis: M = 1, B = 0
            $diagnosis = $row['diagnosis'];
            $row['actual_diagnosis'] = ($diagnosis === 'M' || $diagnosis === 1) ? 1 : 0;
            $dataWithPredictions[] = $row;
        }

        return view('least_list_view', [
            'data' => $dataWithPredictions,
            'intercept' => $intercept,
            'coefficients' => $coefficients
        ]);
    }

    public function contohleastsquare(){
        $samples = [[73676, 1996], [77006, 1998], [10565, 2000], [146088, 1995], [15000, 2001], [65940, 2000], [9300, 2000], [93739, 1996], [153260, 1994], [17764, 2002], [57000, 1998], [15000, 2000]];
        $targets = [2000, 2750, 15500, 960, 4400, 8800, 7100, 2550, 1025, 5900, 4600, 4400];

        $regression = new LeastSquares();
        $regression->train($samples, $targets);
        $prediction = $regression->predict([60000, 1996]);
        // return 4094.82

        $intercept = $regression->getIntercept();
        // return -7.9635135135131

        $coefficients = $regression->getCoefficients();
        // return [array(1) {[0]=>float(0.18783783783783)}]
        
        return view('least_form_view', [
            'prediction' => $prediction,
            'intercept' => $intercept,
            'coefficients' => $coefficients
        ]);
    }
}