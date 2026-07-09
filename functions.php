<?php 

function sendTelegram($message) {
    $token = "8734630531:AAErUN2PJa1OsvIVrl9LcoMDqV3xpPAh6uo"; // ជំនួសដោយ Token ពី BotFather
    $chat_id = "1915014669"; // ជំនួសដោយ Chat ID ពី userinfobot
    
    $url = "https://api.telegram.org/bot$token/sendMessage?chat_id=$chat_id&text=" . urlencode($message) . "&parse_mode=html";
    
    // ប្រើ file_get_contents ដើម្បីផ្ញើ
    file_get_contents($url);
}
?>