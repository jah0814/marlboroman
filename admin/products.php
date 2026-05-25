<?php
session_start();
require_once '../config/database.php';
require_once '../includes/auth.php';

$products = $conn->query("SELECT * FROM products ORDER BY id DESC");
?>

<?php include '../includes/header.php'; ?>
<style>
    .action-btns .btn {
        margin: 2px;
        padding: 4px 8px;
        font-size: 12px;
    }
</style>

<div class="container-fluid">
    <div class="row">
        <?php include '../includes/sidebar.php'; ?>
        
        <div class="col-md-10">
            <div class="p-4">
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h2><i class="fas fa-boxes"></i> Products Inventory</h2>
                    <a href="add_product.php" class="btn btn-marlboro">
                        <i class="fas fa-plus"></i> Add New Product
                    </a>
                </div>
                
                <?php if(isset($_SESSION['message'])): ?>
                    <div class="alert alert-success alert-dismissible fade show">
                        <i class="fas fa-check-circle"></i> <?php echo $_SESSION['message']; unset($_SESSION['message']); ?>
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                <?php endif; ?>
                
                <div class="card">
                    <div class="card-body table-responsive">
                        <table class="table table-bordered table-hover">
                            <thead>
                                <tr>
                                    <th>ID</th>
                                    <th>Product</th>
                                    <th>Type</th>
                                    <th>Pack Size</th>
                                    <th>Quantity</th>
                                    <th>Price</th>
                                    <th>Expiry Date</th>
                                    <th>Status</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if($products->num_rows > 0): ?>
                                    <?php while($row = $products->fetch_assoc()): ?>
                                        <tr>
                                            <td><?php echo $row['id']; ?></td>
                                            <td>Marlboro <?php echo $row['type']; ?></td>
                                            <td><?php echo $row['type']; ?></td>
                                            <td><?php echo $row['pack_size']; ?> sticks</td>
                                            <td>
                                                <?php echo $row['quantity']; ?>
                                                <br>
                                                <small>
                                                    <button class="btn btn-sm btn-success stock-in-btn" data-bs-toggle="modal" data-bs-target="#stockInModal" 
                                                            data-id="<?php echo $row['id']; ?>" data-name="Marlboro <?php echo $row['type']; ?>">
                                                        <i class="fas fa-plus"></i>
                                                    </button>
                                                    <button class="btn btn-sm btn-warning stock-out-btn" data-bs-toggle="modal" data-bs-target="#stockOutModal" 
                                                            data-id="<?php echo $row['id']; ?>" data-name="Marlboro <?php echo $row['type']; ?>">
                                                        <i class="fas fa-minus"></i>
                                                    </button>
                                                </small>
                                            </td>
                                            <td>$<?php echo number_format($row['price'], 2); ?></td>
                                            <td><?php echo date('M d, Y', strtotime($row['expiry_date'])); ?></td>
                                            <td>
                                                <span class="badge-status status-<?php echo str_replace(' ', '-', $row['status']); ?>">
                                                    <?php echo $row['status']; ?>
                                                </span>
                                            </td>
                                            <td class="action-btns">
                                                <a href="edit_product.php?id=<?php echo $row['id']; ?>" class="btn btn-primary btn-sm">
                                                    <i class="fas fa-edit"></i> Edit
                                                </a>
                                                <a href="delete_product.php?id=<?php echo $row['id']; ?>" class="btn btn-danger btn-sm" 
                                                   onclick="return confirm('Are you sure you want to delete this product?')">
                                                    <i class="fas fa-trash"></i> Delete
                                                </a>
                                            </td>
                                        </tr>
                                    <?php endwhile; ?>
                                <?php else: ?>
                                    <tr>
                                        <td colspan="9" class="text-center">No products found.</td>
                                    </tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Stock In Modal -->
<div class="modal fade" id="stockInModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title"><i class="fas fa-plus-circle"></i> Add Stock</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form action="products.php" method="POST">
                <div class="modal-body">
                    <input type="hidden" name="product_id" id="stock_in_id">
                    <p>Adding stock for: <strong id="stock_in_name"></strong></p>
                    <div class="mb-3">
                        <label>Quantity to Add</label>
                        <input type="number" name="add_quantity" class="form-control" required min="1">
                    </div>
                    <div class="mb-3">
                        <label>Notes (Optional)</label>
                        <textarea name="notes" class="form-control" rows="2"></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" name="stock_in" class="btn btn-success">Add Stock</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Stock Out Modal -->
<div class="modal fade" id="stockOutModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title"><i class="fas fa-minus-circle"></i> Remove Stock</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form action="products.php" method="POST">
                <div class="modal-body">
                    <input type="hidden" name="product_id" id="stock_out_id">
                    <p>Removing stock from: <strong id="stock_out_name"></strong></p>
                    <div class="mb-3">
                        <label>Quantity to Remove</label>
                        <input type="number" name="remove_quantity" class="form-control" required min="1">
                    </div>
                    <div class="mb-3">
                        <label>Reason (Optional)</label>
                        <textarea name="notes" class="form-control" rows="2" placeholder="e.g., Sold, Damaged, Expired"></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" name="stock_out" class="btn btn-warning">Remove Stock</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
// Populate stock in modal
document.querySelectorAll('.stock-in-btn').forEach(btn => {
    btn.addEventListener('click', function() {
        document.getElementById('stock_in_id').value = this.dataset.id;
        document.getElementById('stock_in_name').textContent = this.dataset.name;
    });
});

// Populate stock out modal
document.querySelectorAll('.stock-out-btn').forEach(btn => {
    btn.addEventListener('click', function() {
        document.getElementById('stock_out_id').value = this.dataset.id;
        document.getElementById('stock_out_name').textContent = this.dataset.name;
    });
});
</script>

<?php
// Handle Stock In
if(isset($_POST['stock_in'])) {
    $id = $_POST['product_id'];
    $add_qty = $_POST['add_quantity'];
    $notes = $_POST['notes'] ?? '';
    
    $result = $conn->query("SELECT quantity FROM products WHERE id=$id");
    $old_qty = $result->fetch_assoc()['quantity'];
    $new_qty = $old_qty + $add_qty;
    $status = getProductStatus($new_qty);
    
    $conn->query("UPDATE products SET quantity = $new_qty, status='$status' WHERE id=$id");
    logStockTransaction($conn, $id, $_SESSION['admin_id'], 'add', $add_qty, $old_qty, $new_qty, $notes);
    
    $_SESSION['message'] = "Stock added successfully!";
    header("Location: products.php");
    exit();
}

// Handle Stock Out
if(isset($_POST['stock_out'])) {
    $id = $_POST['product_id'];
    $remove_qty = $_POST['remove_quantity'];
    $notes = $_POST['notes'] ?? '';
    
    $result = $conn->query("SELECT quantity FROM products WHERE id=$id");
    $old_qty = $result->fetch_assoc()['quantity'];
    $new_qty = $old_qty - $remove_qty;
    $status = getProductStatus($new_qty);
    
    $conn->query("UPDATE products SET quantity = $new_qty, status='$status' WHERE id=$id");
    logStockTransaction($conn, $id, $_SESSION['admin_id'], 'remove', $remove_qty, $old_qty, $new_qty, $notes);
    
    $_SESSION['message'] = "Stock removed successfully!";
    header("Location: products.php");
    exit();
}
?>

<?php include '../includes/footer.php'; ?>