

<?php 
session_start();
// if(!isset($_SESSION['admin_id'])){ header('location:login.php'); exit(); }
 include 'config/db.php';
// include 'header.php';

$id = $_GET['id'];
$result = mysqli_query($conn, "SELECT * FROM products WHERE id = $id");
$row = mysqli_fetch_assoc($result);

if(isset($_POST['update_product'])){
    
    $name = $_POST['name'];
    $price = $_POST['price'];
    $desc = $_POST['description'];
    $weight = $_POST['weight'];
    
    $image = $_FILES['image']['name'];
    $old_image = $_POST['old_image'];

    if(!empty($image)){
        // បើអ្នករើសរូបភាពថ្មី វានឹងជំនួសរូបភាពចាស់
        $update_image = $image;
        move_uploaded_file($_FILES['image']['tmp_name'], "images/".$image);
        if(file_exists("images/".$old_image)){ unlink("images/".$old_image); }
    } else {
        // បើមិនរើសរូបថ្មីទេ រក្សារូបចាស់ដដែល
        $update_image = $old_image;
    }

    $sql = "UPDATE products SET name='$name', price='$price', description='$desc', weight='$weight', image='$update_image' WHERE id = $id";
    
    if(mysqli_query($conn, $sql)){
        echo "<script>alert('ធ្វើបច្ចុប្បន្នភាពជោគជ័យ!'); window.location.href='admin.php';</script>";
    }
}
?>
<link rel="stylesheet" href="style.css">

<section style="padding: 50px 20%;">
    <h2>កែប្រែផលិតផល</h2>
    <form action="" method="POST" enctype="multipart/form-data" style="display: flex; flex-direction: column; gap: 15px;">
        <input type="hidden" name="old_image" value="<?php echo $row['image']; ?>">
        <input type="hidden" name="id" value="<?= $row['id'] ?>">
        <label>ឈ្មោះផលិតផល:</label>
        <input type="text" name="name" value="<?php echo $row['name']; ?>" style="padding: 10px;">
        
        <label>តម្លៃ ($):</label>
        <input type="number" step="0.01" name="price" value="<?php echo $row['price']; ?>" style="padding: 10px;">
        
        <label>ទម្ងន់:</label>
        <input type="text" name="weight" value="<?php echo $row['weight']; ?>" style="padding: 10px;">
        
        <label>ការពិពណ៌នា:</label>
        <textarea name="description" rows="5" style="padding: 10px;"><?php echo $row['description']; ?></textarea>
        
        <label>រូបភាពបច្ចុប្បន្ន:</label>
        <img src="images/<?php echo $row['image']; ?>" width="100">
        <input type="file" name="image">
        
        <button type="submit" name="update_product" class="" style="background: #d4af37; border:none; color:white; max-width:1000px; height:2rem;">Update Product</button>
        <a href="admin.php" style="text-align: center; color: #666;">ត្រឡប់ក្រោយ</a>
    </form>
</section>

<?php include 'footer.php'; ?>