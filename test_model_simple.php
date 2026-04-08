<?php
// Test AppReviewModel methods

require_once 'vendor/autoload.php';

use App\Models\AppReviewModel;

try {
    echo "Testing AppReviewModel...\n";
    
    $model = new AppReviewModel();
    
    echo "Testing countValidDataForSVC...\n";
    $count = $model->countValidDataForSVC();
    echo "Valid data count: $count\n";
    
    echo "Testing getValidDataForSVC with limit 5...\n";
    $data = $model->getValidDataForSVC(5);
    echo "Data count: " . count($data) . "\n";
    
    if (!empty($data)) {
        echo "First row sample:\n";
        print_r($data[0]);
    }
    
    echo "Testing paginateValidSVC...\n";
    $result = $model->paginateValidSVC(5, 'default', 1);
    echo "Result structure:\n";
    echo "- is_array: " . (is_array($result) ? 'yes' : 'no') . "\n";
    echo "- has data key: " . (isset($result['data']) ? 'yes' : 'no') . "\n";
    echo "- has total key: " . (isset($result['total']) ? 'yes' : 'no') . "\n";
    echo "- has pager key: " . (isset($result['pager']) ? 'yes' : 'no') . "\n";
    
    if (isset($result['data'])) {
        echo "- data count: " . count($result['data']) . "\n";
    }
    if (isset($result['total'])) {
        echo "- total: " . $result['total'] . "\n";
    }
    
    echo "All tests completed successfully!\n";
    
} catch (Exception $e) {
    echo "Error: " . $e->getMessage() . "\n";
    echo "Stack trace:\n" . $e->getTraceAsString() . "\n";
}