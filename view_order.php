<?php
session_start();
include "config/db.php";

if (!isset($_GET['id'])) {
    header('location:admin_orders.php');
    exit();
}

$order_id = $_GET['id'];

// ១. ទាញព័ត៌មានមេពី Table orders
$order_sql = "SELECT * FROM orders WHERE id = '$order_id'";
$order_res = mysqli_query($conn, $order_sql);
$order = mysqli_fetch_assoc($order_res);

// ២. ទាញបញ្ជីទំនិញលម្អិតពី Table order_items
$items_sql = "SELECT * FROM order_items WHERE order_id = '$order_id'";
$items_res = mysqli_query($conn, $items_sql);
?>

<!DOCTYPE html>
<html lang="km">
<head>
    <meta charset="UTF-8">
    <title>លម្អិតការកុម្ម៉ង់ #<?php echo $order_id; ?></title>
    <style>
        body { font-family: 'Khmer OS Battambang', sans-serif; background: #f4f7f6; padding: 40px; }
        .invoice-box { max-width: 800px; margin: auto; padding: 30px; background: white; border-radius: 10px; box-shadow: 0 0 10px rgba(0,0,0,0.1); }
        .header { display: flex; justify-content: space-between; border-bottom: 2px solid #eee; padding-bottom: 20px; margin-bottom: 20px; }
        table { width: 100%; border-collapse: collapse; margin-bottom: 20px; }
        th, td { padding: 12px; border: 1px solid #eee; text-align: left; }
        th { background: #f9f9f9; }
        .proof-section { margin-top: 30px; text-align: center; border-top: 2px solid #eee; padding-top: 20px; }
        .btn-back { background: #5d4037; color: white; padding: 10px 20px; text-decoration: none; border-radius: 5px; display: inline-block; margin-bottom: 20px; }


        /* Style ពិសេសសម្រាប់ពេលព្រីន (Print) */
    @media print {
        body { background: white; padding: 0; }
        .no-print, .btn-back { display: none !important; } /* លាក់ប៊ូតុងមិនឱ្យឃើញក្នុងក្រដាស */
        .invoice-box { 
            box-shadow: none; 
            border: none; 
            width: 100%; 
            margin: 0; 
            padding: 0; 
        }
        th { background: #eee !important; color: black !important; -webkit-print-color-adjust: exact; }
    }

    
    </style>
</head>
<body>

<!-- <a href="admin_orders.php" class="btn-back">⬅️ ត្រឡប់ក្រោយ</a> -->
 <div class="no-print" style="margin-bottom: 20px;">
    <a href="admin_orders.php" class="btn-back">⬅️ ត្រឡប់ក្រោយ</a>
    <button onclick="window.print()" style="background: #27ae60; color: white; padding: 10px 20px; border: none; border-radius: 5px; cursor: pointer; font-family: 'Khmer OS Battambang';">
        🖨️ បោះពុម្ពវិក្កយបត្រ
    </button>
</div>


<div class="invoice-box">
   <div style="display: flex; justify-content: space-between; align-items: center; border-bottom: 3px solid #5d4037; padding-bottom: 20px; margin-bottom: 20px;">
        <div style="display: flex; align-items: center; gap: 15px;">
            <img src="data:image/png;base64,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" alt="Logo" style="width: 80px; height: 80px; object-fit: contain;">
            <div>
                <h1 style="margin: 0; color: #5d4037; font-size: 1.8rem;">ហាងលក់អង្ករ អង្គរ</h1>
                <p style="margin: 5px 0; font-size: 0.9rem; color: #666;">
                    📍 ផ្លូវលេខ ១២៣, រាជធានីភ្នំពេញ<br>
                    📞 ទូរស័ព្ទ៖ 012 345 678 / 098 765 432
                </p>
            </div>
        </div>
        <div style="text-align: right;">
            <h2 style="margin: 0; color: #5d4037;">វិក្កយបត្រ / INVOICE</h2>
            <p style="margin: 5px 0;">លេខរៀង៖ <b>#<?php echo $order['id']; ?></b></p>
            <p style="margin: 5px 0;">កាលបរិច្ឆេទ៖ <?php echo date('d-M-Y', strtotime($order['created_at'])); ?></p>
        </div>
    </div>

    <div style="margin-bottom: 25px; display: flex; justify-content: space-between; background: #fefefe; padding: 15px; border: 1px solid #eee;">
        <div>
            <h4 style="margin: 0 0 10px 0; color: #5d4037; border-bottom: 1px solid #ddd; display: inline-block;">ផ្ញើជូន (Bill To):</h4>
            <p style="margin: 5px 0;"><b>អតិថិជន៖</b> <?php echo $order['customer_name']; ?></p>
            <p style="margin: 5px 0;"><b>ទូរស័ព្ទ៖</b> <?php echo $order['phone']; ?></p>
        </div>
        <div style="max-width: 300px;">
            <h4 style="margin: 0 0 10px 0; color: #5d4037; border-bottom: 1px solid #ddd; display: inline-block;">អាសយដ្ឋានដឹកជញ្ជូន:</h4>
            <p style="margin: 5px 0; font-size: 0.9rem;"><?php echo $order['address']; ?></p>
        </div>
    </div>


    <h3>📦 បញ្ជីទំនិញ</h3>
    <table>
        <thead>
            <tr>
                <th>ឈ្មោះអង្ករ</th>
                <th>តម្លៃរាយ</th>
                <th>ចំនួន</th>
                <th>សរុប</th>
            </tr>
        </thead>
        <tbody>
            <?php while($item = mysqli_fetch_assoc($items_res)): ?>
            <tr>
                <td><?php echo $item['product_name']; ?></td>
                <td>$<?php echo number_format($item['price'], 2); ?></td>
                <td>x<?php echo $item['quantity']; ?></td>
                <td>$<?php echo number_format($item['price'] * $item['quantity'], 2); ?></td>
            </tr>
            <?php endwhile; ?>
            <tr>
                <td colspan="3" style="text-align: right; font-weight: bold;">សរុបរួម៖</td>
                <td style="background: #fff3cd; font-weight: bold; font-size: 1.2rem;">$<?php echo number_format($order['total_amount'], 2); ?></td>
            </tr>
        </tbody>
    </table>

    <div class="proof-section">
        <h4>🖼️ ភស្តុតាងនៃការបង់ប្រាក់ (<?php echo $order['payment_method']; ?>)</h4>
        <?php if($order['payment_proof']): ?>
            <img src="payments/<?php echo $order['payment_proof']; ?>" style="max-width: 300px; border: 5px solid #eee; border-radius: 10px;">
        <?php else: ?>
            <p style="color: red;">មិនទាន់មានការ Upload វិក្កយបត្រ (បង់លុយសុទ្ធ)</p>
        <?php endif; ?>
    </div>
</div>


<div style="margin-top: 40px; display: flex; justify-content: space-between;">
        <div style="font-size: 0.85rem; font-style: italic; color: #888;">
            <p>* ទំនិញទិញហើយមិនអាចប្តូរវិញបានទេ</p>
            <p>* សូមពិនិត្យគុណភាពអង្ករពេលទទួលទំនិញ</p>
            <h4 style="margin-top: 20px; color: #5d4037;">សូមអរគុណដែលបានគាំទ្រអង្ករខ្មែរ!</h4>
        </div>
        <div style="text-align: center; width: 200px;">
            <p>ហត្ថលេខាអ្នកលក់</p>
            <br><br>
            <p>___________________</p>
        </div>
    </div>
</div> 



<!-- ### គន្លឹះបន្ថែមសម្រាប់រូបភាព Logo៖
* ប្រសិនបើអ្នកមិនទាន់មាន Logo ជា File រូបភាពទេ អ្នកអាចប្រើអក្សរស្អាតៗជំនួសសិនក៏បាន។
* កុំភ្លេចដាក់រូប `logo.png` របស់អ្នកទៅក្នុង Folder `images` ផង។

ឥឡូវនេះ ប្រព័ន្ធគ្រប់គ្រងការលក់អង្កររបស់អ្នកគឺ **ចប់សព្វគ្រប់ ១០០%** ហើយ ចាប់តាំងពី៖
1.  🛒 ការកុម្ម៉ង់ពីអតិថិជន
2.  📱 ការផ្ញើសារដំណឹងទៅ Telegram
3.  💳 ការទូទាត់ប្រាក់ និង Upload វិក្កយបត្រ
4.  📦 ការគ្រប់គ្រង និងប្តូរស្ថានភាពពី Admin
5.  🖨️ ការបោះពុម្ពវិក្កយបត្រផ្លូវការ

តើអ្នកចង់ឱ្យខ្ញុំជួយពិនិត្យកូដត្រង់ផ្នែកណាផ្សេងទៀតទេ ឬចង់ឱ្យខ្ញុំជួយរៀបចំទំព័រ **Dashboard (របាយការណ៍សរុប)** ដើម្បីដឹងថាថ្ងៃនេះលក់បានប៉ុន្មាន?ុំណព្វចិត្ត! -->
</body>
</html>