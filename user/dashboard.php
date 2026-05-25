<?php
session_start();
require_once '../config/database.php';

if(!isset($_SESSION['user_id'])) {
    header("Location: ../login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

// Get user stats
$total_orders = $conn->query("SELECT COUNT(*) as count FROM orders WHERE user_id = $user_id")->fetch_assoc()['count'];
$total_spent = $conn->query("SELECT SUM(total_price) as total FROM orders WHERE user_id = $user_id")->fetch_assoc()['total'];
$pending_orders = $conn->query("SELECT COUNT(*) as count FROM orders WHERE user_id = $user_id AND status = 'pending'")->fetch_assoc()['count'];

// Get products
$products = $conn->query("SELECT * FROM products WHERE quantity > 0 ORDER BY type LIMIT 6");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User Dashboard - Marlboro</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        body {
            background: #f4f4f4;
            font-family: 'Arial', sans-serif;
        }
        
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
        
        .product-card {
            background: white;
            border-radius: 15px;
            padding: 20px;
            text-align: center;
            transition: all 0.3s;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            margin-bottom: 20px;
        }
        
        .product-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 5px 20px rgba(204,0,0,0.2);
        }
        
        .btn-order {
            background: #CC0000;
            color: white;
            border-radius: 25px;
            padding: 8px 25px;
            border: none;
        }
        
        .btn-order:hover {
            background: #990000;
            color: white;
        }
        
        .card-header {
            background: white;
            border-bottom: 2px solid #CC0000;
            font-weight: bold;
        }
    </style>
</head>
<body>

<div class="container-fluid">
    <div class="row">
        <?php include 'includes/sidebar.php'; ?>
        
        <div class="col-md-10">
            <div class="p-4">
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h2><i class="fas fa-tachometer-alt"></i> Dashboard</h2>
                    <div>Welcome, <strong><?php echo $_SESSION['user_name']; ?></strong></div>
                </div>
                
                <!-- Stats Cards -->
                <div class="row">
                    <div class="col-md-4">
                        <div class="stat-card">
                            <div class="d-flex justify-content-between align-items-center">
                                <div>
                                    <h6>Total Orders</h6>
                                    <h2><?php echo $total_orders; ?></h2>
                                </div>
                                <div class="stat-icon">
                                    <i class="fas fa-shopping-cart"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="stat-card">
                            <div class="d-flex justify-content-between align-items-center">
                                <div>
                                    <h6>Total Spent</h6>
                                    <h2>$<?php echo number_format($total_spent, 2); ?></h2>
                                </div>
                                <div class="stat-icon">
                                    <i class="fas fa-dollar-sign"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="stat-card" style="border-left: 4px solid #ffc107;">
                            <div class="d-flex justify-content-between align-items-center">
                                <div>
                                    <h6>Pending Orders</h6>
                                    <h2><?php echo $pending_orders; ?></h2>
                                </div>
                                <div class="stat-icon">
                                    <i class="fas fa-clock"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- Products Section -->
                <div class="card mt-3">
                    <div class="card-header">
                        <h5 class="mb-0"><i class="fas fa-box"></i> Our Products</h5>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <?php while($product = $products->fetch_assoc()): ?>
                            <div class="col-md-4 mb-3">
                                <div class="product-card">
                                    <i class="fas fa-smoking" style="font-size: 48px; color: #CC0000;"></i>
                                    <h5 class="mt-2">Marlboro <?php echo $product['type']; ?></h5>
                                    <p class="text-muted"><?php echo $product['pack_size']; ?> sticks</p>
                                    <h4 class="text-danger">$<?php echo number_format($product['price'], 2); ?></h4>
                                    <a href="place_order.php?id=<?php echo $product['id']; ?>" class="btn btn-order btn-sm">
                                        <i class="fas fa-shopping-cart"></i> Order Now
                                    </a>
                                </div>
                            </div>
                            <?php endwhile; ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>