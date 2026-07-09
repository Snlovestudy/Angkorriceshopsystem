<?php
session_start();
include "config/db.php";

// កូដសម្រាប់ Update ស្តុកពេល Admin បញ្ចូលបន្ថែម
if(isset($_POST['update_stock'])){
    $p_id = $_POST['product_id'];
    $new_qty = intval($_POST['quantity']); // ប្រើ intval ដើម្បីធានាជាលេខទិន្នន័យសុទ្ធ
    
    mysqli_query($conn, "UPDATE products SET stock_quantity = stock_quantity + $new_qty WHERE id = '$p_id'");
    
    // 💡 ជួសជុល៖ ប្រើ JavaScript Redirect ទៅទំព័រដដែល ដើម្បបង្ការការបុកទិន្នន័យស្ទួនពេល Admin ចុច Refresh អេក្រង់
    echo "<script>alert('បញ្ចូលស្តុកជោគជ័យ!'); window.location.href='admin_stock.php';</script>";
    exit();
}

$products = mysqli_query($conn, "SELECT * FROM products ORDER BY id DESC"); // បង្ហាញទំនិញថ្មីៗនៅខាងលើ
?>

<!DOCTYPE html>
<html lang="km">
<head>
    <meta charset="UTF-8">
    <title>គ្រប់គ្រងស្តុកអង្ករ</title>
    <style>
        body { font-family: 'Khmer OS Battambang', sans-serif; background: #f4f7f6; padding: 30px; margin: 0; }
        
        /* 💡 ផ្នែកបន្ថែម៖ ថែមស្ទីលឱ្យប៊ូតុងត្រឡប់ក្រោយឱ្យមើលទៅឃើញស្អាតសមរម្យ */
        .btn-back { 
            display: inline-block;
            background: #5d4037; 
            color: #fff; 
            padding: 8px 15px; 
            border-radius: 6px; 
            text-decoration: none; 
            margin-bottom: 20px;
            font-size: 0.9rem;
        }
        .btn-back:hover { background: #4e342e; }

        .stock-container { background: white; padding: 25px; border-radius: 12px; box-shadow: 0 4px 10px rgba(0,0,0,0.05); }
        .stock-table { width: 100%; border-collapse: collapse; background: white; }
        th, td { padding: 15px; border-bottom: 1px solid #eee; text-align: left; }
        th { background: #2c3e50; color: white; }
        .low-stock { color: #d63031; font-weight: bold; background: #ffeaa7; padding: 2px 8px; border-radius: 4px; }
        
        input[type="number"] { padding: 6px; border: 1px solid #ddd; border-radius: 4px; }
        button { font-family: 'Khmer OS Battambang', sans-serif; font-weight: bold; border-radius: 4px; }
    </style>
</head>
<body>

    <a href="dashboard.php" class="btn-back">⬅️ ត្រឡប់ក្រោយទៅ Dashboard</a>
    
    <div class="stock-container">
        <h2>📦 គ្រប់គ្រងស្តុកអង្ករក្នុងឃ្លាំង</h2>
        <p style="color: #7f8c8d; margin-bottom: 20px;">អ្នកអាចពិនិត្យមើលចំនួនអង្ករដែលនៅសល់ក្នុងឃ្លាំង និងបញ្ចូលបន្ថែមនៅទីនេះ។</p>
        
        <table class="stock-table">
            <thead>
                <tr>
                    <th>ឈ្មោះអង្ករ</th>
                    <th>ចំនួនក្នុងស្តុក (បាវ)</th>
                    <th>បន្ថែមស្តុកថ្មី</th>
                </tr>
            </thead>
            <tbody>
                <?php while($row = mysqli_fetch_assoc($products)): ?>
                <tr>
                    <td style="font-weight: bold; color: #2c3e50;"><?php echo htmlspecialchars($row['name']); ?></td>
                    <td>
                        <span class="<?php echo ($row['stock_quantity'] < 10) ? 'low-stock' : ''; ?>">
                            <?php echo $row['stock_quantity']; ?> បាវ
                            <?php if($row['stock_quantity'] < 10) echo "⚠️ (ស្តុកជិតអស់!)"; ?>
                        </span>
                    </td>
                    <td>
                        <form method="POST" style="display:flex; gap:10px; align-items: center;">
                            <input type="hidden" name="product_id" value="<?php echo $row['id']; ?>">
                            <input type="number" name="quantity" placeholder="ចំនួនបន្ថែម" min="1" required style="width:120px;">
                            <button type="submit" name="update_stock" style="background:#27ae60; color:white; border:none; cursor:pointer; padding:7px 15px;">➕ ថែមស្តុក</button>
                        </form>
                    </td>
                </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>
</body>
</html>