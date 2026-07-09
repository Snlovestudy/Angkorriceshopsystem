<?php

session_start();

if (isset($_POST['product_id'])) {
    $id = $_POST['product_id'];

    // ១. បង្កើតកន្ត្រកជា Array បើមិនទាន់មាន
    if (!isset($_SESSION['cart'])) {
        $_SESSION['cart'] = [];
    }

    // ២. ឆែកមើលថា តើផលិតផលនេះមានក្នុងកន្ត្រករួចហើយឬនៅ?
    if (isset($_SESSION['cart'][$id])) {
        // បើមានហើយ បូកចំនួនថែម ១
        $_SESSION['cart'][$id] += 1;
    } else {
        // បើមិនទាន់មាន ដាក់វាចូលក្នុងកន្ត្រក ហើយឱ្យចំនួនស្មើ ១
        $_SESSION['cart'][$id] = 1;
    }

    // ៣. រាប់ចំនួនសរុបនៃមុខទំនិញ (Items) ក្នុងកន្ត្រកដើម្បីបង្ហាញលើ Icon
    echo count($_SESSION['cart']);
}

// 💡 ដំណោះស្រាយពិសេស៖ បើហៅមកពី Postman ឱ្យបោះ JSON ទៅភ្លាម រួចកាត់ផ្តាច់កូដ
    if (isset($_SERVER['HTTP_USER_AGENT']) && strpos($_SERVER['HTTP_USER_AGENT'], 'Postman') !== false) {
        header('Content-Type: application/json');
        echo json_encode([
            "status" => "success",
            "message" => "Item Added",
            "cart_count" => $cart_count
        ]);
        exit();
    }

// session_start();
// if (isset($_POST['product_id'])) {
//     $id = $_POST['product_id'];

//     // បង្កើត Array សម្រាប់កន្ត្រកបើមិនទាន់មាន
//     if (!isset($_SESSION['cart'])) {
//         $_SESSION['cart'] = [];
//     }

//     // ថែម ID ចូលក្នុងកន្ត្រក
//     $_SESSION['cart'][] = $id;

//     // បញ្ជូនចំនួនសរុបត្រឡប់ទៅវិញ
//     echo count($_SESSION['cart']);
// }
?>