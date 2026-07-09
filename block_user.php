<?php
include 'config/db.php'; // ឯកសារភ្ជាប់ទៅ Database

if (isset($_GET['id'])) {
    $user_id = $_GET['id'];

    // ប្រើ Prepared Statement ដើម្បីសុវត្ថិភាព
    $sql = "UPDATE users SET status = 'blocked' WHERE id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $user_id);

    if ($stmt->execute()) {
        echo "<script>alert('User has been blocked!'); window.location='user_list.php';</script>";
    } else {
        echo "Error: " . $conn->error;
    }
}
?>