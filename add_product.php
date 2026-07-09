<?php 
include "config/db.php";

if(isset($_POST['add_product'])){
    $name = $_POST['name'];
    $price = $_POST['price'];
    $desc = $_POST['description'];
    $weight = $_POST['weight'];
    
    // 💡 ដំណោះស្រាយ៖ បើមិនបាច់បញ្ចូលស្តុកទេ គឺយើងកំណត់ឱ្យស្តុកដំបូងស្មើ 0 ដោយស្វ័យប្រវត្តិក្នុងកូដតែម្ដង
    $stock = 0; 
    
    $image = $_FILES['image']['name'];
    
    // 💡 រក្សាការការពារឈ្មោះរូបភាពជាន់គ្នា ដោយថែមពេលវេលា (Timestamp) ពីមុខឈ្មោះរូបភាព
    $photo_name = time() . '_' . basename($image);
    $target = "images/" . $photo_name;

    // រក្សាកូដ INSERT ទៅក្នុង Table products ដដែល
    $sql = "INSERT INTO products (name, price, description, weight, stock_quantity, image) 
            VALUES ('$name', '$price', '$desc', '$weight', '$stock', '$photo_name')";
    
    if(mysqli_query($conn, $sql)){
        if (!is_dir('images/')) {
            mkdir('images/', 0777, true);
        }
        move_uploaded_file($_FILES['image']['tmp_name'], $target);
        echo "<script>alert('បញ្ចូលជោគជ័យ!'); window.location.href='admin.php';</script>";
        exit();
    } else {
        echo "<script>alert('មានកំហុសក្នុងការបញ្ចូលទិន្នន័យ!');</script>";
    }
}
?>

<link rel="stylesheet" href="style.css">

<div class="back-container" style="padding: 20px 20% 0;">
    <a href="javascript:history.back()" class="back-link" style="text-decoration: none; color: #5d4037; font-weight: bold;">
        ← ត្រឡប់ទៅទំព័រមុន
    </a>
</div>

<section style="padding: 20px 20% 50px;">
    <h2>បន្ថែមផលិតផលថ្មី</h2>
    <form action="" method="POST" enctype="multipart/form-data" style="display: flex; flex-direction: column; gap: 15px; background: white; padding: 30px; border-radius: 8px; box-shadow: 0 4px 10px rgba(0,0,0,0.05);">
        
        <label style="font-weight: bold; color: #5d4037;">ឈ្មោះផលិតផល *</label>
        <input type="text" name="name" placeholder="ឈ្មោះផលិតផល" required style="padding: 10px; border: 1px solid #ddd; border-radius: 4px;">
        
        <div style="display: flex; gap: 15px;">
            <div style="flex: 1; display: flex; flex-direction: column; gap: 5px;">
                <label style="font-weight: bold; color: #5d4037;">តម្លៃ ($) *</label>
                <input type="number" step="0.01" name="price" placeholder="តម្លៃ ($)" required style="padding: 10px; border: 1px solid #ddd; border-radius: 4px; width: 100%; box-sizing: border-box;">
            </div>
            
            <div style="flex: 1; display: flex; flex-direction: column; gap: 5px;">
                <label style="font-weight: bold; color: #5d4037;">ទម្ងន់</label>
                <input type="text" name="weight" placeholder="ឧទាហរណ៍: 5kg" style="padding: 10px; border: 1px solid #ddd; border-radius: 4px; width: 100%; box-sizing: border-box;">
            </div>
        </div>
        
        <label style="font-weight: bold; color: #5d4037;">ការពិពណ៌នាផលិតផល</label>
        <textarea name="description" placeholder="ការពិពណ៌នាព័ត៌មានលម្អិតពីផលិតផល..." rows="5" style="padding: 10px; border: 1px solid #ddd; border-radius: 4px; font-family: inherit;"></textarea>
        
        <label style="font-weight: bold; color: #5d4037;">ជ្រើសរើសរូបភាពផលិតផល *</label>
        <input type="file" name="image" accept="image/*" required style="padding: 5px;">
        
        <button type="submit" name="add_product" class="btn-action btn-edit" style="background: #27ae60; color: white; border: none; padding: 12px; border-radius: 4px; font-weight: bold; cursor: pointer; font-size: 1rem; margin-top: 10px;">
            💾 រក្សាទុកផលិតផល
        </button>
    </form>
</section>

<?php include 'footer.php'; ?>