<?php
session_start();
require_once '../config/database.php';
require_once '../includes/auth.php';

$id = $_GET['id'];
$product = $conn->query("SELECT * FROM products WHERE id=$id")->fetch_assoc();

if(!$product) {
    header("Location: products.php");
    exit();
}

if(isset($_POST['update_product'])) {
    $type = $_POST['type'];
    $pack_size = $_POST['pack_size'];
    $quantity = $_POST['quantity'];
    $price = $_POST['price'];
    $expiry_date = $_POST['expiry_date'];
    $status = getProductStatus($quantity);
    
    $old_qty = $product['quantity'];
    $stmt = $conn->prepare("UPDATE products SET type=?, pack_size=?, quantity=?, price=?, expiry_date=?, status=? WHERE id=?");
    $stmt->bind_param("siidssi", $type, $pack_size, $quantity, $price, $expiry_date, $status, $id);
    
    if($stmt->execute()) {
        if($old_qty != $quantity) {
            logStockTransaction($conn, $id, $_SESSION['admin_id'], 'adjustment', abs($quantity - $old_qty), $old_qty, $quantity, 'Quantity updated');
        }
        $_SESSION['message'] = "Product updated successfully!";
        header("Location: products.php");
        exit();
    } else {
        $error = "Error updating product: " . $conn->error;
    }
}
?>

<?php include '../includes/header.php'; ?>

<div class="container-fluid">
    <div class="row">
        <?php include '../includes/sidebar.php'; ?>
        
        <div class="col-md-10">
            <div class="p-4">
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h2><i class="fas fa-edit"></i> Edit Product</h2>
                    <a href="products.php" class="btn btn-secondary">
                        <i class="fas fa-arrow-left"></i> Back to Products
                    </a>
                </div>
                
                <?php if(isset($error)): ?>
                    <div class="alert alert-danger"><?php echo $error; ?></div>
                <?php endif; ?>
                
                <div class="card">
                    <div class="card-body">
                        <form method="POST">
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label>Product Name</label>
                                    <input type="text" class="form-control" value="Marlboro <?php echo $product['type']; ?>" disabled>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label>Type *</label>
                                    <select name="type" class="form-control" required>
                                        <option value="Red" <?php echo $product['type'] == 'Red' ? 'selected' : ''; ?>>Red</option>
                                        <option value="Gold" <?php echo $product['type'] == 'Gold' ? 'selected' : ''; ?>>Gold</option>
                                        <option value="Ice Blast" <?php echo $product['type'] == 'Ice Blast' ? 'selected' : ''; ?>>Ice Blast</option>
                                        <option value="Black Menthol" <?php echo $product['type'] == 'Black Menthol' ? 'selected' : ''; ?>>Black Menthol</option>
                                        <option value="Silver Blue" <?php echo $product['type'] == 'Silver Blue' ? 'selected' : ''; ?>>Silver Blue</option>
                                    </select>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label>Pack Size *</label>
                                    <select name="pack_size" class="form-control" required>
                                        <option value="20" <?php echo $product['pack_size'] == '20' ? 'selected' : ''; ?>>20 Sticks</option>
                                        <option value="50" <?php echo $product['pack_size'] == '50' ? 'selected' : ''; ?>>50 Sticks</option>
                                        <option value="100" <?php echo $product['pack_size'] == '100' ? 'selected' : ''; ?>>100 Sticks</option>
                                    </select>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label>Quantity *</label>
                                    <input type="number" name="quantity" class="form-control" value="<?php echo $product['quantity']; ?>" required min="0">
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label>Price ($) *</label>
                                    <input type="number" step="0.01" name="price" class="form-control" value="<?php echo $product['price']; ?>" required>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label>Expiry Date *</label>
                                    <input type="date" name="expiry_date" class="form-control" value="<?php echo $product['expiry_date']; ?>" required>
                                </div>
                                <div class="col-md-12">
                                    <button type="submit" name="update_product" class="btn btn-marlboro">
                                        <i class="fas fa-save"></i> Update Product
                                    </button>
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