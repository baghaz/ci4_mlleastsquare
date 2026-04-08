<?php

// Simple test untuk cek data
try {
    // Connect to database manually
    $host = 'localhost';
    $dbname = 'ci4_mlsvc';
    $username = 'root';
    $password = '';
    
    $pdo = new PDO("mysql:host=$host;dbname=$dbname", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    echo "Database connected successfully!\n\n";
    
    // Test query
    $stmt = $pdo->query('SELECT COUNT(*) as total FROM app_reviews');
    $result = $stmt->fetch(PDO::FETCH_ASSOC);
    echo "Total records: " . $result['total'] . "\n";
    
    // Check data types
    $stmt = $pdo->query('SELECT thumbsUpCount, score FROM app_reviews LIMIT 10');
    $results = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    echo "\nSample data (first 10 rows):\n";
    foreach ($results as $row) {
        $thumbsType = is_numeric($row['thumbsUpCount']) ? 'NUMERIC' : 'NON-NUMERIC';
        $scoreType = is_numeric($row['score']) ? 'NUMERIC' : 'NON-NUMERIC';
        
        echo "thumbsUpCount: '" . $row['thumbsUpCount'] . "' ($thumbsType) | ";
        echo "score: '" . $row['score'] . "' ($scoreType)\n";
    }
    
    // Count valid numeric data
    $stmt = $pdo->query("SELECT COUNT(*) as valid_count FROM app_reviews WHERE thumbsUpCount REGEXP '^[0-9]+$' AND score REGEXP '^[0-9]+$'");
    $result = $stmt->fetch(PDO::FETCH_ASSOC);
    echo "\nValid numeric data count: " . $result['valid_count'] . "\n";
    
    // Show some invalid data
    $stmt = $pdo->query("SELECT thumbsUpCount, score FROM app_reviews WHERE thumbsUpCount NOT REGEXP '^[0-9]+$' OR score NOT REGEXP '^[0-9]+$' LIMIT 5");
    $invalidResults = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    if (!empty($invalidResults)) {
        echo "\nSample invalid data:\n";
        foreach ($invalidResults as $row) {
            echo "thumbsUpCount: '" . $row['thumbsUpCount'] . "' | score: '" . $row['score'] . "'\n";
        }
    }
    
} catch (PDOException $e) {
    echo "Database connection failed: " . $e->getMessage() . "\n";
} catch (Exception $e) {
    echo "Error: " . $e->getMessage() . "\n";
}