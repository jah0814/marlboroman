<?php
$current_page = basename($_SERVER['PHP_SELF']);
?>
<div class="col-md-2 p-0 sidebar">
    <div class="sidebar-header text-center py-4">
        <i class="fas fa-smoking fa-3x"></i>
        <h3 class="mt-2 mb-0">MARLBORO</h3>
        <small>Inventory System</small>
    </div>
    
    <div class="sidebar-menu">
    <a href="dashboard.php" class="sidebar-item <?php echo $current_page == 'dashboard.php' ? 'active' : ''; ?>">
        <i class="fas fa-tachometer-alt"></i>
        <span>Dashboard</span>
    </a>
    
    <a href="products.php" class="sidebar-item <?php echo $current_page == 'products.php' ? 'active' : ''; ?>">
        <i class="fas fa-boxes"></i>
        <span>Products</span>
    </a>
    
    <a href="add_product.php" class="sidebar-item <?php echo $current_page == 'add_product.php' ? 'active' : ''; ?>">
        <i class="fas fa-plus-circle"></i>
        <span>Add Product</span>
    </a>
    
    <a href="orders.php" class="sidebar-item <?php echo $current_page == 'orders.php' ? 'active' : ''; ?>">
        <i class="fas fa-shopping-cart"></i>
        <span>Customer Orders</span>
    </a>
    
    <a href="stock_logs.php" class="sidebar-item <?php echo $current_page == 'stock_logs.php' ? 'active' : ''; ?>">
        <i class="fas fa-history"></i>
        <span>Stock Logs</span>
    </a>
</div>
    
    <div class="sidebar-footer">
        <hr>
        <a href="../logout.php" class="sidebar-item logout">
            <i class="fas fa-sign-out-alt"></i>
            <span>Logout</span>
        </a>
    </div>
</div>

<style>
.sidebar {
    background: #CC0000;
    min-height: 100vh;
    color: white;
    display: flex;
    flex-direction: column;
    position: sticky;
    top: 0;
    box-shadow: 2px 0 10px rgba(0,0,0,0.1);
}

.sidebar-header {
    border-bottom: 1px solid rgba(255,255,255,0.2);
    margin-bottom: 20px;
}

.sidebar-header i {
    font-size: 48px;
}

.sidebar-header h3 {
    font-weight: bold;
    letter-spacing: 2px;
}

.sidebar-header small {
    opacity: 0.8;
    font-size: 12px;
}

.sidebar-menu {
    flex: 1;
}

.sidebar-item {
    display: flex;
    align-items: center;
    gap: 12px;
    padding: 14px 25px;
    color: white;
    text-decoration: none;
    transition: all 0.3s ease;
    margin: 5px 10px;
    border-radius: 10px;
}

.sidebar-item i {
    width: 24px;
    font-size: 18px;
}

.sidebar-item span {
    font-size: 15px;
    font-weight: 500;
}

.sidebar-item:hover {
    background: rgba(255,255,255,0.1);
    transform: translateX(5px);
}

.sidebar-item.active {
    background: #990000;
    border-left: 4px solid white;
}

.sidebar-footer {
    margin-top: auto;
    padding-bottom: 20px;
}

.sidebar-footer hr {
    border-color: rgba(255,255,255,0.2);
    margin: 10px 20px;
}

.logout {
    margin-top: 10px;
}

.logout:hover {
    background: #8B0000;
}

/* Responsive */
@media (max-width: 768px) {
    .sidebar {
        min-height: auto;
        position: relative;
    }
    
    .sidebar-item span {
        font-size: 14px;
    }
    
    .sidebar-header h3 {
        font-size: 20px;
    }
}
</style>