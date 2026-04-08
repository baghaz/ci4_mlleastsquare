<?php

// Test AppReviewModel
require_once 'vendor/autoload.php';

// Bootstrap CodeIgniter
$pathsConfig = new Config\Paths();
$bootstrap = new Config\Bootstrap();
$bootstrap->run();

try {
    echo "Testing AppReviewModel...\n\n";
    
    $model = new \App\Models\AppReviewModel();
    
    // Test count valid data
    echo "1. Testing countValidDataForSVC():\n";
    $count = $model->countValidDataForSVC();
    echo "   Valid data count: " . $count . "\n";
    
    // Test get valid data
    echo "\n2. Testing getValidDataForSVC() with limit 5:\n";
    $data = $model->getValidDataForSVC(5);
    echo "   Retrieved records: " . count($data) . "\n";
    
    foreach ($data as $index => $row) {
        echo "   Record " . ($index + 1) . ": thumbsUpCount=" . $row['thumbsUpCount'] . ", score=" . $row['score'] . "\n";
    }
    
    // Test paginate
    echo "\n3. Testing paginateValidSVC():\n";
    $result = $model->paginateValidSVC(5, 'default', 1);
    echo "   Total data: " . $result['total'] . "\n";
    echo "   Current page data: " . count($result['data']) . "\n";
    
    echo "\n✓ All tests passed!\n";
    
} catch (\Exception $e) {
    echo "❌ Error: " . $e->getMessage() . "\n";
    echo "File: " . $e->getFile() . "\n";
    echo "Line: " . $e->getLine() . "\n";
    echo "Trace: " . $e->getTraceAsString() . "\n";
}