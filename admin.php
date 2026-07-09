<?php 
include "config/db.php";

// 💡 ជួសជុល៖ កែប្រែដំណើរការលុបឱ្យរត់នៅក្នុងហ្វាយ admin.php នេះផ្ទាល់តែម្ដង ធានាចុចលុបដើរភ្លាម
if(isset($_GET['delete'])){
    $id = intval($_GET['delete']); // ប្រើ intval ដើម្បីការពារសុវត្ថិភាព SQL Injection
    mysqli_query($conn, "DELETE FROM products WHERE id = $id");
    header('location:admin.php');
    exit();
}

$total_revenue = 0;
$total_orders = 0;
?>

<link rel="stylesheet" href="style.css">

<div class="back-container" style="padding: 20px 10% 0;">
    <a href="javascript:history.back()" class="back-link" style="text-decoration: none; color: #5d4037; font-weight: bold;">
        ← ត្រឡប់ទៅទំព័រមុន
    </a>
</div>

<section style="padding: 20px 10% 50px;">
    
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 30px; flex-wrap: wrap; gap: 15px;">
        <h2>Dashboard គ្រប់គ្រងផលិតផល</h2>
        <a href="add_product.php" class="btn-action btn-edit" style="text-decoration: none; background: #27ae60; padding: 10px 20px; color: white; border-radius: 5px; font-weight: bold;">
            + បន្ថែមផលិតផលថ្មី
        </a>
    </div>

    <form action="admin.php" method="GET" style="margin-bottom: 25px; display: flex; gap: 10px;">
        <input type="text" name="search" placeholder="ស្វែងរកឈ្មោះផលិតផល..." 
               value="<?php echo isset($_GET['search']) ? htmlspecialchars($_GET['search']) : ''; ?>" 
               style="padding: 10px; flex: 1; border: 1px solid #ddd; border-radius: 5px; font-family: inherit;">
        <button type="submit" style="background: #34495e; color: white; border: none; padding: 10px 20px; border-radius: 5px; cursor: pointer;">ស្វែងរក</button>
        <?php if(isset($_GET['search'])): ?>
            <a href="admin.php" style="background: #95a5a6; color: white; text-decoration: none; padding: 10px 20px; border-radius: 5px; display: flex; align-items: center;">ណែនាំឡើងវិញ</a>
        <?php endif; ?>
    </form>

    <table border="1" style="width: 100%; border-collapse: collapse; text-align: center; background: white; box-shadow: 0 4px 10px rgba(0,0,0,0.05); border: 1px solid #ddd;">
        <thead style="background: #5d4037; color: white;">
            <tr>
                <th style="padding: 15px;">ID</th>
                <th>រូបភាព</th>
                <th>ឈ្មោះផលិតផល</th>
                <th>ទម្ងន់</th>
                <th>តម្លៃ</th>
                <th>សកម្មភាព</th>
            </tr>
        </thead>
        <tbody>
            <?php
            // 💡 ជួសជុល៖ កូដទាញទិន្នន័យផលិតផលដែលមានលក្ខខណ្ឌ Search
            $search = isset($_GET['search']) ? mysqli_real_escape_string($conn, $_GET['search']) : '';
            $query = "SELECT * FROM products";
            if($search != '') {
                $query .= " WHERE name LIKE '%$search%'";
            }
            $query .= " ORDER BY id DESC"; // បង្ហាញផលិតផលដែលទើបថែមថ្មីៗនៅខាងលើគេ
            
            $result = mysqli_query($conn, $query);
            
            if(mysqli_num_rows($result) > 0){
                while($row = mysqli_fetch_assoc($result)){
            ?>
            <tr style="border-bottom: 1px solid #eee;">
                <td style="padding: 12px;">#<?php echo $row['id']?></td>
                <td style="padding: 10px;">
                    <img src="images/<?php echo $row['image']; ?>" class="admin-product-img" style="width: 60px; height: 60px; object-fit: cover; border-radius: 4px;">
                </td>
                <td style="font-weight: bold; color: #2c3e50;"><?php echo htmlspecialchars($row['name']); ?></td>
                <td><?php echo htmlspecialchars($row['weight']); ?></td>
                <td style="color: #e74c3c; font-weight: bold;">$<?php echo number_format($row['price'], 2); ?></td>
                <td style="padding: 12px;">
                    <a href="edit_product.php?id=<?php echo $row['id']; ?>" class="btn-action btn-edit" style="background: #3498db; color: white; padding: 6px 12px; text-decoration: none; border-radius: 4px; margin-right: 5px; font-size: 0.85rem;">កែប្រែ</a>
                    <a href="?delete=<?php echo $row['id']; ?>" class="btn-action btn-delete" onclick="return confirm('តើអ្នកពិតជាចង់លុបផលិតផលនេះមែនទេ?')" style="background: #e74c3c; color: white; padding: 6px 12px; text-decoration: none; border-radius: 4px; font-size: 0.85rem;">លុប</a>
                </td>
            </tr>
            <?php 
                }
            } else {
                echo "<tr><td colspan='6' style='padding: 30px; color: #999;'>❌ មិនមានផលិតផលដែលអ្នកស្វែងរកឡើយ។</td></tr>";
            }
            ?>
        </tbody>
    </table>
</section>

