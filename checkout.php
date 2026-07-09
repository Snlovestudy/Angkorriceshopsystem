<?php 
// ១. បើក session ដោយសុវត្ថិភាព មិនឱ្យជាន់គ្នាបង្កកំហុស Call Stack ឡើយ
// if (session_status() === PHP_SESSION_NONE) {
//     session_start();
// }

// ២. ភ្ជាប់ Database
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
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
<link href="https://fonts.googleapis.com/css2?family=Kantumruy+Pro:wght@300;400;700&display=swap" rel="stylesheet">

<style>
    body { font-family: 'Kantumruy Pro', sans-serif; background: #fcfcfc; }
    .checkout-btn {
        background: #5d4037; color: white; border: none; padding: 15px; width: 100%;
        font-size: 1.1rem; border-radius: 8px; cursor: pointer; transition: 0.3s; font-weight: bold;
        font-family: 'Kantumruy Pro', sans-serif; display: flex; justify-content: center; align-items: center; gap: 10px;
    }
    .checkout-btn:hover { background: #d4af37; transform: translateY(-2px); box-shadow: 0 5px 15px rgba(212, 175, 55, 0.3); }
    .input-field { padding: 13px; border: 1px solid #e2e2e2; border-radius: 8px; margin-top: 5px; outline: none; transition: 0.3s; font-family: 'Kantumruy Pro', sans-serif; background: #fcfcfc; }
    .input-field:focus { border-color: #d4af37; background: #fff; box-shadow: 0 0 0 4px rgba(212, 175, 55, 0.1); }
    
    /* ស្តាយបន្ថែមសម្រាប់ custom radio button ឱ្យមើលទៅស្អាត */
    .payment-label { display: flex; align-items: center; gap: 8px; cursor: pointer; font-weight: bold; color: #555; background: #fff; padding: 10px 15px; border-radius: 8px; border: 1px solid #eee; transition: 0.3s; }
    .payment-label:hover { border-color: #d4af37; }
</style>

<div style="padding: 120px 10% 80px; background: #f9f9f9; min-height: 80vh;">
    <h2 style="text-align: center; color: #5d4037; margin-bottom: 40px; font-size: 2rem; font-weight: 700;">📋 បញ្ជាក់ការបញ្ជាទិញ</h2>
    
    <div style="display: flex; gap: 40px; flex-wrap: wrap;">
        <div style="flex: 1.5; background: white; padding: 35px; border-radius: 15px; box-shadow: 0 10px 30px rgba(0,0,0,0.04); border: 1px solid #f1f1f1;">
            <h3 style="margin-bottom: 25px; color: #5d4037; border-bottom: 2px solid #f4f4f4; padding-bottom: 15px; font-size: 1.3rem;">
                <i class="fas fa-truck" style="color: #d4af37;"></i> ព័ត៌មានដឹកជញ្ជូន
            </h3>
            <form action="process_checkout.php" method="POST" enctype="multipart/form-data" style="display: flex; flex-direction: column; gap: 20px;">
                <div style="display: flex; flex-direction: column;">
                    <label style="font-weight: bold; color: #444;">ឈ្មោះពេញ *</label>
                    <input type="text" name="name" class="input-field" required placeholder="ឧទាហរណ៍៖ សុខ ជា">
                </div>

                <div style="display: flex; flex-direction: column;">
                    <label style="font-weight: bold; color: #444;">លេខទូរស័ព្ទ *</label>
                    <input type="tel" name="phone" class="input-field" required placeholder="ឧទាហរណ៍៖ 012 345 678">
                </div>

                <div style="display: flex; flex-direction: column;">
                    <label style="font-weight: bold; color: #444;">អាសយដ្ឋានដឹកជញ្ជូន *</label>
                    <textarea name="address" rows="3" class="input-field" required placeholder="ផ្ទះលេខ, ផ្លូវ, សង្កាត់, ខណ្ឌ..."></textarea>
                </div>

                <div style="margin-top: 10px; background: #fdfcf9; padding: 20px; border-radius: 10px; border: 1px solid #f5ebd5;">
                    <label style="color: #5d4037;"><strong><i class="fas fa-credit-card"></i> ជ្រើសរើសវិធីបង់ប្រាក់ *</strong></label>
                    
                    <div style="margin-top: 15px; display: flex; gap: 20px; flex-wrap: wrap;">
                        <label class="payment-label">
                            <input type="radio" name="payment_method" value="COD" checked onclick="toggleQR(false)"> បង់លុយផ្ទាល់ (COD)
                        </label>
                        <label class="payment-label">
                            <input type="radio" name="payment_method" value="QR" onclick="toggleQR(true)"> បង់តាម QR Code
                        </label>
                    </div>

                    <div id="qr_upload" style="display: none; margin-top: 20px; border-top: 1px dashed #e5cfa3; padding-top: 20px; text-align: center;">
                        <p style="font-size: 0.9rem; color: #c49a18; margin-bottom: 12px; font-weight: bold;"><i class="fas fa-qrcode"></i> សូមស្កេន QR Code រួច Upload រូបភាពវិក្កយបត្រ</p>
                        <img src="https://ta-legacy.padlet.com/images/qr_extra-rounded.png" style="width: 160px; margin-bottom: 15px; border: 4px solid #fff; box-shadow: 0 4px 12px rgba(0,0,0,0.08); border-radius: 10px;">
                        <div style="display: flex; justify-content: center;">
                            <input type="file" name="payment_proof" accept="image/*" style="font-size: 0.85rem; background: #fff; padding: 10px; border-radius: 6px; border: 1px solid #eee;">
                        </div>
                    </div>
                </div>

                <button type="submit" name="confirm_order" class="checkout-btn">
                     ✅ បញ្ជាក់ការកុម្ម៉ង់ឥឡូវនេះ
                </button>
                <p style="font-size: 0.85rem; color: #888; text-align: center; margin-top: 5px;">
                    <i class="fab fa-telegram" style="color: #0088cc;"></i> ការកុម្ម៉ង់នឹងត្រូវផ្ញើជូនម្ចាស់ហាងភ្លាមៗ
                </p>
            </form>
        </div>

        <div style="flex: 1; background: #fff; padding: 30px; border-radius: 15px; border: 1px solid #eee; height: fit-content; position: sticky; top: 100px; box-shadow: 0 10px 30px rgba(0,0,0,0.02);">
            <h3 style="margin-bottom: 20px; color: #5d4037; font-size: 1.2rem; border-bottom: 2px solid #fdfcf9; padding-bottom: 10px;">
                <i class="fas fa-shopping-basket" style="color: #d4af37;"></i> សង្ខេបទំនិញ
            </h3>
            <div style="max-height: 300px; overflow-y: auto; padding-right: 5px;">
                <?php 
                $ids = implode(',', array_keys($_SESSION['cart']));
                $result = mysqli_query($conn, "SELECT * FROM products WHERE id IN ($ids)");
                while($row = mysqli_fetch_assoc($result)): 
                    $qty = $_SESSION['cart'][$row['id']];
                    $subtotal = $row['price'] * $qty;
                    $total_price += $subtotal;
                ?>
                    <div style="display: flex; justify-content: space-between; margin-bottom: 15px; font-size: 0.95rem; border-bottom: 1px solid #fafafa; padding-bottom: 10px; align-items: center;">
                        <span style="color: #555;"><?php echo htmlspecialchars($row['name']); ?> <b style="color: #d4af37; margin-left: 5px;">x<?php echo $qty; ?></b></span>
                        <span style="font-weight: bold; color: #333;">$<?php echo number_format($subtotal, 2); ?></span>
                    </div>
                <?php endwhile; ?>
            </div>
            
            <div style="border-top: 2px dashed #eee; margin-top: 20px; padding-top: 20px; display: flex; justify-content: space-between; font-size: 1.3rem; font-weight: bold;">
                <span style="color: #333;">សរុបរួម៖</span>
                <span style="color: #d4af37;">$<?php echo number_format($total_price, 2); ?></span>
            </div>
        </div>
    </div>
</div>


<script>
function toggleQR(show) {
    document.getElementById('qr_upload').style.display = show ? 'block' : 'none';
    
}
</script>

<?php include 'footer.php'; ?>