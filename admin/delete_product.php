<?php
session_start();
require_once '../config/database.php';
require_once '../includes/auth.php';

// If confirmation is received, proceed with deletion
if(isset($_POST['confirm_delete'])) {
    $id = $_POST['product_id'];
    
    // Check if product exists
    $check_query = "SELECT * FROM products WHERE id = $id";
    $result = $conn->query($check_query);
    
    if($result->num_rows > 0) {
        $product = $result->fetch_assoc();
        
        // Delete the product
        $delete_query = "DELETE FROM products WHERE id = $id";
        
        if($conn->query($delete_query)) {
            $_SESSION['message'] = "Product 'Marlboro " . $product['type'] . "' has been deleted successfully!";
        } else {
            $_SESSION['error'] = "Error deleting product: " . $conn->error;
        }
    } else {
        $_SESSION['error'] = "Product not found!";
    }
    
    header("Location: products.php");
    exit();
}

// If no confirmation, show the confirmation page
if(isset($_GET['id'])) {
    $id = $_GET['id'];
    $product_query = "SELECT * FROM products WHERE id = $id";
    $product_result = $conn->query($product_query);
    
    if($product_result->num_rows == 0) {
        $_SESSION['error'] = "Product not found!";
        header("Location: products.php");
        exit();
    }
    
    $product = $product_result->fetch_assoc();
} else {
    header("Location: products.php");
    exit();
}
?>

<?php include '../includes/header.php'; ?>

<div class="container-fluid">
    <div class="row">
        <?php include '../includes/sidebar.php'; ?>
        
        <div class="col-md-10">
            <div class="p-4">
                <div class="card">
                    <div class="card-header bg-danger text-white">
                        <h4 class="mb-0"><i class="fas fa-exclamation-triangle"></i> Confirm Deletion</h4>
                    </div>
                    <div class="card-body">
                        <div class="alert alert-warning">
                            <i class="fas fa-warning"></i> 
                            <strong>Warning!</strong> You are about to delete the following product. This action cannot be undone!
                        </div>
                        
                        <table class="table table-bordered">
                            <tr>
                                <th width="30%">Product ID:</th>
                                <td><?php echo $product['id']; ?></td>
                            </tr>
                            <tr>
                                <th>Product Name:</th>
                                <td><strong>Marlboro <?php echo $product['type']; ?></strong></td>
                            </tr>
                            <tr>
                                <th>Pack Size:</th>
                                <td><?php echo $product['pack_size']; ?> sticks</td>
                            </tr>
                            <tr>
                                <th>Current Quantity:</th>
                                <td><?php echo $product['quantity']; ?> units</td>
                            </tr>
                            <tr>
                                <th>Price:</th>
                                <td>$<?php echo number_format($product['price'], 2); ?></td>
                            </tr>
                            <tr>
                                <th>Expiry Date:</th>
                                <td><?php echo date('F d, Y', strtotime($product['expiry_date'])); ?></td>
                            </tr>
                            <tr>
                                <th>Status:</th>
                                <td>
                                    <span class="badge bg-<?php echo $product['status'] == 'In Stock' ? 'success' : ($product['status'] == 'Low Stock' ? 'warning' : 'danger'); ?>">
                                        <?php echo $product['status']; ?>
                                    </span>
                                </td>
                            </tr>
                        </table>
                        
                        <div class="alert alert-danger">
                            <i class="fas fa-info-circle"></i> 
                            Deleting this product will also remove all associated stock logs and transaction records.
                        </div>
                        
                        <form method="POST">
                            <input type="hidden" name="product_id" value="<?php echo $product['id']; ?>">
                            <button type="submit" name="confirm_delete" class="btn btn-danger">
                                <i class="fas fa-trash"></i> Yes, Delete Permanently
                            </button>
                            <a href="products.php" class="btn btn-secondary">
                                <i class="fas fa-times"></i> Cancel
                            </a>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include '../includes/footer.php'; ?>