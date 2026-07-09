<?php 
include "config/db.php";

// 💡 ជួសជុល៖ ប្រើ intval ដើម្បីការពារសុវត្ថិភាពទិន្នន័យ ID ពីការវាយប្រហារ (SQL Injection)
// Delete review
if (isset($_GET['delete'])) {
    $id = intval($_GET['delete']);
    $conn->query("DELETE FROM reviews WHERE id=$id");
    header("Location: admin_reviews.php");
    exit();
}

// 💡 ជួសជុល និងបន្ថែម៖ ប្រើការ JOIN Table ដើម្បីបង្ហាញឈ្មោះអតិថិជន និងឈ្មោះផលិតផលពិតប្រាកដ
$sql = "SELECT reviews.*, users.username, products.name as p_name 
        FROM reviews 
        LEFT JOIN users ON reviews.user_id = users.id 
        LEFT JOIN products ON reviews.product_id = products.id 
        ORDER BY reviews.created_at DESC";

$result = $conn->query($sql);
?>



<style>
body { 
    font-family: 'Khmer OS Battambang', Arial, sans-serif; 
    background: #f4f6f9; 
    margin: 0;
}

.reviews-container {
    width: 90%;
    max-width: 1200px;
    margin: 5rem auto;
    padding: 20px;
    background: #fff;
    border-radius: 12px;
    box-shadow: 0 4px 15px rgba(0,0,0,0.05);
}

h2 { 
    text-align: center; 
    margin-bottom: 25px; 
    color: #2c3e50;
}

table { 
    width: 100%; 
    border-collapse: collapse; 
    background: white; 
    border-radius: 8px;
    overflow: hidden;
    margin-top: 15px;
}

th, td { 
    padding: 14px; 
    border-bottom: 1px solid #eee; 
    text-align: center; 
}

th { 
    background: #5d4037; /* ពណ៌ត្នោតចាស់ឱ្យស៊ីគ្នានឹងប្រព័ន្ធ Angkor Rice */
    color: white; 
    font-size: 0.95rem;
}

tr:hover {
    background: #fcfcfc;
}

.stars {
    color: #f1c40f;
    font-weight: bold;
}

.delete { 
    background: #e74c3c; 
    color: white; 
    padding: 6px 14px; 
    text-decoration: none; 
    border-radius: 5px;
    font-size: 13px;
    font-weight: bold;
    display: inline-block;
    transition: 0.2s;
}

.delete:hover { 
    opacity: 0.9; 
    transform: translateY(-1px);
}

/* 💡 បន្ថែម៖ រៀបចំ Style ប៊ូតុងត្រឡប់ទៅ Dashboard ឱ្យស្អាតលេចធ្លោ */
.back-container {
    width: 90%;
    max-width: 1200px;
    margin: 10rem auto 0;
    text-align: left;
}
.back-link {
    text-decoration: none;
    background: #5d4037;
    color: white;
    padding: 10px 20px;
    border-radius: 6px;
    font-weight: bold;
    display: inline-block;
    font-size: 0.9rem;
    box-shadow: 0 2px 5px rgba(0,0,0,0.1);
    transition: 0.2s;
}
.back-link:hover {
    background: #4e342e;
    transform: translateY(-1px);
}
</style>

<link rel="stylesheet" href="style.css">

<div class="back-container">
    <a href="dashboard.php" class="back-link">
        🏠 ត្រឡប់ទៅ Dashboard
    </a>
</div>

<div class="reviews-container">
    <h2>📢 Admin - Manage Reviews</h2>

    <div style="overflow-x: auto;">
        <table class="body1">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Customer (អតិថិជន)</th>
                    <th>Product (ផលិតផល)</th>
                    <th>Rating (ពិន្ទុ)</th>
                    <th>Comment (មតិយោបល់)</th>
                    <th>Action (សកម្មភាព)</th>
                </tr>
            </thead>
            <tbody>
                <?php 
                if($result && $result->num_rows > 0) {
                    while($row = $result->fetch_assoc()) { 
                ?>
                <tr>
                    <td>#<?= $row['id'] ?></td>
                    <td style="font-weight: bold; color: #2c3e50;">
                        <?= !empty($row['username']) ? htmlspecialchars($row['username']) : 'ភ្ញៀវទូទៅ (ID: '.$row['user_id'].')' ?>
                    </td>
                    <td style="color: #5d4037; font-weight: bold;">
                        <?= !empty($row['p_name']) ? htmlspecialchars($row['p_name']) : 'ផលិតផល (ID: '.$row['product_id'].')' ?>
                    </td>
                    <td class="stars">
                        <?= str_repeat("⭐", $row['rating']) ?>
                    </td>
                    <td style="text-align: left; max-width: 300px; word-wrap: break-word;">
                        <?= htmlspecialchars($row['comment']) ?>
                    </td>
                    <td>
                        <a class="delete" href="?delete=<?= $row['id'] ?>" onclick="return confirm('តើអ្នកពិតជាចង់លុបការវាយតម្លៃនេះមែនទេ?')">Delete</a>
                    </td>
                </tr>
                <?php 
                    } 
                } else {
                    echo "<tr><td colspan='6' style='padding: 30px; color: #999;'>❌ មិនទាន់មានការវាយតម្លៃពីអតិថិជនឡើយ។</td></tr>";
                }
                ?>
            </tbody>
        </table>
    </div>
</div>

