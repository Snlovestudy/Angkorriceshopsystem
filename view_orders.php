<?php 
//session_start();
// if(!isset($_SESSION['admin_id'])){ header('location:login.php'); exit(); }

include 'config/db.php';
// include 'header.php';

// ================== DELETE ORDER ==================
if (isset($_GET['delete_id'])) {
    $delete_id = intval($_GET['delete_id']);

    // លុប order_items ជាមុនសិន (foreign key)
    mysqli_query($conn, "DELETE FROM order_items WHERE order_id = $delete_id");

    // បន្ទាប់មកលុប order
    mysqli_query($conn, "DELETE FROM orders WHERE id = $delete_id");

    // Redirect មកវិញ
    header("Location: " . $_SERVER['PHP_SELF']);
    exit();
}
?>

<link rel="stylesheet" href="style.css">

<?php
// ================== DASHBOARD STATS ==================

// ១. Total Revenue
$res_revenue = mysqli_query($conn, "SELECT SUM(total_amount) as total FROM orders WHERE status = 'Completed'");
$row_revenue = mysqli_fetch_assoc($res_revenue);
$total_revenue = $row_revenue['total'] ?? 0;

// ២. Total Orders
$res_orders = mysqli_query($conn, "SELECT COUNT(id) as count FROM orders");
$row_orders = mysqli_fetch_assoc($res_orders);
$total_orders = $row_orders['count'] ?? 0;

// ៣. Top Product
$res_top = mysqli_query($conn, "
    SELECT product_name, SUM(quantity) as qty 
    FROM order_items 
    GROUP BY product_name 
    ORDER BY qty DESC 
    LIMIT 1
");
$top_product = mysqli_fetch_assoc($res_top);
?>

<div style="padding:120px 10% 30px;">
    <h2>📊 Dashboard Summary</h2>

    <div style="display:flex; gap:20px; margin-top:20px; flex-wrap:wrap;">
        <div style="flex:1; background:#fff; padding:20px; border-radius:10px; box-shadow:0 5px 15px rgba(0,0,0,0.1);">
            <h4>Total Revenue</h4>
            <p style="font-size:20px; color:#27ae60;">$<?php echo number_format($total_revenue,2); ?></p>
        </div>

        <div style="flex:1; background:#fff; padding:20px; border-radius:10px; box-shadow:0 5px 15px rgba(0,0,0,0.1);">
            <h4>Total Orders</h4>
            <p style="font-size:20px;"><?php echo $total_orders; ?></p>
        </div>

        <div style="flex:1; background:#fff; padding:20px; border-radius:10px; box-shadow:0 5px 15px rgba(0,0,0,0.1);">
            <h4>Top Product</h4>
            <p style="font-size:16px;">
                <?php echo $top_product['product_name'] ?? 'N/A'; ?>
                (<?php echo $top_product['qty'] ?? 0; ?> sold)
            </p>
        </div>
    </div>
</div>

<div style="padding:20px 10%;">
    <h2>📦 ប្រវត្តិនៃការលក់ (Order History)</h2>

    <table border="1" style="width:100%; border-collapse: collapse; margin-top:20px;">
        <tr style="background:#5d4037; color:white;">
            <th style="padding:10px;">ID</th>
            <th>គណនី Login / ឈ្មោះក្នុង Form</th> <th>ទូរស័ព្ទ</th>
            <th>ទំនិញ</th>
            <th>ការទូទាត់</th> <th>សរុប</th>
            <th>ថ្ងៃខែ</th>
            <th>ស្ថានភាព</th>
            <th>Action</th>
        </tr>

        <?php
        // 💡 កែសម្រួល៖ ប្រើ LEFT JOIN ដើម្បីទាញយក Email របស់គណនីដែលបាន Login ទិញពិតប្រាកដ
        $sql = "SELECT orders.*, users.email as user_email 
                FROM orders 
                LEFT JOIN users ON orders.user_id = users.id 
                ORDER BY orders.id DESC";
        $res = mysqli_query($conn, $sql);

        while($order = mysqli_fetch_assoc($res)) {
            $o_id = $order['id'];
        ?>
        <tr>
            <td style="padding:10px; text-align: center;"><?php echo $o_id; ?></td>
            <td style="padding: 10px;">
                <small style="color: #7f8c8d; display: block;">🔑 <?php echo htmlspecialchars($order['user_email'] ?? 'មិនបាន Login'); ?></small>
                <strong>👤 <?php echo htmlspecialchars($order['customer_name']); ?></strong>
            </td>
            <td style="padding: 10px;"><?php echo htmlspecialchars($order['phone']); ?></td>

            <td style="padding: 10px;">
                <?php 
                $items = mysqli_query($conn, "SELECT * FROM order_items WHERE order_id = $o_id");
                while($i = mysqli_fetch_assoc($items)) {
                    echo "🌾 " . htmlspecialchars($i['product_name']) . " (x" . $i['quantity'] . ")<br>";
                }
                ?>
            </td>

            <td style="padding: 10px; text-align: center;">
                <span style="font-size: 0.9rem; display:block;"><?php echo $order['payment_method'] ?? 'COD'; ?></span>
                <?php if(!empty($order['payment_proof'])): ?>
                    <a href="payments/<?php echo $order['payment_proof']; ?>" target="_blank" style="color: #2980b9; font-size: 0.8rem; text-decoration: underline;">
                        🖼️ មើលរូបភាពផ្ទេរប្រាក់
                    </a>
                <?php endif; ?>
            </td>

            <td style="padding: 10px; font-weight: bold; color: #2c3e50;">$<?php echo number_format($order['total_amount'], 2); ?></td>
            <td style="padding: 10px; font-size: 0.85rem;"><?php echo date('d/m/Y H:i', strtotime($order['created_at'])); ?></td>

            <td style="text-align: center;">
                <strong style="color: <?php echo ($order['status'] == 'Completed') ? '#27ae60' : '#e67e22'; ?>">
                    <?php echo $order['status']; ?>
                </strong>
            </td>

            <td style="padding:10px; text-align: center;">
                <?php if($order['status'] == 'Pending'): ?>
                    <a href="update_status.php?id=<?php echo $o_id; ?>&status=Completed"
                       style="color:green; font-weight:bold; text-decoration:none; margin-right: 10px;">
                       ✅ Complete
                    </a>
                <?php else: ?>
                    <span style="color:#27ae60; margin-right: 10px;">✔️ Done</span>
                <?php endif; ?>

                 <a href="?delete_id=<?php echo $o_id; ?>"
                onclick="return confirm('តើអ្នកពិតជាចង់លុប order នេះមែនទេ?')"
                style="color:red; font-weight:bold; text-decoration:none;">
                🗑️ Delete
                </a>
            </td>
        </tr>
        <?php } ?>
    </table>
</div>

<div style="text-align:center; margin:30px;">
    <a href="javascript:history.back()" style="color:#d4af37; text-decoration:none;">
        ← ត្រឡប់ទៅទំព័រមុន
    </a>
</div>

