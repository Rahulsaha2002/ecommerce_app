<?php
// Debug script to test product creation
define('ROOT_PATH', __DIR__);

echo "<h3>Debug Product Creation</h3>";

// Test data that would come from the form
$testData = [
    "product_name" => "Test Product",
    "slug" => "test-product",
    "price" => 99.99,
    "stock" => 10,
    "status" => "active",
    "description" => "Test description",
    "image" => "test.jpg",
    "gallery_images" => json_encode(["gallery1.jpg", "gallery2.jpg"]),
    "category_id" => 1
];

echo "<h4>Test Data:</h4>";
echo "<pre>";
print_r($testData);
echo "</pre>";

try {
    require_once ROOT_PATH . '/config/Database.php';
    require_once ROOT_PATH . '/app/core/Model.php';
    require_once ROOT_PATH . '/app/models/Product.php';
    
    echo "<p>✓ Files loaded successfully</p>";
    
    // Test database connection
    $database = new Database();
    $conn = $database->connect();
    
    if ($conn) {
        echo "<p>✓ Database connected</p>";
        
        // Check products table structure
        $stmt = $conn->query("DESCRIBE products");
        $columns = $stmt->fetchAll(PDO::FETCH_ASSOC);
        
        echo "<h4>Products Table Structure:</h4>";
        echo "<pre>";
        foreach ($columns as $column) {
            echo $column['Field'] . " - " . $column['Type'] . "\n";
        }
        echo "</pre>";
        
        // Test the Product model create method
        echo "<h4>Testing Product Creation:</h4>";
        $product = new Product();
        
        // Try to create with test data
        $result = $product->create($testData);
        
        if ($result) {
            echo "<p>✓ Product created successfully!</p>";
        } else {
            echo "<p>✗ Product creation failed</p>";
        }
        
    } else {
        echo "<p>✗ Database connection failed</p>";
    }
    
} catch (Exception $e) {
    echo "<p>✗ Error: " . $e->getMessage() . "</p>";
    echo "<p>Stack trace:</p><pre>" . $e->getTraceAsString() . "</pre>";
}
?>