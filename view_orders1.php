<?php 
//session_start();
//  if(!isset($_SESSION['admin_id'])){ header('location:login.php'); exit(); }
include 'config/db.php';
include 'header.php';
?>
<link rel="stylesheet" href="style.css">

<?php
// ១. គណនាការលក់សរុប (Total Revenue)
$res_revenue = mysqli_query($conn, "SELECT SUM(total_amount) as total FROM orders WHERE status = 'Completed'");
$row_revenue = mysqli_fetch_assoc($res_revenue);
$total_revenue = $row_revenue['total'] ?? 0;

// ២. រាប់ចំនួនការកុម្ម៉ង់ទាំងអស់
$res_orders = mysqli_query($conn, "SELECT COUNT(id) as count FROM orders");
$row_orders = mysqli_fetch_assoc($res_orders);
$total_orders = $row_orders['count'] ?? 0;

// ៣. រកផលិតផលដែលលក់ដាច់បំផុត (Top Selling Product)
$res_top = mysqli_query($conn, "SELECT product_name, SUM(quantity) as qty FROM order_items GROUP BY product_name ORDER BY qty DESC LIMIT 1");
$top_product = mysqli_fetch_assoc($res_top);
?>


<div style="padding:150px 10%;">
    <h2>📦 ប្រវត្តិនៃការលក់ (Order History)</h2>
    <table border="1" style="width: 100%; border-collapse: collapse; margin-top: 20px;">
        <tr style="background: #5d4037; color: white;">
            <th style="padding: 10px;">ID</th>
            <th>អតិថិជន</th>
            <th>ទូរស័ព្ទ</th>
            <th>ទំនិញ</th>
            <th>សរុប</th>
            <th>ថ្ងៃខែ</th>
            <th>ស្ថានភាព</th>
        </tr>
        <?php
        $res = mysqli_query($conn, "SELECT * FROM orders ORDER BY id DESC");
        while($order = mysqli_fetch_assoc($res)) {
            $o_id = $order['id'];
            ?>
            <tr>
                <td style="padding: 10px;"><?php echo $o_id; ?></td>
                <td><?php echo $order['customer_name']; ?></td>
                <!-- <td>// echo $order['phone']; ?></td> -->
                 <td>
                <?php if($order['status'] == 'Pending'): ?>
                    <a href="update_status.php?id=<?php echo $order['id']; ?>&status=Completed" 
                    style="color: green; font-weight: bold; text-decoration: none;">✅ បញ្ជាក់ថាដឹកជញ្ជូនរួច</a>
                <?php else: ?>
                    <span style="color: #27ae60;">✔️ រួចរាល់</span>
                <?php endif; ?>
            </td>
                <td>
                    <?php 
                    $items = mysqli_query($conn, "SELECT * FROM order_items WHERE order_id = $o_id");
                    while($i = mysqli_fetch_assoc($items)) {
                        echo $i['product_name'] . " (x" . $i['quantity'] . ")<br>";
                    }
                    ?>
                </td>
                <td>$<?php echo number_format($order['total_amount'], 2); ?></td>
                <td><?php echo $order['created_at']; ?></td>
                <td><strong><?php echo $order['status']; ?></strong></td>
            </tr>
        <?php } ?>
    </table>
</div>

<div class="back-container">
    <a href="javascript:history.back()" class="back-link">
        ← ត្រឡប់ទៅទំព័រមុន
    </a>
</div>

<?php include 'footer.php'; ?>