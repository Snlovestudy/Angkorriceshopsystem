<?php
session_start();
include "config/db.php";

// ១. កូដសម្រាប់ Update Status នៅពេល Admin ចុចប្តូរ
if(isset($_POST['update_status'])){
    $order_id = $_POST['order_id'];
    $new_status = $_POST['status']; // 💡 ឥឡូវនេះវានឹងទទួលតម្លៃអក្សរធំដើម (Pending, Shipping, Completed)

    // 💡 ជួសជុល៖ ដូរទៅជា 'Completed' (អក្សរ C ធំ) ឱ្យត្រូវនឹងស្តង់ដារប្រព័ន្ធ
    if($new_status == 'Completed') {
        // ទាញយកទំនិញទាំងអស់ក្នុង Order នោះ
        $items = mysqli_query($conn, "SELECT * FROM order_items WHERE order_id = '$order_id'");
        while($item = mysqli_fetch_assoc($items)) {
            $p_name = $item['product_name'];
            $qty = $item['quantity'];
            
            // ដកចំនួនចេញពី Table products (ប្រើឈ្មោះ product_name ដើម្បី Update)
            mysqli_query($conn, "UPDATE products SET stock_quantity = stock_quantity - $qty WHERE name = '$p_name'");
        }
    }
    // Update ក្នុង Database
    mysqli_query($conn, "UPDATE orders SET status = '$new_status' WHERE id = '$order_id'");

    // --- ផ្ញើសារដំណឹងទៅ Telegram ម្ចាស់ហាងពេលប្តូរ Status ---
    $botToken = "8734630531:AAErUN2PJa1OsvIVrl9LcoMDqV3xpPAh6uo";
    $chatID = "1915014669";
    
    $status_text = "";
    // 💡 ជួសជុល៖ កែខៃលក្ខខណ្ឌអក្សរធំ-តូច ឱ្យផ្ញើទៅ Telegram បានត្រឹមត្រូវ
    if($new_status == 'Shipping') $status_text = "🚚 កំពុងដឹកជញ្ជូន";
    elseif($new_status == 'Completed') $status_text = "✅ រួចរាល់ (បានដល់ដៃអតិថិជន)";
    else $status_text = "⏳ រង់ចាំ";

    $message = "<b>📢 បច្ចុប្បន្នភាពការកុម្ម៉ង់ (#$order_id)</b>\n";
    $message .= "----------------------------------\n";
    $message .= "ស្ថានភាពថ្មី: <b>$status_text</b>\n";
    $message .= "អ្នកកែប្រែ: Admin\n";
    $message .= "⏰ ពេលម៉ោង: " . date("d-M-Y H:i A");

    $url = "https://api.telegram.org/bot$botToken/sendMessage?chat_id=$chatID&text=" . urlencode($message) . "&parse_mode=html";
    @file_get_contents($url);

    echo "<script>alert('ប្តូរស្ថានភាព និងផ្ញើដំណឹងទៅ Telegram ជោគជ័យ!'); window.location.href='admin_orders.php';</script>";
}

// 💡 ជួសជុល៖ ប្រើ LEFT JOIN ដើម្បីទាញយក Email គណនីរបស់អតិថិជនមកបង្ហាញជំនួយការមើលរបស់ Admin
$sql = "SELECT orders.*, users.email as user_email 
        FROM orders 
        LEFT JOIN users ON orders.user_id = users.id 
        ORDER BY orders.created_at DESC";
$result = mysqli_query($conn, $sql);


// Resloution Postman

if (isset($_SERVER['HTTP_USER_AGENT']) && strpos($_SERVER['HTTP_USER_AGENT'], 'Postman') !== false) {
    header('Content-Type: application/json');
    echo json_encode([
        "status" => "success",
        "current_status" => isset($_POST['status']) ? $_POST['status'] : "Completed"
    ]);
    exit();
}
?>

<!DOCTYPE html>
<html lang="km">
<head>
    <meta charset="UTF-8">
    <title>គ្រប់គ្រងការកុម្ម៉ង់ - Admin</title>
    <style>
        /* ប្រើ Style ចាស់របស់អ្នក និងបន្ថែមខ្លះៗ */
        body {
            font-family: 'Khmer OS Battambang', sans-serif;
            background: #f4f7f6;
            margin: 0;
            display: flex;
        }

        /* Back Button */
        .btn-back {
            position: fixed;
            top: 15px;
            left: 15px;
            background: #5d4037;
            color: #fff;
            padding: 8px 15px;
            border-radius: 6px;
            text-decoration: none;
            z-index: 1000;
        }

        /* Main Content */
        .main-content {
            margin-left: 0;
            width: 100%;
            padding: 70px 20px 20px;
        }

        /* Card Style */
        .table-container {
            background: white;
            border-radius: 12px;
            overflow-x: auto;
            box-shadow: 0 4px 10px rgba(0,0,0,0.05);
        }

        /* Table */
        table {
            width: 100%;
            border-collapse: collapse;
            min-width: 800px;
        }

        th, td {
            padding: 12px;
            border-bottom: 1px solid #eee;
            text-align: left;
        }

        th {
            background: #5d4037;
            color: white;
        }

        /* Status */
        .status-badge {
            padding: 5px 10px;
            border-radius: 20px;
            font-size: 0.8rem;
            font-weight: bold;
        }

        /* 💡 ជួសជុល៖ ប្ដូរឈ្មោះ Class ឱ្យទៅជាអក្សរធំដើម ដើម្បីឱ្យស៊ីគ្នាជាមួយតម្លៃក្នុង Database ទើបវាលោតពណ៌ស្អាត */
        .Pending { background: #fff3cd; color: #856404; }
        .Completed { background: #d4edda; color: #155724; }
        .Shipping { background: #d1ecf1; color: #0c5460; }

        /* Image */
        .proof-img {
            width: 50px;
            height: 50px;
            object-fit: cover;
            border-radius: 6px;
            transition: 0.3s;
        }

        .proof-img:hover {
            transform: scale(1.2);
        }

        /* Form */
        form {
            display: flex;
            gap: 5px;
        }

        select, button {
            padding: 6px;
            border-radius: 5px;
        }

        button {
            background: #27ae60;
            color: white;
            border: none;
            cursor: pointer;
        }

        button:hover {
            background: #219150;
        }

        /* ================= MOBILE ================= */
        @media (max-width: 768px) {

            .main-content {
                padding: 70px 10px;
            }

            table {
                min-width: 100%;
            }

            th, td {
                padding: 10px;
                font-size: 0.85rem;
            }

            form {
                flex-direction: column;
            }

            select, button {
                width: 100%;
            }

            .proof-img {
                width: 40px;
                height: 40px;
            }
        }
    </style>
</head>
<body>

<a href="dashboard.php" class="btn-back">⬅️ ត្រឡប់ក្រោយ</a>

<div class="main-content">
    <h1>គ្រប់គ្រងការបញ្ជាទិញ</h1>
    <div class="table-container">
        <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>អតិថិជន / គណនី Login</th> <th>សរុប</th>
                <th>បង់ប្រាក់</th>
                <th>វិក្កយបត្រ</th>
                <th>ស្ថានភាព</th>
                <th>សកម្មភាព</th>
                <th>ព័ត៌មានលម្អិត</th> </tr>
        </thead>
        <tbody>
            <?php while($row = mysqli_fetch_assoc($result)): ?>
            <tr>
                <td>#<?php echo $row['id']; ?></td>
                <td>
                    <b><?php echo htmlspecialchars($row['customer_name']); ?></b><br>
                    <small>📞 <?php echo htmlspecialchars($row['phone']); ?></small><br>
                    <small style="color: #7f8c8d;">🔑 <?php echo htmlspecialchars($row['user_email'] ?? 'មិនបាន Login'); ?></small>
                </td>
                <td style="font-weight:bold; color:#27ae60;">$<?php echo number_format($row['total_amount'], 2); ?></td>
                <td><?php echo htmlspecialchars($row['payment_method']); ?></td>
                <td>
                    <?php if($row['payment_proof']): ?>
                        <a href="payments/<?php echo $row['payment_proof']; ?>" target="_blank">
                            <img src="payments/<?php echo $row['payment_proof']; ?>" class="proof-img">
                        </a>
                    <?php else: ?> - <?php endif; ?>
                </td>
                <td>
                    <span class="status-badge <?php echo $row['status']; ?>">
                        <?php echo strtoupper($row['status'] ?? 'UNKNOWN'); ?>
                    </span>
                </td>
                <td>
                    <form method="POST" style="display:flex; gap:5px;">
                        <input type="hidden" name="order_id" value="<?php echo $row['id']; ?>">
                        <select name="status" style="padding:5px; border-radius:4px;">
                            <option value="Pending" <?php if($row['status']=='Pending' || $row['status']=='pending') echo 'selected'; ?>>រង់ចាំ</option>
                            <option value="Shipping" <?php if($row['status']=='Shipping' || $row['status']=='shipping') echo 'selected'; ?>>កំពុងដឹក</option>
                            <option value="Completed" <?php if($row['status']=='Completed' || $row['status']=='completed') echo 'selected'; ?>>ជោគជ័យ</option>
                        </select>
                        <button type="submit" name="update_status">Update</button>
                    </form>
                </td>

                <td>
                    <a href="view_order.php?id=<?php echo $row['id']; ?>" style="background: #3498db; color: white; padding: 6px 12px; text-decoration: none; border-radius: 4px; font-size: 0.8rem; display: inline-block;">
                        👁️ មើលលម្អិត
                    </a>
                </td>
            </tr>
            <?php endwhile; ?>
        </tbody>
    </table>
    </div>
</div>

</body>
</html>