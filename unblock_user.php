<?php
// ១. ភ្ជាប់ទៅកាន់ Database
include 'config/db.php';

if (isset($_GET['id'])) {
    $user_id = $_GET['id'];

    // ២. ប្រើ Prepared Statement ដើម្បីប្តូរ status ទៅជា active
    $sql = "UPDATE users SET status = 'active' WHERE id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $user_id);

    if ($stmt->execute()) {
        // ជោគជ័យ៖ បង្ហាញ Alert រួចត្រឡប់ទៅកាន់បញ្ជីឈ្មោះ User វិញ
        echo "<script>
                alert('User account has been activated!');
                window.location='user_list.php';
              </script>";
    } else {
        echo "Error updating record: " . $conn->error;
    }

    $stmt->close();
    $conn->close();
}
?>