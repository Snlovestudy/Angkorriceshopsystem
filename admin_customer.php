<?php
include "config/db.php";

// ប្រើ intval ដើម្បីការពារសុវត្ថិភាពទិន្នន័យ ID ពីការវាយប្រហារ (SQL Injection)
// Delete user
if (isset($_GET['delete'])) {
    $id = intval($_GET['delete']);
    $conn->query("DELETE FROM users WHERE id=$id");
    header("Location: admin_customer.php");
    exit();
}

// Block user
if (isset($_GET['block'])) {
    $id = intval($_GET['block']);
    $conn->query("UPDATE users SET status='blocked' WHERE id=$id");
    header("Location: admin_customer.php");
    exit();
}

// Unblock user
if (isset($_GET['unblock'])) {
    $id = intval($_GET['unblock']);
    $conn->query("UPDATE users SET status='active' WHERE id=$id");
    header("Location: admin_customer.php");
    exit();
}

// ការពារប្រអប់ Search ជាមួយ mysqli_real_escape_string
if (isset($_GET['search']) && $_GET['search'] != '') {
    $search = $conn->real_escape_string($_GET['search']);
    $sql = "SELECT * FROM users 
            WHERE username LIKE '%$search%' 
            OR email LIKE '%$search%'";
} else {
    $sql = "SELECT * FROM users ORDER BY id DESC"; // បង្ហាញគណនីថ្មីៗនៅខាងលើគេ
}

$result = $conn->query($sql);
?>



<style>
body {
    font-family: 'Khmer OS Battambang', Arial, sans-serif;
    background: #f4f6f9;
    margin: 0;
}

.container {
    width: 100%;
    max-width: 1200px;
    margin: 50px auto;
    padding: 20px;
    background: #fff;
    border-radius: 12px;
    box-shadow: 0 4px 15px rgba(0,0,0,0.05);
}

h2 {
    text-align: center;
    margin-bottom: 25px;
    color: #2c3e50;
}

table {
    width: 100%;
    border-collapse: collapse;
    background: #fff;
    border-radius: 8px;
    overflow: hidden;
    margin-top: 15px;
}

th {
    background: #5d4037; /* ពណ៌ត្នោតចាស់ឱ្យស៊ីគ្នានឹងប្រព័ន្ធ Angkor Rice */
    color: #fff;
    padding: 14px;
    font-size: 0.95rem;
}

td {
    padding: 14px;
    text-align: center;
    border-bottom: 1px solid #eee;
    color: #333;
}

tr:hover {
    background: #fcfcfc;
}

.status-active {
    background: #d4edda;
    color: #155724;
    padding: 4px 10px;
    border-radius: 15px;
    font-size: 0.85rem;
    font-weight: bold;
    display: inline-block;
}

.status-blocked {
    background: #f8d7da;
    color: #721c24;
    padding: 4px 10px;
    border-radius: 15px;
    font-size: 0.85rem;
    font-weight: bold;
    display: inline-block;
}

.btn {
    padding: 6px 14px;
    border-radius: 5px;
    text-decoration: none;
    color: #fff;
    font-size: 13px;
    font-weight: bold;
    display: inline-block;
    margin: 2px;
    transition: 0.2s;
}

.btn-block { background: #e67e22; }
.btn-unblock { background: #27ae60; }
.btn-delete { background: #e74c3c; }

.btn:hover {
    opacity: 0.9;
    transform: translateY(-1px);
}

/* 💡 ជួសជុល៖ រៀបចំ Style ប៊ូតុងត្រឡប់ទៅ Dashboard ឱ្យស្អាតលេចធ្លោ */
.back-container 
{
    width: 90%;
    max-width: 1200px;
    margin: 10rem auto 0;
}
.back-link {
    text-decoration: none;
    background: #5d4037;
    color: white;
    padding: 8px 16px;
    border-radius: 6px;
    font-weight: bold;
    display: inline-block;
    transition: 0.2s;
    font-size: 0.9rem;
}
.back-link:hover {
    background: #4e342e;
    transform: translateY(-1px);
}

/* ប្រអប់ Search */
.search-input {
    padding: 10px 15px; 
    width: 280px; 
    border-radius: 5px 0 0 5px; 
    border: 1px solid #ddd;
    outline: none;
    font-family: inherit;
}
.search-btn {
    padding: 10px 20px; 
    border: none; 
    background: #3498db; 
    color: white; 
    border-radius: 0 5px 5px 0;
    cursor: pointer;
    font-family: inherit;
    font-weight: bold;
}
.search-btn:hover { background: #2980b9; }
</style>

<link rel="stylesheet" href="style.css">

<div class="back-container">
    <a href="dashboard.php" class="back-link">
        🏠 ត្រឡប់ទៅ Dashboard
    </a>
</div>

<div class="container">
    <h2>👥 Manage Customers</h2>

    <form method="GET" style="margin-bottom: 25px; display: flex; justify-content: center; align-items: center;">
        <input type="text" name="search" class="search-input" placeholder="Search username or email..." 
               value="<?= isset($_GET['search']) ? htmlspecialchars($_GET['search']) : '' ?>">
        <button type="submit" class="search-btn">Search</button>
        <?php if(isset($_GET['search']) && $_GET['search'] != ''): ?>
            <a href="admin_customers.php" style="margin-left: 10px; color: #7f8c8d; text-decoration: none; font-size: 0.9rem;">Reset</a>
        <?php endif; ?>
    </form>

    <div style="overflow-x: auto;">
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Username</th>
                    <th>Email</th>
                    <th>Status</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                <?php 
                if($result->num_rows > 0) {
                    while($row = $result->fetch_assoc()) { 
                ?>
                <tr>
                    <td>#<?= $row['id'] ?></td>
                    <td style="font-weight: bold; color: #2c3e50;"><?= htmlspecialchars($row['username']) ?></td>
                    <td><?= htmlspecialchars($row['email']) ?></td>
                    
                    <td>
                        <?php if($row['status'] == 'active') { ?>
                            <span class="status-active">Active</span>
                        <?php } else { ?>
                            <span class="status-blocked">Blocked</span>
                        <?php } ?>
                    </td>

                    <td>
                        <?php if($row['status'] == 'active') { ?>
                            <a class="btn btn-block" href="?block=<?=$row['id'] ?>">Block</a>
                        <?php } else { ?>
                            <a class="btn btn-unblock" href="?unblock=<?=$row['id'] ?>">Unblock</a>
                        <?php } ?>

                        <a class="btn btn-delete" href="?delete=<?= $row['id'] ?>" onclick="return confirm('តើអ្នកពិតជាចង់លុបគណនីអតិថិជននេះមែនទេ?')">Delete</a>
                    </td>
                </tr>
                <?php 
                    } 
                } else {
                    echo "<tr><td colspan='5' style='padding: 30px; color: #999;'>❌ មិនមានគណនីអតិថិជនដែលអ្នកស្វែងរកឡើយ។</td></tr>";
                }
                ?>
            </tbody>
        </table>
    </div>
</div>

