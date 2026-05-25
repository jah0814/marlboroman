<?php
$current_page = basename($_SERVER['PHP_SELF']);
?>
<div class="col-md-2 p-0 sidebar">
    <div class="sidebar-header text-center py-4">
        <a href="../index.php" style="color: white; text-decoration: none;">
            <i class="fas fa-smoking fa-3x"></i>
            <h4 class="mt-2">MARLBORO</h4>
            <small>Customer Panel</small>
        </a>
    </div>
    <hr>
    <div class="sidebar-menu">
        <a href="dashboard.php" class="sidebar-item <?php echo $current_page == 'dashboard.php' ? 'active' : ''; ?>">
            <i class="fas fa-tachometer-alt"></i>
            <span>Dashboard</span>
        </a>
        
        <a href="my_orders.php" class="sidebar-item <?php echo $current_page == 'my_orders.php' ? 'active' : ''; ?>">
            <i class="fas fa-shopping-cart"></i>
            <span>My Orders</span>
        </a>
        
        <a href="profile.php" class="sidebar-item <?php echo $current_page == 'profile.php' ? 'active' : ''; ?>">
            <i class="fas fa-user"></i>
            <span>My Profile</span>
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
    background: linear-gradient(180deg, #CC0000 0%, #8B0000 100%);
    min-height: 100vh;
    color: white;
    display: flex;
    flex-direction: column;
    position: sticky;
    top: 0;
    box-shadow: 2px 0 15px rgba(0,0,0,0.1);
}

.sidebar-header {
    border-bottom: 1px solid rgba(255,255,255,0.15);
    padding: 20px;
    text-align: center;
}

.sidebar-header a {
    display: block;
}

.sidebar-header i {
    font-size: 48px;
}

.sidebar-header h4 {
    font-weight: bold;
    letter-spacing: 2px;
    margin-top: 10px;
    margin-bottom: 5px;
}

.sidebar-header small {
    opacity: 0.8;
    font-size: 11px;
}

.sidebar-menu {
    flex: 1;
    margin-top: 20px;
}

.sidebar-item {
    display: flex;
    align-items: center;
    gap: 12px;
    padding: 12px 25px;
    margin: 5px 15px;
    color: white;
    text-decoration: none;
    transition: all 0.3s ease;
    border-radius: 12px;
}

.sidebar-item i {
    width: 24px;
    font-size: 18px;
}

.sidebar-item span {
    font-size: 14px;
    font-weight: 500;
}

.sidebar-item:hover {
    background: rgba(255,255,255,0.15);
    transform: translateX(5px);
}

.sidebar-item.active {
    background: rgba(255,255,255,0.25);
}

.sidebar-footer {
    margin-top: auto;
    padding-bottom: 20px;
}

.sidebar-footer hr {
    border-color: rgba(255,255,255,0.15);
    margin: 10px 20px;
}

.logout {
    margin: 5px 15px;
}

.logout:hover {
    background: rgba(139,0,0,0.6);
}

/* Responsive */
@media (max-width: 768px) {
    .sidebar {
        min-height: auto;
        position: relative;
    }
    
    .sidebar-item span {
        font-size: 13px;
    }
    
    .sidebar-header h4 {
        font-size: 20px;
    }
}
</style>