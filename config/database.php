<?php
$host = 'localhost';
$user = 'root';
$pass = '';
$dbname = 'marlboro_inventory';

$conn = new mysqli($host, $user, $pass, $dbname);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Function to get product status
function getProductStatus($quantity) {
    if ($quantity <= 0) return 'Out of Stock';
    if ($quantity < 50) return 'Low Stock';
    return 'In Stock';
}

// Function to log stock transactions
function logStockTransaction($conn, $product_id, $action, $quantity, $previous_qty, $new_qty, $notes = '') {
    $stmt = $conn->prepare("INSERT INTO stock_logs (product_id, action, quantity, previous_quantity, new_quantity, notes) VALUES (?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("isiiis", $product_id, $action, $quantity, $previous_qty, $new_qty, $notes);
    return $stmt->execute();
}
?>