<?php 
include 'config/db.php';
include 'header.php';

$id = $_GET['id']; // ចាប់យក ID ផលិតផល
$sql = "SELECT * FROM products WHERE id = $id";
$result = mysqli_query($conn, $sql);
$product = mysqli_fetch_assoc($result);
?>

<link rel="stylesheet" href="style.css">

<div style="padding: 100px 10%; display: flex; gap: 50px; flex-wrap: wrap;">
    <div style="flex: 1; border: 1px solid #ddd; padding: 20px; border-radius: 10px;">
        <h3>ទំនិញដែលអ្នកកុម្ម៉ង់</h3>
        <div style="display: flex; gap: 20px; margin-top: 20px;">
            <img src="images/<?php echo $product['image']; ?>" width="100">
            <div>
                <h4><?php echo $product['name']; ?></h4>
                <p>តម្លៃ: $<?php echo $product['price']; ?></p>
            </div>
        </div>
    </div>

    <div style="flex: 1.5; background: #f9f9f9; padding: 30px; border-radius: 10px;">
        <h3>ព័ត៌មានសម្រាប់ដឹកជញ្ជូន</h3>
        <form action="send_to_telegram.php" method="POST" style="display: flex; flex-direction: column; gap: 15px; margin-top: 20px;">
            <input type="hidden" name="product_name" value="<?php echo $product['name']; ?>">
            <input type="hidden" name="product_price" value="<?php echo $product['price']; ?>">
            
            <input type="text" name="customer_name" placeholder="ឈ្មោះពេញ" required style="padding: 12px; border: 1px solid #ddd; border-radius: 5px;">
            <input type="tel" name="customer_phone" placeholder="លេខទូរស័ព្ទ" required style="padding: 12px; border: 1px solid #ddd; border-radius: 5px;">
            <textarea name="address" placeholder="អាសយដ្ឋានដឹកជញ្ជូន" rows="3" required style="padding: 12px; border: 1px solid #ddd; border-radius: 5px;"></textarea>
            
            <button type="submit" class="add-btn" style="background: #27ae60;">បញ្ជាក់ការទិញតាម Telegram</button>
        </form>
    </div>
</div>

<?php include 'footer.php'; ?>

/////////////////////////////////////////#27ae60
<?php 
//session_start();
include 'config/db.php';
include 'header.php';

if (!isset($_SESSION['user_id'])) {
    echo "<script>alert('សូមចូលប្រើប្រាស់ជាមុនសិន!'); window.location.href='login.php';</script>";
    exit();
}

if (!isset($_SESSION['cart']) || empty($_SESSION['cart'])) {
    echo "<script>alert('កន្ត្រកទំនិញរបស់អ្នកទទេ!'); window.location.href='index.php';</script>";
    exit();
}
$total_price = 0;
?>

<link rel="stylesheet" href="style.css">

<style>
    .checkout-btn {
        background: #27ae60; color: white; border: none; padding: 15px; 
        font-size: 1.1rem; border-radius: 5px; cursor: pointer; transition: 0.3s; font-weight: bold;
    }
    .checkout-btn:hover { background: #219150; transform: translateY(-2px); box-shadow: 0 5px 15px rgba(39, 174, 96, 0.3); }
    .input-field { padding: 12px; border: 1px solid #ddd; border-radius: 5px; margin-top: 5px; outline: none; transition: 0.3s; }
    .input-field:focus { border-color: #27ae60; box-shadow: 0 0 5px rgba(39, 174, 96, 0.2); }
</style>

<div style="padding: 120px 10% 80px; background: #f9f9f9; min-height: 80vh;">
    <h2 style="text-align: center; color: #5d4037; margin-bottom: 40px; font-size: 2rem;">📋 បញ្ជាក់ការបញ្ជាទិញ</h2>
    
    <div style="display: flex; gap: 40px; flex-wrap: wrap;">
        <div style="flex: 1.5; background: white; padding: 35px; border-radius: 15px; box-shadow: 0 10px 30px rgba(0,0,0,0.05);">
            <h3 style="margin-bottom: 25px; color: #333; border-bottom: 2px solid #f4f4f4; padding-bottom: 15px;">
                <i class="fas fa-truck"></i> ព័ត៌មានដឹកជញ្ជូន
            </h3>
            <form action="process_checkout.php" method="POST" enctype="multipart/form-data" style="display: flex; flex-direction: column; gap: 20px;">
                <div style="display: flex; flex-direction: column;">
                    <label>ឈ្មោះពេញ *</label>
                    <input type="text" name="name" class="input-field" required placeholder="ឧទាហរណ៍៖ សុខ ជា">
                </div>

                <div style="display: flex; flex-direction: column;">
                    <label>លេខទូរស័ព្ទ *</label>
                    <input type="tel" name="phone" class="input-field" required placeholder="012 345 678">
                </div>

                <div style="display: flex; flex-direction: column;">
                    <label>អាសយដ្ឋានដឹកជញ្ជូន *</label>
                    <textarea name="address" rows="3" class="input-field" required placeholder="ផ្ទះលេខ, ផ្លូវ, សង្កាត់, ខណ្ឌ..."></textarea>
                </div>

                <div style="margin-top: 10px; background: #f9f9f9; padding: 15px; border-radius: 8px;">
                    <label><strong>ជ្រើសរើសវិធីបង់ប្រាក់ *</strong></label>
                    <div style="margin-top: 10px; display: flex; gap: 20px;">
                        <label><input type="radio" name="payment_method" value="COD" checked onclick="document.getElementById('qr_upload').style.display='none'"> បង់លុយផ្ទាល់ (COD)</label>
                        <label><input type="radio" name="payment_method" value="QR" onclick="document.getElementById('qr_upload').style.display='block'"> បង់តាម QR Code</label>
                    </div>

                    <div id="qr_upload" style="display: none; margin-top: 15px; border-top: 1px dashed #ccc; padding-top: 15px; text-align: center;">
                        <p style="font-size: 0.85rem; color: #d4af37;">សូមស្កេន QR Code រួច Upload រូបភាពវិក្កយបត្រ</p>
                        <img src="https://ta-legacy.padlet.com/images/qr_extra-rounded.png" style="width: 150px; margin-bottom: 10px; border: 1px solid #eee;">
                        <input type="file" name="payment_proof" accept="image/*" style="font-size: 0.8rem;">
                    </div>
                </div>

                <button type="submit" name="confirm_order" class="checkout-btn">
                    ✅ បញ្ជាក់ការកុម្ម៉ង់ឥឡូវនេះ
                </button>
                <p style="font-size: 0.85rem; color: #888; text-align: center; margin-top: 10px;">
                    <i class="fab fa-telegram" style="color: #0088cc;"></i> ការកុម្ម៉ង់នឹងត្រូវផ្ញើជូនម្ចាស់ហាងភ្លាមៗ
                </p>
            </form>
        </div>

        <div style="flex: 1; background: #fff; padding: 30px; border-radius: 15px; border: 1px solid #eee; height: fit-content; position: sticky; top: 100px;">
            <h3 style="margin-bottom: 20px; color: #5d4037;">🛍️ សង្ខេបទំនិញ</h3>
            <div style="max-height: 300px; overflow-y: auto; padding-right: 5px;">
                <?php 
                $ids = implode(',', array_keys($_SESSION['cart']));
                $result = mysqli_query($conn, "SELECT * FROM products WHERE id IN ($ids)");
                while($row = mysqli_fetch_assoc($result)): 
                    $qty = $_SESSION['cart'][$row['id']];
                    $subtotal = $row['price'] * $qty;
                    $total_price += $subtotal;
                ?>
                    <div style="display: flex; justify-content: space-between; margin-bottom: 15px; font-size: 0.95rem; border-bottom: 1px solid #fafafa; padding-bottom: 10px;">
                        <span style="color: #555;"><?php echo $row['name']; ?> <b style="color: #d4af37;">x<?php echo $qty; ?></b></span>
                        <span style="font-weight: bold;">$<?php echo number_format($subtotal, 2); ?></span>
                    </div>
                <?php endwhile; ?>
            </div>
            
            <div style="border-top: 2px dashed #eee; margin-top: 20px; padding-top: 20px; display: flex; justify-content: space-between; font-size: 1.4rem; font-weight: bold;">
                <span>សរុបរួម៖</span>
                <span style="color: #d4af37;">$<?php echo number_format($total_price, 2); ?></span>
            </div>
        </div>
    </div>
</div>


<script>
function toggleQR(show) {
    document.getElementById('qr-section').style.display = show ? 'block' : 'none';
}
</script>

<?php include 'footer.php'; ?>