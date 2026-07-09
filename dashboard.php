<?php
session_start();
include "config/db.php";

// ១. 💡 ជួសជុល៖ ដូរទៅជា 'Completed' (អក្សរ ជ ធំ) ឱ្យត្រូវនឹងទិន្នន័យពិតក្នុង Database កុំឱ្យគាំងឡើង $0.00
$income_query = mysqli_query($conn, "SELECT SUM(total_amount) as total FROM orders WHERE status = 'Completed'");
$income = mysqli_fetch_assoc($income_query);

// ២. 💡 ជួសជុល៖ ដូរទៅជា 'Pending' (អក្សរ P ធំ) 
$pending_query = mysqli_query($conn, "SELECT COUNT(id) as total FROM orders WHERE status = 'Pending'");
$pending = mysqli_fetch_assoc($pending_query);

// ៣. រាប់ចំនួនអតិថិជនសរុប
$user_query = mysqli_query($conn, "SELECT COUNT(id) as total FROM users");
$users = mysqli_fetch_assoc($user_query);

// ៤. 💡 ជួសជុល៖ ប្រើ LEFT JOIN ដើម្បីទាញយក Email គណនី Login ពិតប្រាកដរបស់អតិថិជនមកបង្ហាញក្នុងតារាងចុងក្រោយ
$recent_orders = mysqli_query($conn, "SELECT orders.*, users.email as user_email 
                                      FROM orders 
                                      LEFT JOIN users ON orders.user_id = users.id 
                                      ORDER BY orders.created_at DESC LIMIT 5");


// ទាញទិន្នន័យលក់សរុបប្រចាំខែនីមួយៗ ក្នុងឆ្នាំបច្ចុប្បន្ន
$sales_data = [];
for ($m = 1; $m <= 12; $m++) {
    // 💡 ជួសជុល៖ ដូរ status = 'Completed' ក្នុង Loop ដែរ ដើម្បីឱ្យក្រាហ្វទាញទិន្នន័យឡើងមកបង្ហាញត្រឹមត្រូវ
    $month_query = mysqli_query($conn, "SELECT SUM(total_amount) as total FROM orders 
                                        WHERE status = 'Completed' 
                                        AND MONTH(created_at) = '$m' 
                                        AND YEAR(created_at) = YEAR(CURRENT_DATE)");
    $month_res = mysqli_fetch_assoc($month_query);
    $sales_data[] = $month_res['total'] ?? 0; // បើគ្មានលក់សោះ ដាក់ 0
}
$sales_json = json_encode($sales_data);

?>

<!DOCTYPE html>
<html lang="km">
<head>
    <meta charset="UTF-8">
    <title>Admin Dashboard - Angkor Rice</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        body { font-family: 'Khmer OS Battambang', sans-serif; background: #f4f7f6; margin: 0; display: flex; }
        .sidebar { width: 250px; height: 100vh; background: #2c3e50; color: white; position: fixed; padding: 20px; }
        .main-content { margin-left: 250px; width: calc(100% - 250px); padding: 30px; }
        
        .card-container { display: flex; gap: 20px; margin-bottom: 30px; }
        .card { flex: 1; padding: 20px; border-radius: 10px; color: white; display: flex; align-items: center; justify-content: space-between; }
        .card.blue { background: #3498db; }
        .card.green { background: #27ae60; }
        .card.orange { background: #e67e22; }
        
        .card h3 { margin: 0; font-size: 2rem; }
        .card p { margin: 5px 0 0; opacity: 0.8; }
        .card i { font-size: 3rem; opacity: 0.3; }

        .recent-table { width: 100%; background: white; border-radius: 10px; border-collapse: collapse; overflow: hidden; box-shadow: 0 5px 15px rgba(0,0,0,0.05); }
        .recent-table th, .recent-table td { padding: 15px; text-align: left; border-bottom: 1px solid #eee; }
        .recent-table th { background: #f9f9f9; color: #555; }
    </style>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>
<body>

<div class="sidebar">
    <h2>Admin Panel</h2>
    <hr>
    <p><a href="dashboard.php" style="color:#3498db; text-decoration:none;">🏠 Dashboard</a></p>
    <p><a href="admin.php" style="color:white; text-decoration:none;">📦 Manager Product</a></p>
    <p><a href="admin_orders.php" style="color:white; text-decoration:none;">📦 Order</a></p>
    <p><a href="view_orders.php" style="color:white; text-decoration:none;">📜 Order History</a></p>
    <p><a href="admin_stock.php" style="color:white; text-decoration:none;">📦 Manager Stock</a></p>
    <p><a href="admin_reviews.php" style="color:white; text-decoration:none;">⭐ Customer_Review</a></p>
    <p><a href="admin_messages.php" style="color:white; text-decoration:none;">📩 Customer_Message</a></p>
    <p><a href="admin_customer.php" style="color:white; text-decoration:none;">👥 customer</a></p>

    <p><a href="logout.php" style="color:#e74c3c; text-decoration:none;">ចាកចេញ</a></p>
</div>

<div class="main-content">
    <h1>របាយការណ៍ទូទៅ</h1>
    
    <div class="card-container">
    
        <div class="card blue">
            <div>
                <h3>$<?php echo number_format($income['total'] ?? 0, 2); ?></h3>
                <p>ចំណូលសរុប (ជោគជ័យ)</p>
            </div>
            <i class="fas fa-dollar-sign"></i>
        </div>
        
        <div class="card orange">
            <div>
                <h3><?php echo $pending['total']; ?></h3>
                <p>ការកុម្ម៉ង់ថ្មី (Pending)</p>
            </div>
            <i class="fas fa-shopping-cart"></i>
        </div>

        <div class="card green">
            <div>
                <h3><?php echo $users['total']; ?></h3>
                <p>អតិថិជនសរុប</p>
            </div>
            <i class="fas fa-users"></i>
        </div>
    </div>
    
    <div style="background: white; padding: 20px; border-radius: 10px; box-shadow: 0 5px 15px rgba(0,0,0,0.05); margin-bottom: 30px;">
        <h3>📊 របាយការណ៍លក់ប្រចាំខែ (ឆ្នាំ <?php echo date('Y'); ?>)</h3>
        <canvas id="salesChart" style="max-height: 300px;"></canvas>
    </div>

    <h3>📜 ការកុម្ម៉ង់ចុងក្រោយ</h3>
    <table class="recent-table">
        <thead>
            <tr>
                <th>ID</th>
                <th>អតិថិជន / គណនី Login</th> <th>សរុប</th>
                <th>ស្ថានភាព</th>
                <th>កាលបរិច្ឆេទ</th>
            </tr>
        </thead>
        <tbody>
            <?php while($row = mysqli_fetch_assoc($recent_orders)): ?>
            <tr>
                <td>#<?php echo $row['id']; ?></td>
                <td>
                    <strong style="display: block; color: #2c3e50;"><?php echo htmlspecialchars($row['customer_name']); ?></strong>
                    <small style="color: #7f8c8d; font-size: 0.8rem;">🔑 <?php echo htmlspecialchars($row['user_email'] ?? 'មិនបាន Login'); ?></small>
                </td>
                <td style="font-weight: bold; color: #27ae60;">$<?php echo number_format($row['total_amount'], 2); ?></td>
                <td>
                    <span style="padding: 5px 12px; border-radius: 15px; font-size: 0.8rem; font-weight: bold; 
                                 background: <?php echo ($row['status']=='Completed') ? '#d4edda; color:#155724;' : '#fff3cd; color:#856404;'; ?>">
                        <?php echo $row['status']; ?>
                    </span>
                </td>
                <td><?php echo date('d M Y', strtotime($row['created_at'])); ?></td>
            </tr>
            <?php endwhile; ?>
        </tbody>
    </table>
</div>

</body>
</html>

<script>
const ctx = document.getElementById('salesChart').getContext('2d');
const salesChart = new Chart(ctx, {
    type: 'line', 
    data: {
        labels: ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'],
        datasets: [{
            label: 'ចំណូលសរុប ($)',
            data: <?php echo $sales_json; ?>,
            backgroundColor: 'rgba(39, 174, 96, 0.1)',
            borderColor: 'rgba(39, 174, 96, 1)',
            borderWidth: 3,
            tension: 0.3, 
            fill: true,
            pointBackgroundColor: 'rgba(39, 174, 96, 1)',
            pointRadius: 4
        }]
    },
    options: {
        responsive: true,
        plugins: {
            legend: { display: true, position: 'top' }
        },
        scales: {
            y: { 
                beginAtZero: true,
                ticks: {
                    callback: function(value) { return '$' + value; }
                }
            }
        }
    }
});
</script>