<?php
// Test file untuk mengecek syntax error

echo "Testing syntax...\n";

// Test autoload
require_once 'vendor/autoload.php';
echo "Autoload OK\n";

// Test CodeIgniter
require_once 'app/Config/Paths.php';
echo "Paths OK\n";

// Test Routes
try {
    require_once 'app/Config/Routes.php';
    echo "Routes OK\n";
} catch (Exception $e) {
    echo "Routes Error: " . $e->getMessage() . "\n";
}

// Test Controllers
try {
    require_once 'app/Controllers/BaseController.php';
    echo "BaseController OK\n";
    
    require_once 'app/Controllers/SvcController.php';
    echo "SvcController OK\n";
    
    require_once 'app/Controllers/CsvUploadController.php';
    echo "CsvUploadController OK\n";
} catch (Exception $e) {
    echo "Controller Error: " . $e->getMessage() . "\n";
}

// Test Models
try {
    require_once 'app/Models/AppReviewModel.php';
    echo "AppReviewModel OK\n";
} catch (Exception $e) {
    echo "Model Error: " . $e->getMessage() . "\n";
}

echo "All syntax tests completed.\n";