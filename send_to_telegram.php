<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $apiToken = "8734630531:AAErUN2PJa1OsvIVrl9LcoMDqV3xpPAh6uo"; // ប្តូរត្រង់នេះ
    $chatId = "1915014669";     // ប្តូរត្រង់នេះ

    $name = $_POST['customer_name'];
    $phone = $_POST['customer_phone'];
    $address = $_POST['address'];
    $product = $_POST['product_name'];
    $price = $_POST['product_price'];

    // រៀបចំសារសម្រាប់ផ្ញើទៅ Telegram
    $message = "🔔 **មានការកុម្ម៉ង់ថ្មី!**\n\n";
    $message .= "📦 ផលិតផល: " . $product . "\n";
    $message .= "💰 តម្លៃ: $" . $price . "\n";
    $message .= "--------------------------\n";
    $message .= "👤 អតិថិជន: " . $name . "\n";
    $message .= "📞 ទូរស័ព្ទ: " . $phone . "\n";
    $message .= "📍 អាសយដ្ឋាន: " . $address;

    $data = [
        'chat_id' => $chatId,
        'text' => $message,
        'parse_mode' => 'Markdown'
    ];

    $url = "https://api.telegram.org/bot$apiToken/sendMessage?" . http_build_query($data);
    file_get_contents($url);

    echo "<script>alert('ការកុម្ម៉ង់ត្រូវបានផ្ញើទៅម្ចាស់ហាងហើយ! យើងនឹងទាក់ទងទៅអ្នកឆាប់ៗ។'); window.location.href='index.php';</script>";
}
?>