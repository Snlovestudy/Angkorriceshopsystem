<?php
// ឆែកមើលថា តើបាន Login ឬនៅ?
if (session_status() === PHP_SESSION_NONE) { session_start(); }

if (!isset($_SESSION['admin_id'])) {
    header('location:admin_login.php');
    exit();
}
?>
<!DOCTYPE html>
<html lang="km">
<head>
    <meta charset="UTF-8">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        .admin-nav {
            background: #2c3e50;
            color: white;
            padding: 10px 5%;
            display: flex;
            justify-content: space-between;
            align-items: center;
            position: sticky;
            top: 0;
            z-index: 1000;
        }
        .admin-menu a {
            color: white;
            text-decoration: none;
            margin-right: 20px;
            font-size: 0.9rem;
        }
        .admin-profile {
            display: flex;
            align-items: center;
            gap: 10px;
        }
        .admin-profile img {
            width: 35px;
            height: 35px;
            border-radius: 50%;
            object-fit: cover;
            border: 2px solid #ecf0f1;
        }
        .logout-btn {
            background: #e74c3c;
            color: white;
            padding: 5px 12px;
            border-radius: 4px;
            text-decoration: none;
            font-size: 0.8rem;
        }
        .logout-btn:hover { background: #c0392b; }
    </style>
</head>
<body>

<div class="admin-nav">
    <div class="admin-menu">
        <strong style="font-size: 1.2rem; color: #f1c40f; margin-right: 30px;">ADMIN PANEL</strong>
        <a href="dashboard.php"><i class="fas fa-chart-line"></i> Dashboard</a>
        <a href="view_orders.php"><i class="fas fa-shopping-cart"></i> ការកុម្ម៉ង់</a>
        <a href="manage_products.php"><i class="fas fa-box"></i> គ្រប់គ្រងទំនិញ</a>
    </div>

    <div class="admin-profile">
        <span>សួស្តី, <strong><?php echo $_SESSION['admin_user']; ?></strong></span>
        <img src="images/<?php echo $_SESSION['admin_photo'] ?? 'default_user.png'; ?>" alt="Profile">
        <a href="logout.php" class="logout-btn"><i class="fas fa-sign-out-alt"></i> ចាកចេញ</a>
    </div>
</div>