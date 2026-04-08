<?php

require_once 'vendor/autoload.php';

// Load CodeIgniter environment
$dotenv = Dotenv\Dotenv::createImmutable(__DIR__);
$dotenv->load();

// Test database connection
try {
    $db = \Config\Database::connect();
    
    echo "Testing database connection...\n";
    
    // Test simple query
    $query = $db->query('SELECT COUNT(*) as total FROM app_reviews');
    $result = $query->getRow();
    echo "Total records in app_reviews: " . $result->total . "\n";
    
    // Test data types
    $query = $db->query('SELECT thumbsUpCount, score FROM app_reviews LIMIT 5');
    $results = $query->getResultArray();
    
    echo "\nSample data types:\n";
    foreach ($results as $row) {
        echo "thumbsUpCount: " . $row['thumbsUpCount'] . " (type: " . gettype($row['thumbsUpCount']) . ")\n";
        echo "score: " . $row['score'] . " (type: " . gettype($row['score']) . ")\n";
        echo "---\n";
    }
    
    // Test valid data count
    $model = new \App\Models\AppReviewModel();
    $validCount = $model->countValidDataForSVC();
    echo "Valid data for SVC: " . $validCount . "\n";
    
} catch (\Exception $e) {
    echo "Error: " . $e->getMessage() . "\n";
    echo "File: " . $e->getFile() . "\n";
    echo "Line: " . $e->getLine() . "\n";
}