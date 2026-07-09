<?php 
// ១. បើក session ដោយសុវត្ថិភាព មិនឱ្យជាន់គ្នាបង្កកំហុស Call Stack ឡើយ
// if (session_status() === PHP_SESSION_NONE) {
//     session_start();
// }

include 'config/db.php';
include 'header.php';

$total_price = 0;
$cart_items = isset($_SESSION['cart']) ? $_SESSION['cart'] : [];
?>

<link rel="stylesheet" href="style.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
<link href="https://fonts.googleapis.com/css2?family=Kantumruy+Pro:wght@300;400;700&display=swap" rel="stylesheet">

<style>
    body { font-family: 'Kantumruy Pro', sans-serif; background: #fcfcfc; }
    
    /* រៀបចំស្តាយតារាង (Table) ឱ្យមានរបៀបរៀបរយ និងមើលទៅប្រណីត */
    .cart-table { width: 100%; border-collapse: collapse; margin-top: 25px; background: white; border-radius: 12px; overflow: hidden; box-shadow: 0 8px 25px rgba(0,0,0,0.03); border: 1px solid #eee; }
    .cart-table th { background: #5d4037; color: white; padding: 18px 15px; font-weight: bold; font-size: 1rem; text-align: left; }
    .cart-table td { padding: 15px; border-bottom: 1px solid #f5f5f5; color: #444; vertical-align: middle; }
    .cart-table tr:hover { background: #fdfdfd; } /* Effect ពេលដាក់ម៉ៅស៍ពីលើជួរនីមួយៗ */
    
    /* ស្តាយសម្រាប់ប៊ូតុង បូក/ដក ចំនួនទំនិញ */
    .qty-btn { text-decoration: none; padding: 6px 12px; background: #f0f0f0; color: #333; border-radius: 6px; font-weight: bold; transition: 0.2s; font-size: 1rem; }
    .qty-btn:hover { background: #d4af37; color: white; }
    
    /* ស្តាយសម្រាប់ប៊ូតុង លុបទំនិញ និងប៊ូតុងបង់ប្រាក់ */
    .btn-delete {  text-decoration: none; font-weight: bold; display: inline-flex; align-items: center; gap: 5px; transition: 0.2s; }
    .btn-delete:hover { color: #c0392b; transform: scale(1.05); }
    
    .btn-checkout {
        background: #5d4037; color: white; padding: 14px 30px; text-decoration: none; border-radius: 8px; 
        display: inline-flex; align-items: center; gap: 10px; font-weight: bold; transition: 0.3s; box-shadow: 0 4px 12px rgba(93, 64, 55, 0.2);
    }
    .btn-checkout:hover { background: #d4af37; transform: translateY(-2px); box-shadow: 0 6px 15px rgba(212, 175, 55, 0.3); }
</style>

<div style="padding: 120px 10% 80px; min-height: 75vh;">
    <h2 style="color: #5d4037; font-size: 2rem; font-weight: 700; display: flex; align-items: center; gap: 12px;">
        <i class="fas fa-shopping-cart" style="color: #d4af37;"></i> កន្ត្រកទំនិញរបស់អ្នក
    </h2>
    
    <?php if (!empty($cart_items)): ?>
        <table class="cart-table">
            <thead>
                <tr>
                    <th style="padding-left: 25px; width: 120px;">រូបភាព</th>
                    <th>ផលិតផល</th>
                    <th>តម្លៃឯកតា</th>
                    <th style="text-align: center;">ចំនួន</th>
                    <th>សរុប</th>
                    <th style="text-align: center; width: 100px;">សកម្មភាព</th>
                </tr>
            </thead>
            
            <tbody>
                <?php 
                // ទាញយកតែ Keys (ID ផលិតផល) មកប្រើក្នុង SQL
                $ids = implode(',', array_keys($cart_items));
                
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
                            <td style="padding-left: 25px;">
                                <img src="images/<?php echo htmlspecialchars($item['image']); ?>" style="width: 65px; height: 65px; object-fit: contain; background: #fff; border: 1px solid #eee; border-radius: 8px; padding: 5px;">
                            </td>
                            <td style="font-weight: bold; color: #333;"><?php echo htmlspecialchars($item['name']); ?></td>
                            <td style="font-weight: 600; color: #555;">$<?php echo number_format($item['price'], 2); ?></td>
                            
                            <td style="text-align: center;">
                                <div style="display: inline-flex; align-items: center; gap: 12px; background: #f9f9f9; padding: 6px 12px; border-radius: 8px; border: 1px solid #eaeaea;">
                                    <a href="update_cart.php?id=<?php echo $id; ?>&action=remove" class="qty-btn">-</a>
                                    <span style="font-weight: bold; font-size: 1.1rem; min-width: 25px; text-align: center; color: #333;"><?php echo $qty; ?></span>
                                    <a href="update_cart.php?id=<?php echo $id; ?>&action=add" class="qty-btn">+</a>
                                </div>
                            </td>
                            
                            <td style="font-weight: bold; color: #d4af37; font-size: 1.05rem;">$<?php echo number_format($subtotal, 2); ?></td>
                            <td style="text-align: center;">
                                <a href="remove_item.php?id=<?php echo $id; ?>" class="btn-delete" onclick="return confirm('តើអ្នកពិតជាចង់លុបទំនិញនេះចេញមែនទេ?')">
                                    <i class="far fa-trash-alt"></i> លុប
                                </a>
                            </td>
                        </tr>
                <?php 
                    }
                } 
                ?>
            </tbody>
            
            <!-- <tfoot>
                <tr style="background: #fdfcf9; font-weight: bold; font-size: 1.1rem; border-top: 2px solid #eee;">
                    <td colspan="4" style="padding: 20px; text-align: right; color: #5d4037;">សរុបរួម៖</td>
                    <td colspan="2" style="padding: 20px; color: #d4af37; font-size: 1.3rem; font-weight: 800;">$<?php echo number_format($total_price, 2); ?></td>
                </tr>
            </tfoot> -->
        </table>
        
        <div style="margin-top: 35px; text-align: right;">
            <a href="checkout.php" class="btn-checkout">
                <i class="fas fa-credit-card"></i> បន្តទៅកាន់ការទូទាត់
            </a>
        </div>
        
    <?php else: ?>
        <div style="text-align: center; padding: 60px 20px; background: white; border-radius: 12px; border: 2px dashed #ddd; margin-top: 30px;">
            <i class="fas fa-shopping-basket" style="font-size: 3.5rem; color: #ccc; margin-bottom: 15px;"></i>
            <p style="color: #888; font-size: 1.1rem; margin-bottom: 20px;">មិនទាន់មានទំនិញនៅក្នុងកន្ត្រករបស់អ្នកនៅឡើយទេ។</p>
            <a href="products.php" class="btn-checkout" style="padding: 12px 25px; font-size: 0.95rem;">
                <i class="fas fa-store"></i> ទៅកាន់ទំព័រទិញទំនិញ
            </a>
        </div>
    <?php endif; ?>
</div>

<?php include 'footer.php'; ?>