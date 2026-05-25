<?php
session_start();
require_once '../config/database.php';

if(!isset($_SESSION['user_id'])) {
    header("Location: ../login.php");
    exit();
}

$user_id = $_SESSION['user_id'];
$user = $conn->query("SELECT * FROM users WHERE id = $user_id")->fetch_assoc();

$success = '';
$error = '';

if($_SERVER['REQUEST_METHOD'] == 'POST') {
    $full_name = $_POST['full_name'];
    $phone = $_POST['phone'];
    $address = $_POST['address'];
    
    $stmt = $conn->prepare("UPDATE users SET full_name = ?, phone = ?, address = ? WHERE id = ?");
    $stmt->bind_param("sssi", $full_name, $phone, $address, $user_id);
    
    if($stmt->execute()) {
        $_SESSION['user_name'] = $full_name;
        $success = "Profile updated successfully!";
        $user = $conn->query("SELECT * FROM users WHERE id = $user_id")->fetch_assoc();
    } else {
        $error = "Failed to update profile.";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Profile - Marlboro</title>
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
        .profile-card {
            background: white;
            border-radius: 15px;
            box-shadow: 0 5px 20px rgba(0,0,0,0.1);
            overflow: hidden;
        }
        .profile-header {
            background: linear-gradient(135deg, #CC0000 0%, #8B0000 100%);
            color: white;
            padding: 30px;
            text-align: center;
        }
        .btn-update {
            background: #CC0000;
            color: white;
            border-radius: 10px;
            padding: 12px;
            font-weight: bold;
            width: 100%;
        }
        .btn-update:hover {
            background: #990000;
        }
        .welcome-header {
            background: linear-gradient(135deg, #CC0000 0%, #8B0000 100%);
            color: white;
            padding: 20px;
            border-radius: 15px;
            margin-bottom: 20px;
        }
    </style>
</head>
<body>



<div class="container-fluid">
    <div class="row">
        <?php include 'includes/sidebar.php'; ?>
        
        <div class="col-md-10">
            <div class="p-4">
                <div class="welcome-header">
                    <h2><i class="fas fa-user"></i> My Profile</h2>
                    <p class="mb-0">Manage your personal information</p>
                </div>
                
                <div class="row justify-content-center mt-4">
                    <div class="col-md-8">
                        <div class="profile-card">
                            <div class="profile-header">
                                <i class="fas fa-user-circle fa-4x"></i>
                                <h3 class="mt-2"><?php echo $user['full_name']; ?></h3>
                                <p><?php echo $user['email']; ?></p>
                            </div>
                            <div class="p-4">
                                <?php if($success): ?>
                                    <div class="alert alert-success"><?php echo $success; ?></div>
                                <?php endif; ?>
                                <?php if($error): ?>
                                    <div class="alert alert-danger"><?php echo $error; ?></div>
                                <?php endif; ?>
                                
                                <form method="POST">
                                    <div class="mb-3">
                                        <label><i class="fas fa-user"></i> Full Name</label>
                                        <input type="text" name="full_name" class="form-control" value="<?php echo $user['full_name']; ?>" required>
                                    </div>
                                    <div class="mb-3">
                                        <label><i class="fas fa-phone"></i> Phone Number</label>
                                        <input type="text" name="phone" class="form-control" value="<?php echo $user['phone']; ?>">
                                    </div>
                                    <div class="mb-3">
                                        <label><i class="fas fa-map-marker-alt"></i> Delivery Address</label>
                                        <textarea name="address" class="form-control" rows="3"><?php echo $user['address']; ?></textarea>
                                    </div>
                                    <button type="submit" class="btn-update">
                                        <i class="fas fa-save"></i> Update Profile
                                    </button>
                                </form>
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