<?php
session_start();
include 'config/db.php';

// ១. ឆែកមើល Session (ការពារកុំឱ្យអ្នកផ្សេងចូល)
if (!isset($_SESSION['admin_id'])) {
    header('location:admin_login.php');
    exit();
}

// ២. ទាញយកស្ថិតិពី Database
// រាប់ចំនួនការកុម្ម៉ង់
$res_orders = mysqli_query($conn, "SELECT COUNT(id) as total FROM orders");
$count_orders = mysqli_fetch_assoc($res_orders)['total'];

// រាប់ចំនួនអតិថិជន (Users)
$res_users = mysqli_query($conn, "SELECT COUNT(id) as total FROM users WHERE role='customer'");
$count_users = mysqli_fetch_assoc($res_users)['total'];

// គណនាចំណូលសរុប
$res_income = mysqli_query($conn, "SELECT SUM(total_amount) as total FROM orders WHERE status='Completed'");
$total_income = mysqli_fetch_assoc($res_income)['total'] ?? 0;
?>

<!DOCTYPE html>
<html lang="km">
<head>
    <title>Admin Dashboard - Angkor Rice</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        body { font-family: 'Khmer OS Battambang', sans-serif; margin: 0; background: #f4f7f6; }
        .sidebar { width: 250px; height: 100vh; background: #2c3e50; position: fixed; color: white; padding-top: 20px; }
        .sidebar h2 { text-align: center; color: #f1c40f; }
        .sidebar a { display: block; color: white; padding: 15px 25px; text-decoration: none; transition: 0.3s; }
        .sidebar a:hover { background: #34495e; border-left: 5px solid #f1c40f; }
        
        .main-content { margin-left: 250px; padding: 30px; }
        .header { display: flex; justify-content: space-between; align-items: center; background: white; padding: 15px 30px; box-shadow: 0 2px 5px rgba(0,0,0,0.1); }
        
        .cards { display: grid; grid-template-columns: repeat(3, 1fr); gap: 20px; margin-top: 30px; }
        .card { background: white; padding: 25px; border-radius: 10px; box-shadow: 0 5px 15px rgba(0,0,0,0.05); display: flex; align-items: center; gap: 20px; }
        .card i { font-size: 3rem; color: #e67e22; }
        .card-info h3 { margin: 0; color: #888; font-size: 0.9rem; }
        .card-info p { margin: 5px 0 0; font-size: 1.5rem; font-weight: bold; color: #2c3e50; }
    </style>
</head>
<body>

<div class="sidebar">
    <h2>ANGKOR RICE</h2>
    <a href="dashboard.php"><i class="fas fa-home"></i> Dashboard</a>
    <a href="view_orders.php"><i class="fas fa-shopping-basket"></i> បញ្ជីទំនិញ</a>
    <a href="admin_orders.php"><i class="fas fa-shopping-basket"></i> ការកុម្ម៉ង់</a>
    <a href="admin.php"><i class="fas fa-box"></i> ទំនិញ</a>
    <a href="admin_messages.php"><i class="fas fa-box"></i> សារពីអតិថិជន</a>
    <a href="admin_reviews.php"><i class="fas fa-box"></i> Customer_Review</a>
     <a href="admin_customer.php"><i class="fas fa-box"></i> customer</a>
    <a href="logout.php" style="margin-top: 50px; color: #e74c3c;"><i class="fas fa-sign-out-alt"></i> ចាកចេញ</a>
</div>

<div class="main-content">
    <!-- <div class="header">
        <h1>ផ្ទាំងគ្រប់គ្រង (Dashboard)</h1>
        <span>សួស្តី, <strong><?php //echo $_SESSION['admin_user']; ?></strong></span>
    </div>

     -->

    <div class="cards">
        <div class="card">
            <i class="fas fa-shopping-cart"></i>
            <div class="card-info">
                <h3>ការកុម្ម៉ង់សរុប</h3>
                <p><?php echo $count_orders; ?> វិក្កយបត្រ</p>
            </div>
        </div>
        
        <div class="card">
            <i class="fas fa-users"></i>
            <div class="card-info">
                <h3>អតិថិជនសរុប</h3>
                <p><?php echo $count_users; ?> នាក់</p>
            </div>
        </div>

        <div class="card">
            <i class="fas fa-money-bill-wave"></i>
            <div class="card-info">
                <h3>ចំណូលដែលទទួលបាន</h3>
                <p>$<?php echo number_format($total_income, 2); ?></p>
            </div>
        </div>
    </div>

    <div style="margin-top: 40px; background: white; padding: 20px; border-radius: 10px;">
        <h3>សកម្មភាពថ្មីៗ</h3>
        <p style="color: #999;">មិនមានសកម្មភាពថ្មីនៅឡើយទេ។</p>
    </div>
</div>

</body>
</html>