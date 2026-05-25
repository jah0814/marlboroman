<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Marlboro Inventory System</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        /* Your CSS styles */
        .navbar {
            background: white;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            padding: 12px 0;
        }
        .navbar-brand {
            color: #CC0000 !important;
            font-weight: bold;
            font-size: 28px;
            letter-spacing: 2px;
        }
        .navbar-brand i {
            margin-right: 8px;
        }
        .btn-outline-marlboro {
            border: 2px solid #CC0000;
            color: #CC0000;
            background: transparent;
            padding: 6px 20px;
            border-radius: 30px;
            font-weight: bold;
            text-decoration: none;
            transition: all 0.3s;
        }
        .btn-outline-marlboro:hover {
            background: #CC0000;
            color: white;
        }
        .welcome-badge {
            background: #CC0000;
            color: white;
            padding: 6px 15px;
            border-radius: 30px;
            font-size: 14px;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            margin-left: 10px;
        }
        .logout-btn {
            background: #333;
            color: white;
            padding: 6px 20px;
            border-radius: 30px;
            text-decoration: none;
            transition: all 0.3s;
            margin-left: 10px;
        }
        .logout-btn:hover {
            background: #555;
            color: white;
        }
    </style>
</head>
<body>

<!-- Simplified Navigation - Only Logo and Login/Logout -->
<nav class="navbar navbar-expand-lg sticky-top">
    <div class="container">
        <a class="navbar-brand" href="index.php">
            <i class="fas fa-smoking"></i> MARLBORO
        </a>
        
        <!-- Right side - only login/logout -->
        <div class="d-flex align-items-center">
            <?php if(isset($_SESSION['admin_logged_in']) && $_SESSION['admin_logged_in'] === true): ?>
                <!-- When logged in - show logout button and username -->
                <a href="../logout.php" class="logout-btn">
                    <i class="fas fa-sign-out-alt"></i> Logout
                </a>
                <span class="welcome-badge">
                    <i class="fas fa-user-shield"></i> <?php echo $_SESSION['admin_username']; ?>
                </span>
            <?php else: ?>
                <!-- When not logged in - show login button -->
                <a href="../login.php" class="btn-outline-marlboro">
                    <i class="fas fa-lock"></i> Admin Login
                </a>
            <?php endif; ?>
        </div>
    </div>
</nav>