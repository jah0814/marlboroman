<?php
session_start();
require_once '../config/database.php';
require_once '../includes/auth.php';

if(isset($_POST['add_product'])) {
    $type = $_POST['type'];
    $pack_size = $_POST['pack_size'];
    $quantity = $_POST['quantity'];
    $price = $_POST['price'];
    $expiry_date = $_POST['expiry_date'];
    $status = getProductStatus($quantity);
    
    // Remove 'product_name' from the insert - it has a default value 'Marlboro'
    $stmt = $conn->prepare("INSERT INTO products (type, pack_size, quantity, price, expiry_date, status) VALUES (?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("siidss", $type, $pack_size, $quantity, $price, $expiry_date, $status);
    
    if($stmt->execute()) {
        $product_id = $conn->insert_id;
        logStockTransaction($conn, $product_id, 'add', $quantity, 0, $quantity, 'Initial stock');
        $_SESSION['message'] = "Product added successfully!";
        header("Location: products.php");
        exit();
    } else {
        $error = "Error adding product: " . $conn->error;
    }
}
?>

<?php include '../includes/header.php'; ?>

<div class="container-fluid">
    <div class="row">
        <?php include '../includes/sidebar.php'; ?>
        
        <div class="col-md-10">
            <div class="p-4">
                <h2><i class="fas fa-plus-circle"></i> Add New Product</h2>
                
                <?php if(isset($error)): ?>
                    <div class="alert alert-danger"><?php echo $error; ?></div>
                <?php endif; ?>
                
                <div class="card mt-4">
                    <div class="card-body">
                        <form method="POST">
                            <div class="row">
                                <div class="col-md-12 mb-3">
                                    <div class="alert alert-info">
                                        <i class="fas fa-info-circle"></i> Product name is automatically set to "Marlboro"
                                    </div>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label>Type *</label>
                                    <select name="type" class="form-control" required>
                                        <option value="Red">Red</option>
                                        <option value="Gold">Gold</option>
                                        <option value="Ice Blast">Ice Blast</option>
                                        <option value="Black Menthol">Black Menthol</option>
                                        <option value="Silver Blue">Silver Blue</option>
                                        <option value="Touch">Touch</option>
                                        <option value="Filter Plus">Filter Plus</option>
                                    </select>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label>Pack Size *</label>
                                    <select name="pack_size" class="form-control" required>
                                        <option value="20">20 Sticks</option>
                                        <option value="50">50 Sticks</option>
                                        <option value="100">100 Sticks</option>
                                    </select>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label>Quantity *</label>
                                    <input type="number" name="quantity" class="form-control" required min="0">
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label>Price ($) *</label>
                                    <input type="number" step="0.01" name="price" class="form-control" required>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label>Expiry Date *</label>
                                    <input type="date" name="expiry_date" class="form-control" required>
                                </div>
                                <div class="col-md-12">
                                    <button type="submit" name="add_product" class="btn btn-marlboro">
                                        <i class="fas fa-save"></i> Add Product
                                    </button>
                                    <a href="products.php" class="btn btn-secondary">
                                        <i class="fas fa-times"></i> Cancel
                                    </a>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include '../includes/footer.php'; ?>