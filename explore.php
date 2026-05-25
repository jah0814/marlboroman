<?php
session_start();
require_once 'config/database.php';
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Explore - Marlboro</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        .destination-hero {
            background: linear-gradient(rgba(0,0,0,0.6), rgba(0,0,0,0.6)), url('https://picsum.photos/id/104/1920/600');
            background-size: cover;
            background-position: center;
            height: 50vh;
            display: flex;
            align-items: center;
            justify-content: center;
            text-align: center;
            color: white;
            margin-bottom: 50px;
        }
        
        .product-card {
            transition: all 0.3s;
            margin-bottom: 20px;
            cursor: pointer;
        }
        
        .product-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 5px 20px rgba(204,0,0,0.2);
        }
        
        .destination-card {
            transition: all 0.3s;
            margin-bottom: 20px;
            cursor: pointer;
            overflow: hidden;
            border-radius: 15px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        
        .destination-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 5px 20px rgba(204,0,0,0.2);
        }
        
        .destination-card img {
            width: 100%;
            height: 200px;
            object-fit: cover;
            transition: transform 0.3s;
        }
        
        .destination-card:hover img {
            transform: scale(1.05);
        }
        
        .destination-card .card-body {
            padding: 20px;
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
        }
        
        .nav-link {
            color: #333 !important;
            font-weight: 500;
        }
        
        .nav-link:hover {
            color: #CC0000 !important;
        }
        
        .btn-outline-marlboro {
            border: 2px solid #CC0000;
            color: #CC0000;
            background: transparent;
            padding: 8px 20px;
            border-radius: 30px;
            text-decoration: none;
        }
        
        .btn-outline-marlboro:hover {
            background: #CC0000;
            color: white;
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
            <ul class="navbar-nav ms-auto">
                <li class="nav-item">
                    <a class="nav-link" href="index.php">Home</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="explore.php">Explore</a>
                </li>
                <?php if(isset($_SESSION['admin_logged_in']) && $_SESSION['admin_logged_in'] === true): ?>
                    <li class="nav-item">
                        <a class="nav-link" href="admin/dashboard.php">
                            <i class="fas fa-tachometer-alt"></i> Dashboard
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="logout.php">
                            <i class="fas fa-sign-out-alt"></i> Logout
                        </a>
                    </li>
                    <li class="nav-item">
                        <span class="welcome-badge">
                            <i class="fas fa-user-shield"></i> <?php echo $_SESSION['admin_username']; ?>
                        </span>
                    </li>
                <?php else: ?>
                    <li class="nav-item">
                        <a class="btn btn-outline-marlboro" href="login.php">Admin Login</a>
                    </li>
                <?php endif; ?>
            </ul>
        </div>
    </div>
</nav>

<!-- Hero Section - Removed back button -->
<div class="destination-hero">
    <div>
        <h1>Explore Marlboro World</h1>
        <p>Discover our premium products and global destinations</p>
    </div>
</div>

<div class="container">
    <div class="row">
        <div class="col-md-8">
            <h2 class="mb-4" style="color: #CC0000;"><i class="fas fa-smoking"></i> Our Premium Products</h2>
            <div class="row">
                <?php
                $products = $conn->query("SELECT * FROM products ORDER BY id");
                if($products && $products->num_rows > 0):
                    while($product = $products->fetch_assoc()):
                ?>
                <div class="col-md-6">
                    <div class="card product-card">
                        <div class="card-body">
                            <div class="d-flex justify-content-between align-items-center">
                                <div>
                                    <i class="fas fa-smoking" style="font-size: 48px; color: #CC0000;"></i>
                                    <h4 class="mt-2">Marlboro <?php echo $product['type']; ?></h4>
                                    <p class="text-muted">Pack: <?php echo $product['pack_size']; ?> sticks</p>
                                    <h3 class="text-danger">$<?php echo number_format($product['price'], 2); ?></h3>
                                    <span class="badge bg-<?php 
                                        echo $product['status'] == 'In Stock' ? 'success' : ($product['status'] == 'Low Stock' ? 'warning' : 'danger'); 
                                    ?>">
                                        <?php echo $product['status']; ?>
                                    </span>
                                </div>
                                <div>
                                    <div style="width: 100px; height: 100px; background: #f0f0f0; border-radius: 10px; display: flex; align-items: center; justify-content: center;">
                                        <i class="fas fa-box" style="font-size: 50px; color: #CC0000;"></i>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <?php 
                    endwhile;
                else:
                ?>
                <div class="col-12">
                    <div class="alert alert-info">No products found. Please add products in the admin dashboard.</div>
                </div>
                <?php endif; ?>
            </div>
        </div>
        
        <div class="col-md-4">
            <div class="card mb-4">
                <div class="card-header bg-danger text-white">
                    <h5 class="mb-0"><i class="fas fa-globe"></i> Global Destinations</h5>
                </div>
                <div class="card-body">
                    <div class="destination-card mb-3">
                        <img src="https://picsum.photos/id/104/400/250" alt="Buddha Temple">
                        <div class="card-body">
                            <h5><i class="fas fa-map-marker-alt text-danger"></i> Buddha Temple, Thailand</h5>
                            <p class="text-muted">Spiritual journey in the land of smiles</p>
                        </div>
                    </div>
                    <div class="destination-card mb-3">
                        <img src="https://picsum.photos/id/106/400/250" alt="Kerala">
                        <div class="card-body">
                            <h5><i class="fas fa-map-marker-alt text-danger"></i> Kerala, India</h5>
                            <p class="text-muted">God's own country - Backwaters and beaches</p>
                        </div>
                    </div>
                    <div class="destination-card">
                        <img src="https://picsum.photos/id/96/400/250" alt="Indonesia">
                        <div class="card-body">
                            <h5><i class="fas fa-map-marker-alt text-danger"></i> Indonesia</h5>
                            <p class="text-muted">Paradise islands and rich cultural heritage</p>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="card">
                <div class="card-header bg-danger text-white">
                    <h5 class="mb-0"><i class="fas fa-star"></i> Why Choose Marlboro</h5>
                </div>
                <div class="card-body">
                    <ul class="list-unstyled">
                        <li class="mb-2"><i class="fas fa-check-circle text-success"></i> Premium Quality Tobacco</li>
                        <li class="mb-2"><i class="fas fa-check-circle text-success"></i> Global Availability</li>
                        <li class="mb-2"><i class="fas fa-check-circle text-success"></i> Authentic Taste Since 1924</li>
                        <li class="mb-2"><i class="fas fa-check-circle text-success"></i> Trusted Worldwide</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</div>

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
                    <?php if(isset($_SESSION['admin_logged_in'])): ?>
                        <li><a href="admin/dashboard.php">Dashboard</a></li>
                        <li><a href="logout.php">Logout</a></li>
                    <?php else: ?>
                        <li><a href="login.php">Admin Login</a></li>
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