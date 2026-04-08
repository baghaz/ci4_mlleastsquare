<?php

// Test script untuk mengecek AppReviewModel
require_once 'vendor/autoload.php';

// Inisialisasi CodeIgniter
$app = require 'app/Config/Paths.php';
$paths = new Config\Paths();
$app = new CodeIgniter\CodeIgniter($paths);
$app->initialize();

echo "Testing AppReviewModel...\n";

try {
    $model = new App\Models\AppReviewModel();
    
    echo "Testing countValidDataForSVC()...\n";
    $count = $model->countValidDataForSVC();
    echo "Count: " . $count . "\n";
    
    echo "Testing getValidDataForSVC()...\n";
    $data = $model->getValidDataForSVC(5, 0);
    echo "Data count: " . count($data) . "\n";
    
    if (!empty($data)) {
        echo "First row sample:\n";
        print_r($data[0]);
    }
    
    echo "Testing paginateValidSVC()...\n";
    $result = $model->paginateValidSVC(5, 'default', 1);
    echo "Paginate result:\n";
    echo "Total: " . $result['total'] . "\n";
    echo "Data count: " . count($result['data']) . "\n";
    
    echo "All tests completed successfully!\n";
    
} catch (Exception $e) {
    echo "Error: " . $e->getMessage() . "\n";
    echo "Stack trace:\n" . $e->getTraceAsString() . "\n";
}