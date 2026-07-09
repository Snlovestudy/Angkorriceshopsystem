<?php
include "config/db.php";

// Delete user
if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    $conn->query("DELETE FROM users WHERE id=$id");
    header("Location: admin_customers.php");
}

// Block user
if (isset($_GET['block'])) {
    $id = $_GET['block'];
    $conn->query("UPDATE users SET status='blocked' WHERE id=$id");
    header("Location: admin_customers.php");
}

// Unblock user
if (isset($_GET['unblock'])) {
    $id = $_GET['unblock'];
    $conn->query("UPDATE users SET status='active' WHERE id=$id");
    header("Location: admin_customers.php");
}

$result = $conn->query("SELECT * FROM users");
?>

<h2>👥 Manage Customers</h2>

<table border="1" cellpadding="10">
<tr>
    <th>ID</th>
    <th>username</th>
    <th>Email</th>
    <th>Status</th>
    <th>Action</th>
</tr>

<?php while($row = $result->fetch_assoc()) { ?>
<tr>
    <td><?= $row['id'] ?></td>
    <td><?= $row['username'] ?></td>
    <td><?= $row['email'] ?></td>
    <td><?= $row['status'] ?></td>
    <td>
        <?php if($row['status'] == 'active') { ?>
            <a href="?block=<?= $row['id'] ?>">Block</a>
        <?php } else { ?>
            <a href="?unblock=<?= $row['id'] ?>">Unblock</a>
        <?php } ?>
        |
        <a href="?delete=<?= $row['id'] ?>" onclick="return confirm('Delete?')">Delete</a>
    </td>
</tr>
<?php } ?>

</table>