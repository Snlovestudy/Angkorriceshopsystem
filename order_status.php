<?php
session_start();
include 'config/db.php';
include 'header.php';

$user_id = $_SESSION['user_id'];
$sql = "SELECT * FROM orders WHERE user_id = '$user_id' ORDER BY created_at DESC";
$result = mysqli_query($conn, $sql);
?>

<div style="padding: 120px 10% 50px;">
    <h2 style="text-align: center; color: #5d4037;">📦 ស្ថានភាពការកុម្ម៉ង់របស់ខ្ញុំ</h2>
    <div style="margin-top: 30px;">
        <?php while($row = mysqli_fetch_assoc($result)): ?>
            <div style="background: white; padding: 20px; border-radius: 10px; margin-bottom: 15px; box-shadow: 0 2px 10px rgba(0,0,0,0.05); display: flex; justify-content: space-between; align-items: center;">
                <div>
                    <span style="color: #888;">កូដកុម្ម៉ង់: #<?php echo $row['id']; ?></span>
                    <h4 style="margin: 5px 0;">តម្លៃសរុប: $<?php echo number_format($row['total_amount'], 2); ?></h4>
                    <small>កាលបរិច្ឆេទ: <?php echo date('d-M-Y', strtotime($row['created_at'])); ?></small>
                </div>
                
                <div>
                    <?php 
                        $status = $row['status'];
                        $color = "#f39c12"; // ពណ៌លឿងសម្រាប់ Pending
                        $text = "រង់ចាំការពិនិត្យ";
                        
                        if($status == 'shipping') { $color = "#3498db"; $text = "កំពុងដឹកជញ្ជូន"; }
                        if($status == 'completed') { $color = "#27ae60"; $text = "ជោគជ័យ"; }
                    ?>
                    <span style="background: <?php echo $color; ?>; color: white; padding: 8px 15px; border-radius: 20px; font-size: 0.85rem;">
                        <?php echo $text; ?>
                    </span>
                </div>
            </div>
        <?php endwhile; ?>
    </div>
</div>

<?php include 'footer.php'; ?>