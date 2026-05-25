<?php
session_start();
require_once '../config/database.php';

if(!isset($_SESSION['user_id'])) {
    header("Location: ../login.php");
    exit();
}

$product_id = $_GET['id'];
$product = $conn->query("SELECT * FROM products WHERE id = $product_id")->fetch_assoc();

if(!$product) {
    header("Location: dashboard.php");
    exit();
}

$error = '';
$success = '';

if($_SERVER['REQUEST_METHOD'] == 'POST') {
    $quantity = $_POST['quantity'];
    $notes = $_POST['notes'];
    
    if($quantity > $product['quantity']) {
        $error = "Not enough stock! Available: " . $product['quantity'];
    } else {
        $total_price = $quantity * $product['price'];
        $order_number = 'ORD-' . time() . '-' . rand(100, 999);
        $user_id = $_SESSION['user_id'];
        
        $stmt = $conn->prepare("INSERT INTO orders (order_number, user_id, product_id, quantity, total_price, notes) VALUES (?, ?, ?, ?, ?, ?)");
        $stmt->bind_param("siiids", $order_number, $user_id, $product_id, $quantity, $total_price, $notes);
        
        if($stmt->execute()) {
            $new_quantity = $product['quantity'] - $quantity;
            $conn->query("UPDATE products SET quantity = $new_quantity WHERE id = $product_id");
            $success = "Order placed successfully! Order #: $order_number";
        } else {
            $error = "Failed to place order.";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Place Order - Marlboro</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        body {
            background: #f4f4f4;
        }
        .top-navbar {
            background: white;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            padding: 10px 0;
        }
        .top-navbar .navbar-brand {
            color: #CC0000 !important;
            font-weight: bold;
            font-size: 24px;
        }
        .btn-place-order {
            background: #CC0000;
            color: white;
            padding: 12px;
            border-radius: 10px;
            font-weight: bold;
            width: 100%;
        }
        .btn-place-order:hover {
            background: #990000;
        }
        .product-detail-card {
            background: white;
            border-radius: 15px;
            overflow: hidden;
            box-shadow: 0 5px 20px rgba(0,0,0,0.1);
        }
        .product-header {
            background: linear-gradient(135deg, #CC0000 0%, #8B0000 100%);
            color: white;
            padding: 30px;
            text-align: center;
        }
    </style>
</head>
<body>



<div class="container-fluid">
    <div class="row">
        <?php include 'includes/sidebar.php'; ?>
        
        <div class="col-md-10">
            <div class="p-4">
                <div class="row justify-content-center">
                    <div class="col-md-8">
                        <div class="product-detail-card">
                            <div class="product-header">
                                <i class="fas fa-smoking fa-4x"></i>
                                <h2 class="mt-2">Marlboro <?php echo $product['type']; ?></h2>
                                <p class="mb-0"><?php echo $product['pack_size']; ?> sticks per pack</p>
                            </div>
                            <div class="p-4 text-center">
                                <h1 class="text-danger">$<?php echo number_format($product['price'], 2); ?></h1>
                                <p>Available Stock: <strong><?php echo $product['quantity']; ?></strong></p>
                                
                                <?php if($success): ?>
                                    <div class="alert alert-success">
                                        <i class="fas fa-check-circle"></i> <?php echo $success; ?>
                                    </div>
                                    <a href="my_orders.php" class="btn btn-primary">View My Orders</a>
                                    <a href="dashboard.php" class="btn btn-secondary">Continue Shopping</a>
                                <?php elseif($error): ?>
                                    <div class="alert alert-danger"><?php echo $error; ?></div>
                                    <a href="dashboard.php" class="btn btn-primary">Back to Shop</a>
                                <?php else: ?>
                                    <form method="POST">
                                        <div class="mb-3">
                                            <label>Quantity</label>
                                            <input type="number" name="quantity" class="form-control" min="1" max="<?php echo $product['quantity']; ?>" required>
                                        </div>
                                        <div class="mb-3">
                                            <label>Notes (Optional)</label>
                                            <textarea name="notes" class="form-control" rows="3" placeholder="Special requests, delivery instructions..."></textarea>
                                        </div>
                                        <button type="submit" class="btn-place-order">
                                            <i class="fas fa-shopping-cart"></i> Place Order
                                        </button>
                                    </form>
                                <?php endif; ?>
                            </div>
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