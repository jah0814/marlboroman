<?php
session_start();
require_once '../config/database.php';
require_once '../includes/auth.php';

$total_products = $conn->query("SELECT COUNT(*) as count FROM products")->fetch_assoc()['count'];
$total_value = $conn->query("SELECT SUM(quantity * price) as value FROM products")->fetch_assoc()['value'];
$low_stock = $conn->query("SELECT COUNT(*) as count FROM products WHERE quantity <= 50")->fetch_assoc()['count'];
$out_of_stock = $conn->query("SELECT COUNT(*) as count FROM products WHERE quantity = 0")->fetch_assoc()['count'];

// Get recent orders for dashboard
$recent_orders = $conn->query("
    SELECT o.*, u.full_name, p.type 
    FROM orders o 
    JOIN users u ON o.user_id = u.id 
    JOIN products p ON o.product_id = p.id 
    ORDER BY o.order_date DESC 
    LIMIT 5
");
?>

<?php include '../includes/header.php'; ?>
<style>
    .stat-card {
        background: white;
        border-radius: 15px;
        padding: 20px;
        box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        transition: transform 0.3s;
        margin-bottom: 20px;
    }
    .stat-card:hover {
        transform: translateY(-5px);
    }
    .stat-icon {
        font-size: 40px;
        color: #CC0000;
    }
    .stat-card h2 {
        font-size: 32px;
        font-weight: bold;
        margin: 10px 0;
    }
    .stat-card h6 {
        color: #666;
        font-size: 14px;
    }
</style>

<div class="container-fluid">
    <div class="row">
        <?php include '../includes/sidebar.php'; ?>
        
        <div class="col-md-10">
            <div class="p-4">
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h2><i class="fas fa-tachometer-alt"></i> Dashboard</h2>
                    <div>Welcome, <strong><?php echo $_SESSION['admin_username']; ?></strong></div>
                </div>
                
                <?php if(isset($_SESSION['message'])): ?>
                    <div class="alert alert-success alert-dismissible fade show">
                        <i class="fas fa-check-circle"></i> <?php echo $_SESSION['message']; unset($_SESSION['message']); ?>
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                <?php endif; ?>
                
                <!-- Stats Cards Row -->
                <div class="row">
                    <div class="col-md-3">
                        <div class="stat-card">
                            <div class="d-flex justify-content-between align-items-center">
                                <div>
                                    <h6>Total Products</h6>
                                    <h2><?php echo $total_products; ?></h2>
                                </div>
                                <div class="stat-icon">
                                    <i class="fas fa-smoking"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="stat-card">
                            <div class="d-flex justify-content-between align-items-center">
                                <div>
                                    <h6>Inventory Value</h6>
                                    <h2>$<?php echo number_format($total_value, 2); ?></h2>
                                </div>
                                <div class="stat-icon">
                                    <i class="fas fa-dollar-sign"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="stat-card" style="border-left: 4px solid #ffc107;">
                            <div class="d-flex justify-content-between align-items-center">
                                <div>
                                    <h6>Low Stock Items</h6>
                                    <h2><?php echo $low_stock; ?></h2>
                                </div>
                                <div class="stat-icon">
                                    <i class="fas fa-exclamation-triangle"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="stat-card" style="border-left: 4px solid #dc3545;">
                            <div class="d-flex justify-content-between align-items-center">
                                <div>
                                    <h6>Out of Stock</h6>
                                    <h2><?php echo $out_of_stock; ?></h2>
                                </div>
                                <div class="stat-icon">
                                    <i class="fas fa-times-circle"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- Recent Products Table -->
                <div class="card mt-3">
                    <div class="card-header">
                        <h5 class="mb-0"><i class="fas fa-box"></i> Recent Products</h5>
                    </div>
                    <div class="card-body table-responsive">
                        <table class="table table-bordered table-hover">
                            <thead>
                                <tr>
                                    <th>ID</th>
                                    <th>Product</th>
                                    <th>Pack Size</th>
                                    <th>Quantity</th>
                                    <th>Price</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                $recent_products = $conn->query("SELECT * FROM products ORDER BY id DESC LIMIT 5");
                                if($recent_products->num_rows > 0):
                                    while($row = $recent_products->fetch_assoc()):
                                ?>
                                <tr>
                                    <td><?php echo $row['id']; ?></td>
                                    <td>Marlboro <?php echo $row['type']; ?></td>
                                    <td><?php echo $row['pack_size']; ?> sticks</td>
                                    <td><?php echo $row['quantity']; ?></td>
                                    <td>$<?php echo number_format($row['price'], 2); ?></td>
                                    <td>
                                        <span class="badge bg-<?php echo $row['status'] == 'In Stock' ? 'success' : ($row['status'] == 'Low Stock' ? 'warning' : 'danger'); ?>">
                                            <?php echo $row['status']; ?>
                                        </span>
                                    </td>
                                ?</td>
                                <?php 
                                    endwhile;
                                else:
                                ?>
                                <tr>
                                    <td colspan="6" class="text-center">No products found.</td>
                                </tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
                
                <!-- Recent Orders Table -->
                <div class="card mt-4">
                    <div class="card-header">
                        <h5 class="mb-0"><i class="fas fa-shopping-cart"></i> Recent Customer Orders</h5>
                    </div>
                    <div class="card-body table-responsive">
                        <table class="table table-bordered table-hover">
                            <thead>
                                <tr>
                                    <th>Order #</th>
                                    <th>Customer</th>
                                    <th>Product</th>
                                    <th>Quantity</th>
                                    <th>Total</th>
                                    <th>Status</th>
                                    <th>Date</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if($recent_orders && $recent_orders->num_rows > 0): ?>
                                    <?php while($order = $recent_orders->fetch_assoc()): ?>
                                    <tr>
                                        <td><?php echo $order['order_number']; ?></td>
                                        <td><?php echo $order['full_name']; ?></td>
                                        <td>Marlboro <?php echo $order['type']; ?></td>
                                        <td><?php echo $order['quantity']; ?></td>
                                        <td>$<?php echo number_format($order['total_price'], 2); ?></td>
                                        <td>
                                            <span class="badge bg-<?php echo $order['status'] == 'pending' ? 'warning' : ($order['status'] == 'completed' ? 'success' : 'secondary'); ?>">
                                                <?php echo ucfirst($order['status']); ?>
                                            </span>
                                        </td>
                                        <td><?php echo date('M d, Y', strtotime($order['order_date'])); ?></td>
                                    </tr>
                                    <?php endwhile; ?>
                                <?php else: ?>
                                    <tr>
                                        <td colspan="7" class="text-center">No orders yet.</td>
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

<?php include '../includes/footer.php'; ?>