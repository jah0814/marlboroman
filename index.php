<?php
session_start();
require_once 'config/database.php';
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Marlboro - Welcome</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Arial', sans-serif;
            background: white;
        }
        
        .navbar {
            background: white;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            padding: 15px 0;
        }
        
        .navbar-brand {
            font-size: 28px;
            font-weight: bold;
            color: #CC0000 !important;
            letter-spacing: 2px;
        }
        
        .navbar-brand i {
            margin-right: 8px;
        }
        
        .btn-marlboro {
            background: #CC0000;
            color: white;
            border: none;
            padding: 8px 20px;
            border-radius: 30px;
            font-weight: bold;
            transition: all 0.3s;
            text-decoration: none;
            display: inline-block;
        }
        
        .btn-marlboro:hover {
            background: #990000;
            color: white;
            transform: translateY(-2px);
        }
        
        .btn-outline-marlboro {
            border: 2px solid #CC0000;
            color: #CC0000;
            background: transparent;
            padding: 8px 20px;
            border-radius: 30px;
            font-weight: bold;
            text-decoration: none;
            transition: all 0.3s;
            display: inline-block;
        }
        
        .btn-outline-marlboro:hover {
            background: #CC0000;
            color: white;
        }
        
        .hero-section {
            background: linear-gradient(rgba(0,0,0,0.5), rgba(0,0,0,0.5)), url('https://picsum.photos/id/104/1920/800');
            background-size: cover;
            background-position: center;
            height: 60vh;
            display: flex;
            align-items: center;
            justify-content: center;
            text-align: center;
            color: white;
        }
        
        .hero-content h1 {
            font-size: 64px;
            font-weight: bold;
            margin-bottom: 20px;
        }
        
        .hero-content p {
            font-size: 20px;
            margin-bottom: 30px;
        }
        
        .product-card {
            border: none;
            border-radius: 15px;
            overflow: hidden;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
            transition: all 0.3s;
            background: white;
            margin-bottom: 20px;
        }
        
        .product-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 10px 25px rgba(204,0,0,0.2);
        }
        
        .product-card .card-body {
            padding: 20px;
            text-align: center;
        }
        
        .product-card i {
            font-size: 48px;
            color: #CC0000;
        }
        
        .feature-card {
            border: none;
            border-radius: 15px;
            overflow: hidden;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
            transition: all 0.3s;
            background: white;
        }
        
        .feature-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 10px 25px rgba(204,0,0,0.2);
        }
        
        .feature-card img {
            width: 100%;
            height: 250px;
            object-fit: cover;
        }
        
        .feature-card .card-body {
            padding: 20px;
        }
        
        .footer {
            background: #111;
            color: white;
            padding: 40px 0;
            margin-top: 50px;
        }
        
        .footer a {
            color: white;
            text-decoration: none;
        }
        
        .footer a:hover {
            color: #CC0000;
        }
        
        .welcome-badge {
            background: #CC0000;
            color: white;
            padding: 5px 15px;
            border-radius: 20px;
            font-size: 14px;
            margin-left: 10px;
        }
        
        .dashboard-btn {
            background: #CC0000;
            color: white;
            border-radius: 25px;
            padding: 8px 20px;
            margin-right: 10px;
        }
        
        .dashboard-btn:hover {
            background: #990000;
            color: white;
        }
        
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }
        
        .product-card, .feature-card {
            animation: fadeIn 0.6s ease-out;
        }
    </style>
</head>
<body>

<!-- Navigation -->
<nav class="navbar navbar-expand-lg sticky-top">
    <div class="container">
        <a class="navbar-brand" href="index.php">
            <i class="fas fa-smoking"></i> MARLBORO
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav ms-auto align-items-center">
                <?php if(isset($_SESSION['user_id'])): ?>
                    <!-- User is logged in -->
                    <li class="nav-item">
                        <a class="nav-link" href="user/dashboard.php">
                            <i class="fas fa-store"></i> Shop
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="user/my_orders.php">
                            <i class="fas fa-shopping-cart"></i> My Orders
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="user/profile.php">
                            <i class="fas fa-user"></i> Profile
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="btn btn-outline-danger btn-sm" href="logout.php">
                            <i class="fas fa-sign-out-alt"></i> Logout
                        </a>
                    </li>
                    <li class="nav-item">
                        <span class="welcome-badge">
                            <i class="fas fa-user-check"></i> <?php echo $_SESSION['user_name']; ?>
                        </span>
                    </li>
                    
                <?php elseif(isset($_SESSION['admin_logged_in'])): ?>
                    <!-- Admin is logged in - Show Dashboard button -->
                    <li class="nav-item">
                        <a class="dashboard-btn" href="admin/dashboard.php">
                            <i class="fas fa-tachometer-alt"></i> Dashboard
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="btn btn-outline-danger btn-sm" href="logout.php">
                            <i class="fas fa-sign-out-alt"></i> Logout
                        </a>
                    </li>
                    <li class="nav-item">
                        <span class="welcome-badge">
                            <i class="fas fa-user-shield"></i> Admin
                        </span>
                    </li>
                    
                <?php else: ?>
                    <!-- No one is logged in -->
                    <li class="nav-item">
                        <a class="nav-link" href="explore.php">Explore</a>
                    </li>
                    <li class="nav-item">
                        <a class="btn btn-outline-marlboro me-2" href="login.php">
                            <i class="fas fa-lock"></i> Login
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="btn btn-marlboro" href="register.php">
                            <i class="fas fa-user-plus"></i> Register
                        </a>
                    </li>
                <?php endif; ?>
            </ul>
        </div>
    </div>
</nav>

<!-- Hero Section -->
<div class="hero-section">
    <div class="hero-content">
        <h1>Welcome to Marlboro World</h1>
        <p>Explore the finest tobacco experience across the globe</p>
        <?php if(isset($_SESSION['user_id'])): ?>
            <a href="user/dashboard.php" class="btn-marlboro btn-lg">
                <i class="fas fa-store"></i> Start Shopping
            </a>
        <?php elseif(isset($_SESSION['admin_logged_in'])): ?>
            <a href="admin/dashboard.php" class="btn-marlboro btn-lg">
                <i class="fas fa-tachometer-alt"></i> Go to Dashboard
            </a>
        <?php else: ?>
            <a href="register.php" class="btn-marlboro btn-lg">
                <i class="fas fa-user-plus"></i> Create Account
            </a>
            <a href="login.php" class="btn-outline-marlboro btn-lg ms-2">
                <i class="fas fa-sign-in-alt"></i> Login
            </a>
        <?php endif; ?>
    </div>
</div>

<!-- Products Section -->
<div class="container mt-5">
    <h2 class="text-center mb-5" style="color: #CC0000; font-weight: bold;">
        <i class="fas fa-box"></i> Our Premium Products
    </h2>
    <div class="row">
        <?php
        $products = $conn->query("SELECT * FROM products WHERE quantity > 0 LIMIT 6");
        if($products->num_rows > 0):
            while($product = $products->fetch_assoc()):
        ?>
        <div class="col-md-4 mb-4">
            <div class="product-card">
                <div class="card-body">
                    <i class="fas fa-smoking"></i>
                    <h4 class="mt-2">Marlboro <?php echo $product['type']; ?></h4>
                    <p class="text-muted">Pack: <?php echo $product['pack_size']; ?> sticks</p>
                    <h3 class="text-danger">$<?php echo number_format($product['price'], 2); ?></h3>
                    <p>Stock: <?php echo $product['quantity']; ?> available</p>
                    
                    <?php if(isset($_SESSION['user_id'])): ?>
                        <a href="user/place_order.php?id=<?php echo $product['id']; ?>" class="btn btn-marlboro">
                            <i class="fas fa-shopping-cart"></i> Order Now
                        </a>
                    <?php elseif(isset($_SESSION['admin_logged_in'])): ?>
                        <a href="admin/products.php" class="btn btn-outline-secondary">
                            <i class="fas fa-edit"></i> Manage Products
                        </a>
                    <?php else: ?>
                        <a href="login.php" class="btn btn-outline-marlboro">
                            <i class="fas fa-lock"></i> Login to Order
                        </a>
                    <?php endif; ?>
                </div>
            </div>
        </div>
        <?php 
            endwhile;
        else:
        ?>
        <div class="col-12 text-center">
            <p>No products available at the moment.</p>
        </div>
        <?php endif; ?>
    </div>
</div>

<!-- Destinations Section -->
<div class="container mt-5">
    <h2 class="text-center mb-5" style="color: #CC0000; font-weight: bold;">
        <i class="fas fa-globe-asia"></i> Global Destinations
    </h2>
    <div class="row">
        <div class="col-md-4 mb-4">
            <div class="feature-card">
                <img src="https://picsum.photos/id/104/400/300" alt="Thailand">
                <div class="card-body">
                    <h5 class="card-title">Buddha Temple, Thailand</h5>
                    <p class="card-text">Experience the spiritual journey in the land of smiles</p>
                    <span class="text-muted"><i class="fas fa-map-marker-alt text-danger"></i> Thailand</span>
                </div>
            </div>
        </div>
        <div class="col-md-4 mb-4">
            <div class="feature-card">
                <img src="https://picsum.photos/id/106/400/300" alt="Kerala">
                <div class="card-body">
                    <h5 class="card-title">Kerala, India</h5>
                    <p class="card-text">God's own country - Backwaters and beaches</p>
                    <span class="text-muted"><i class="fas fa-map-marker-alt text-danger"></i> India</span>
                </div>
            </div>
        </div>
        <div class="col-md-4 mb-4">
            <div class="feature-card">
                <img src="https://picsum.photos/id/96/400/300" alt="Indonesia">
                <div class="card-body">
                    <h5 class="card-title">Indonesia</h5>
                    <p class="card-text">Paradise islands and rich cultural heritage</p>
                    <span class="text-muted"><i class="fas fa-map-marker-alt text-danger"></i> Indonesia</span>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Footer -->
<footer class="footer">
    <div class="container">
        <div class="row">
            <div class="col-md-4">
                <h4 style="color: #CC0000;">MARLBORO</h4>
                <p>Authentic taste since 1924</p>
            </div>
            <div class="col-md-4">
                <h5>Quick Links</h5>
                <ul class="list-unstyled">
                    <li><a href="index.php">Home</a></li>
                    <li><a href="explore.php">Explore</a></li>
                    <?php if(isset($_SESSION['user_id'])): ?>
                        <li><a href="user/dashboard.php">Shop</a></li>
                        <li><a href="user/profile.php">My Account</a></li>
                    <?php elseif(isset($_SESSION['admin_logged_in'])): ?>
                        <li><a href="admin/dashboard.php">Admin Panel</a></li>
                    <?php else: ?>
                        <li><a href="login.php">Login</a></li>
                        <li><a href="register.php">Register</a></li>
                    <?php endif; ?>
                </ul>
            </div>
            <div class="col-md-4">
                <h5>Follow Us</h5>
                <i class="fab fa-facebook fa-2x me-2"></i>
                <i class="fab fa-instagram fa-2x me-2"></i>
                <i class="fab fa-twitter fa-2x"></i>
            </div>
        </div>
        <hr>
        <p class="text-center mb-0">&copy; 2024 Marlboro. All rights reserved.</p>
    </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>