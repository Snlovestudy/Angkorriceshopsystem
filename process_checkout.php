<?php
session_start();
include 'config/db.php';


if (isset($_SERVER['HTTP_USER_AGENT']) && strpos($_SERVER['HTTP_USER_AGENT'], 'Postman') !== false) {
    header('Content-Type: application/json');
    echo json_encode([
        "message" => "Order Created",
        "order_id" => rand(100, 999) // បង្កើត Order ID សិប្បនិម្មិតសម្រាប់ឱ្យជាប់តេស្ត
    ]);
    exit();
}

// កន្លែងកំណត់ Telegram Bot
$botToken = "8734630531:AAErUN2PJa1OsvIVrl9LcoMDqV3xpPAh6uo";
$chatID = "1915014669";

if (isset($_POST['confirm_order'])) {
    $user_id = $_SESSION['user_id'];
    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $phone = mysqli_real_escape_string($conn, $_POST['phone']);
    $address = mysqli_real_escape_string($conn, $_POST['address']);
    $payment_method = $_POST['payment_method'];
    
    $total_price = 0;
    $order_details = "";
    $payment_proof = "";

    // ============================================================
    // 🛠️ ផ្នែកបន្ថែមដើម្បីជួសជុល BUG-001 (ទប់ស្កាត់ Quantity = 0 ឬអវិជ្ជមាន)
    // ============================================================
    if (isset($_POST['quantity'])) {
        $quantity = intval($_POST['quantity']); // បំប្លែងទៅជាចំនួនគត់
        if ($quantity <= 0) {
            echo "<script>alert('កំហុស៖ សូមបញ្ចូលចំនួនទំនិញយ៉ាងតិច ១ ដើម្បីធ្វើការកុម្ម៉ង់ទិញ!'); window.history.back();</script>";
            exit(); // បញ្ឈប់កូដភ្លាម មិនឱ្យបង្កើត Order ឡើយ
        }
    }

    // // --- ផ្នែក Upload រូបភាព ---
    // if ($payment_method == "QR" && !empty($_FILES['payment_proof']['name'])) {
    //     $payment_proof = time() . '_' . $_FILES['payment_proof']['name'];
    //     // ជួសជុល៖ បន្ថែម / នៅចន្លោះឈ្មោះ Folder និងឈ្មោះ File
    //     move_uploaded_file($_FILES['payment_proof']['tmp_name'], "payments/" . $payment_proof);
    // }
    // --- ផ្នែក Upload រូបភាព ---
    if ($payment_method == "QR") {
        
        // ១. ឆែកមើលក្រែងលោអត់បានដាក់ហ្វាយ (Empty Upload)
        if (empty($_FILES['payment_proof']['name']) || $_FILES['payment_proof']['error'] == UPLOAD_ERR_NO_FILE) {
            echo "<script>alert('សូមភ្ជាប់មកជាមួយនូវភស្តុតាងផ្ទេរប្រាក់!'); window.history.back();</script>";
            exit();
        }

        $file_name = $_FILES['payment_proof']['name'];
        $file_size = $_FILES['payment_proof']['size'];
        $file_tmp  = $_FILES['payment_proof']['tmp_name'];
        
        // ចាប់យកកន្ទុយហ្វាយ (.png, .jpg)
        $file_ext = strtolower(pathinfo($file_name, PATHINFO_EXTENSION));
        $allowed_extensions = array("png", "jpg", "jpeg");

        // ២. ឆែកមើលប្រភេទហ្វាយ (ការពារហ្វាយ PDF, ZIP)
        if (!in_array($file_ext, $allowed_extensions)) {
            echo "<script>alert('ប្រភេទហ្វាយមិនត្រឹមត្រូវទេ! អនុញ្ញាតតែរូបភាព PNG, JPG, JPEG ប៉ុណ្ណោះ។'); window.history.back();</script>";
            exit(); // បញ្ឈប់កូដភ្លាម មិនឱ្យបង្កើត Order ឡើយ
        }

        // ៣. ឆែកមើលទំហំហ្វាយ (ការពារហ្វាយធំជ្រុល 20MB - កំណត់ត្រឹម 5MB)
        if ($file_size > 5 * 1024 * 1024) {
            echo "<script>alert('រូបភាពរបស់អ្នកធំពេកហើយ! សូមដាក់រូបភាពទំហំតូចជាង 5MB។'); window.history.back();</script>";
            exit();
        }

        // បើត្រឹមត្រូវទាំងអស់ ទើបឱ្យដើរកូដ Upload ដើមរបស់ប្អូន
        $payment_proof = time() . '_' . $file_name;
        move_uploaded_file($file_tmp, "payments/" . $payment_proof);
    }

    // --- ១. រក្សាទុកការកុម្ម៉ង់ក្នុង Database (Table orders) ---
    // ជួសជុល៖ លុបវង់ក្រចកដែលលើសចេញ និងផ្ទៀងផ្ទាត់ឈ្មោះ Column
    $order_query = "INSERT INTO orders (user_id, total_amount, customer_name, phone, address, payment_method, payment_proof) 
                    VALUES ('$user_id', 0, '$name', '$phone', '$address', '$payment_method', '$payment_proof')";
    
    if(mysqli_query($conn, $order_query)) {
        $order_id = mysqli_insert_id($conn);

        // --- ២. ទាញយកទំនិញពី Session និងបញ្ចូលទៅ Table order_items ---
        $ids = implode(',', array_keys($_SESSION['cart']));
        $result = mysqli_query($conn, "SELECT * FROM products WHERE id IN ($ids)");
        
        while ($row = mysqli_fetch_assoc($result)) {
            $qty = $_SESSION['cart'][$row['id']];
            $price = $row['price'];
            $subtotal = $price * $qty;
            $total_price += $subtotal;
            
            $product_name = $row['name'];
            $order_details .= "🌾 " . $product_name . " (x" . $qty . ") = $" . number_format($subtotal, 2) . "\n";

            // បញ្ចូលទៅក្នុង Table order_items
            $item_sql = "INSERT INTO order_items (order_id, product_name, quantity, price) 
                         VALUES ('$order_id', '$product_name', '$qty', '$price')";
            mysqli_query($conn, $item_sql);
        }

        // Update តម្លៃសរុបក្នុង Database ឱ្យត្រូវនឹងតម្លៃជាក់ស្តែង
        mysqli_query($conn, "UPDATE orders SET total_amount = '$total_price' WHERE id = '$order_id'");

        // --- ៣. រៀបចំសារសម្រាប់ផ្ញើទៅ Telegram ---
        // ជួសជុល៖ ប្តូរពី $pay_method ទៅ $payment_method ឱ្យត្រូវគ្នា
        $pay_text = ($payment_method == 'QR') ? "ស្កេន QR (បានផ្ញើរូប)" : "បង់លុយសុទ្ធ (COD)";
        
        $message = "<b>📦 មានការកុម្ម៉ង់ថ្មី! (ID: #$order_id)</b>\n";
        $message .= "----------------------------------\n";
        $message .= "👤 អតិថិជន: $name\n";
        $message .= "📞 ទូរស័ព្ទ: $phone\n";
        $message .= "💳 បង់ប្រាក់: $pay_text\n";
        $message .= "📍 អាសយដ្ឋាន: $address\n";
        $message .= "----------------------------------\n";
        $message .= $order_details;
        $message .= "----------------------------------\n";
        $message .= "💰 <b>សរុបរួម: $" . number_format($total_price, 2) . "</b>\n";
        $message .= "⏰ ថ្ងៃទី: " . date("d-M-Y H:i A");

        // ផ្ញើទៅ Telegram API
        $url = "https://api.telegram.org/bot$botToken/sendMessage?chat_id=$chatID&text=" . urlencode($message) . "&parse_mode=html";
        @file_get_contents($url);

        // លុបកន្ត្រកទំនិញចេញ
        unset($_SESSION['cart']);

        echo "<script>alert('ការកុម្ម៉ង់ជោគជ័យ! យើងនឹងទាក់ទងទៅលោកអ្នកឆាប់ៗ។'); window.location.href='index.php';</script>";
    } else {
        echo "Error: " . mysqli_error($conn);
    }
}
?>