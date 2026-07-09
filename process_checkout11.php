<?php
session_start();
// ១. ពិនិត្យការតភ្ជាប់ Database
include 'config/db.php'; 

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_SESSION['cart']) && !empty($_SESSION['cart'])) {
    
    // ចាប់យកទិន្នន័យពី Form
    $name    = mysqli_real_escape_string($conn, $_POST['name']);
    $phone   = mysqli_real_escape_string($conn, $_POST['phone']);
    $address = mysqli_real_escape_string($conn, $_POST['address']);
    
    // ២. បញ្ចូលទៅក្នុង Table `orders`
    $sql_order = "INSERT INTO orders (customer_name, phone, address, total_amount, status) 
                  VALUES ('$name', '$phone', '$address', 0, 'Pending')";
    
    if (mysqli_query($conn, $sql_order)) {
        $order_id = mysqli_insert_id($conn);
        $grand_total = 0;
        $product_list = "";

        // ៣. បញ្ចូលទំនិញទៅក្នុង `order_items`
        foreach ($_SESSION['cart'] as $p_id => $qty) {
            // ទាញយកតម្លៃផលិតផលពី DB
            $res_p = mysqli_query($conn, "SELECT name, price FROM products WHERE id = '$p_id'");
            $product = mysqli_fetch_assoc($res_p);
            
            if ($product) {
                $p_name  = $product['name'];
                $p_price = $product['price'];
                $subtotal = $p_price * $qty;
                $grand_total += $subtotal;

                $sql_item = "INSERT INTO order_items (order_id, product_name, price, quantity) 
                             VALUES ('$order_id', '$p_name', '$p_price', '$qty')";
                mysqli_query($conn, $sql_item);
                
                $product_list .= "🌾 $p_name (x$qty)\n";
            }
        }

        // ៤. Update តម្លៃសរុបក្នុង Table `orders`
        mysqli_query($conn, "UPDATE orders SET total_amount = '$grand_total' WHERE id = '$order_id'");

        // ៥. ផ្ញើទៅ Telegram (ប្រើ cURL ឱ្យច្បាស់ៗ)
        $apiToken = "8734630531:AAErUN2PJa1OsvIVrl9LcoMDqV3xpPAh6uo"; 
        $chatId   = "1915014669";
        $message = "📢 ការកុម្ម៉ង់ថ្មី! #$order_id\n👤 $name\n📞 $phone\n🛍️ ទំនិញ:\n$product_list\n💰 សរុប: $$grand_total";
        
        $url = "https://api.telegram.org/bot$apiToken/sendMessage";
        $data = ['chat_id' => $chatId, 'text' => $message];
        
        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, $url);
        curl_setopt($ch, CURLOPT_POST, 1);
        curl_setopt($ch, CURLOPT_POSTFIELDS, http_build_query($data));
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_exec($ch);
        curl_close($ch);

        unset($_SESSION['cart']);
        echo "<script>alert('ជោគជ័យ!'); window.location.href='index.php';</script>";

    } else {
        // បើបញ្ចូលមិនចូល វានឹងប្រាប់ថាខុសអីត្រង់នេះ
        die("SQL Error: " . mysqli_error($conn));
    }
} else {
    echo "កន្ត្រកទំនិញទទេ ឬមិនមានការ Submit Form ទេ។";
}
?>