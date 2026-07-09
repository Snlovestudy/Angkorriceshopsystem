<?php 
//session_start();
include 'config/db.php';
include 'header.php';

$total_price = 0;
$cart_items = isset($_SESSION['cart']) ? $_SESSION['cart'] : 0;
// $cart_items = array_map('intval', $cart_items);
// $ids = implode(',', $cart_items);
?>

<link rel="stylesheet" href="style.css">

<div style="padding: 100px 10%;">
    <h2>កន្ត្រកទំនិញរបស់អ្នក</h2>
    
    <?php if (!empty($cart_items)): ?>
        <table style="width: 100%; border-collapse: collapse; margin-top: 20px;">
            <tr style="background: #f4f4f4; text-align: left;">
                <th style="padding: 15px;">រូបភាព</th>
                <th>ផលិតផល</th>
                <th>តម្លៃឯកតា</th>
                <th>ចំនួន</th>
                <th>សរុប</th>
                <th>សកម្មភាព</th>
            </tr>
            
           <tbody>
            <?php 
            if (!empty($cart_items)) {
                // ទាញយកតែ Keys (ID ផលិតផល) មកប្រើក្នុង SQL
                $ids = implode(',', array_keys($cart_items));
                // $sql = "SELECT * FROM products WHERE id IN ($ids)";
                // $result = mysqli_query($conn, $sql);
                 if(!empty($ids)){
                    $sql = "SELECT * FROM products WHERE id IN ($ids)";
                    $result = mysqli_query($conn, $sql);
                      while($item = mysqli_fetch_assoc($result)) {
                    $id = $item['id'];
                    $qty = $cart_items[$id]; // ចំនួនដែលអតិថិជនកុម្ម៉ង់
                    $subtotal = $item['price'] * $qty; // តម្លៃសរុបតាមមុខទំនិញ
                    $total_price += $subtotal;
                    ?>
                    <tr>
                        <td><img src="images/<?php echo $item['image']; ?>" width="50"></td>
                        <td><?php echo $item['name']; ?></td>
                        <td>$<?php echo number_format($item['price'], 2); ?></td>
                        <td style="text-align: center; display: flex; align-items: center; justify-content: center; gap: 10px; padding: 15px;">
                        <a href="update_cart.php?id=<?php echo $id; ?>&action=remove" 
                        style="text-decoration: none; padding: 5px 10px; background: #eee; color: #333; border-radius: 3px; font-weight: bold;">-</a>
                        
                        <span style="font-weight: bold; font-size: 1.1rem;"><?php echo $qty; ?></span>
                        
                        <a href="update_cart.php?id=<?php echo $id; ?>&action=add" 
                        style="text-decoration: none; padding: 5px 10px; background: #eee; color: #333; border-radius: 3px; font-weight: bold;">+</a>
                      </td>
                        <td>$<?php echo number_format($subtotal, 2); ?></td>
                        <td><a href="remove_item.php?id=<?php echo $id; ?>" style="color:red;">លុប</a></td>
                    </tr>
                <?php }
            } else {
                echo "<tr><td colspan='6' style='padding:20px; text-align:center;'>កន្ត្រកទំនិញទំនេរ</td></tr>";
            }
                 }
              
            ?>
        </tbody>
        <?php if (!empty($cart_items)): ?>
        <tfoot>
            <tr style="background: #fafafa; font-weight: bold;">
                <td colspan="2" style="padding: 15px; text-align: right;">សរុបរួម៖</td>
                <td colspan="2">$<?php echo number_format($total_price, 2); ?></td>
            </tr>
        </tfoot>
        <?php endif; ?>
        </table>
        
<?php endif; ?>
      <?php if (!empty($cart_items)): ?>
        <div style="margin-top: 30px; text-align: right;">
            <a href="checkout.php" style="
                background: #27ae60; 
                color: white; 
                padding: 12px 25px; 
                text-decoration: none; 
                border-radius: 5px; 
                display: inline-block;
                font-weight: bold;
                transition: 0.3s;
            ">បន្តទៅកាន់ការទូទាត់</a>
        </div>
    <?php endif; ?>

</div>

<?php include 'footer.php'; ?>