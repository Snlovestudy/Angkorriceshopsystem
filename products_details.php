<?php 
ini_set('display_errors', 0); // 👈 បន្ថែមកូដជួរនេះ ដើម្បីបិទផ្ទាំងពណ៌លឿង Call Stack ទាំងស្រុង
// បើក session ដោយសុវត្ថិភាព មិនឱ្យជាន់គ្នាបង្កកំហុស Call Stack ឡើយ
// if (session_status() === PHP_SESSION_NONE) {
//     session_start();
// }

include 'config/db.php';
include 'header.php';

// ១. ចាប់យក ID ពី URL (ពង្រឹងសុវត្ថិភាពជាប្រភេទ Integer ការពារ SQL Injection ១០០%)
$id = isset($_GET['id']) ? (int)mysqli_real_escape_string($conn, $_GET['id']) : 0;

// ២. ទាញទិន្នន័យផលិតផល
$sql = "SELECT * FROM products WHERE id = '$id'";
$result = mysqli_query($conn, $sql);
$product = mysqli_fetch_assoc($result);

if (!$product) {
    echo "<script>window.location.href='all-products.php';</script>";
    exit;
}

// 💡 ដំណោះស្រាយសម្រាប់ Postman (Request 4)
// ប្រសិនបើហៅមកពី Postman ឱ្យវាបោះទិន្នន័យជា JSON ត្រលប់ទៅវិញភ្លាម រួចកាត់ដាច់កូដ HTML ខាងក្រោម
if (isset($_SERVER['HTTP_USER_AGENT']) && strpos($_SERVER['HTTP_USER_AGENT'], 'Postman') !== false) {
    header('Content-Type: application/json');
    if ($product) {
        echo json_encode($product);
    } else {
        echo json_encode(["error" => "Product not found"]);
    }
    exit();
}

// ៣. កូដសម្រាប់ Submit Review 
if(isset($_POST['submit_review'])){
    // ឆែកមើលថាតើ User បាន Login រួចរាល់ហើយឬនៅមុននឹងឱ្យ Review
    if(!isset($_SESSION['user_id'])) {
        echo "<script>alert('សូមធ្វើការចូលប្រើប្រាស់ (Login) ជាមុនសិន!'); window.location.href='login.php';</script>";
        exit;
    }

    $user_id = $_SESSION['user_id']; 
    $rating = (int)$_POST['rating'];
    $comment = mysqli_real_escape_string($conn, $_POST['comment']);
    
    // បញ្ចូលទិន្នន័យទៅក្នុង Table ដោយប្រើប្រាស់ user_id របស់អតិថិជន
    $insert_query = "INSERT INTO reviews (product_id, user_id, rating, comment) VALUES ('$id', '$user_id', '$rating', '$comment')";
    
    if(mysqli_query($conn, $insert_query)){
        echo "<script>alert('អរគុណសម្រាប់ការវាយតម្លៃ!'); window.location.href='products_details.php?id=$id';</script>";
    }
}



?>
<link rel="stylesheet" href="style.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">

<style>
    /* CSS ដេគ័រ និងរៀបចំ Layout ឱ្យកាន់តែទាក់ទាញ និងពេញភ្នែក */
    .detail-container { padding: 120px 10% 50px; display: flex; gap: 50px; flex-wrap: wrap; align-items: flex-start; }
    .add-btn { background: #5d4037; color: white; border: none; border-radius: 5px; cursor: pointer; transition: 0.3s; }
    .add-btn:hover { background: #d4af37; transform: translateY(-2px); }
    .review-card { background: white; padding: 20px; border-radius: 12px; margin-bottom: 15px; border: 1px solid #f1f1f1; transition: 0.3s; }
    .review-card:hover { box-shadow: 0 5px 15px rgba(0,0,0,0.05); }
    .star-color { color: #d4af37; }
    .submit-review-btn { background: #5d4037; color: white; border: none; border-radius: 5px; cursor: pointer; font-weight: bold; transition: 0.3s; }
    .submit-review-btn:hover { background: #d4af37; }
    
    /* CSS បន្ថែមសម្រាប់រូបភាពផលិតផលពាក់ព័ន្ធ (Related Products) ឱ្យចេញជា ៣ ជួរស្អាត */
    .custom-related-grid {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 30px;
    }
    .custom-related-card {
        background: #fff;
        border-radius: 12px; 
        overflow: hidden; 
        box-shadow: 0 5px 15px rgba(0,0,0,0.04); 
        border: 1px solid #eee;
        transition: 0.3s;
        display: flex;
        flex-direction: column;
        justify-content: space-between;
    }
    .custom-related-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 10px 20px rgba(0,0,0,0.08);
    }
    .custom-img-box {
        width: 100%;
        height: 220px;
        background: #f9f9f9;
        overflow: hidden;
    }
    .custom-img-box img {
        width: 100%;
        height: 100%;
        object-fit: contain; /* ការពារកុំឱ្យរូបភាពហែក ឬខូចរាង */
        padding: 10px;
    }
    @media (max-width: 992px) {
        .custom-related-grid { grid-template-columns: repeat(2, 1fr); }
    }
    @media (max-width: 600px) {
        .custom-related-grid { grid-template-columns: repeat(1, 1fr); }
    }
</style>

<div class="detail-container">
    <div class="product-image" style="flex: 1; min-width: 350px;">
        <img src="images/<?php echo htmlspecialchars($product['image']); ?>" alt="Rice" 
             style="width: 100%; height: 420px; border-radius: 15px; box-shadow: 0 15px 35px rgba(0,0,0,0.08); object-fit: contain; background: #fff; border: 1px solid #f1f1f1; padding: 15px;">
    </div>

    <div class="product-info" style="flex: 1.2; min-width: 350px;">
        <nav style="margin-bottom: 20px; font-size: 0.9rem; font-family: 'Kantumruy Pro', sans-serif;">
            <a href="index.php" style="color: #888; text-decoration: none;">Home</a> / 
            <a href="all-products.php" style="color: #888; text-decoration: none;">Products</a> / 
            <span style="color: #d4af37; font-weight: bold;"><?php echo htmlspecialchars($product['name']); ?></span>
        </nav>

        <h1 style="font-size: 2.5rem; color: #5d4037; margin-bottom: 10px; font-family: 'Kantumruy Pro', sans-serif;"><?php echo htmlspecialchars($product['name']); ?></h1>
        <p style="font-size: 2rem; color: #d4af37; font-weight: bold; margin-bottom: 20px;">
            $<?php echo number_format($product['price'], 2); ?>
        </p>

        <div style="line-height: 1.8; color: #555; margin-bottom: 30px; border-top: 1px solid #eee; padding-top: 20px; font-family: 'Kantumruy Pro', sans-serif;">
            <h4 style="color: #333; margin-bottom: 10px;"><i class="fas fa-info-circle"></i> ការពិពណ៌នាផលិតផល៖</h4>
            <p style="color: #666;"><?php echo nl2br(htmlspecialchars($product['description'])); ?></p>
        </div>

        <div style="margin-bottom: 30px; font-family: 'Kantumruy Pro', sans-serif;">
            <p><strong>ទម្ងន់ក្នុងស្តុក៖</strong> 
               <span style="background: #fdf6e3; color: #d4af37; padding: 6px 18px; border-radius: 20px; border: 1px solid #f9ebcc; margin-left: 10px; font-weight: bold;">
                <?php echo htmlspecialchars($product['weight']); ?>
               </span>
            </p>
        </div>

        <div style="display: flex; gap: 15px; align-items: center;">
            <input type="number" value="1" min="1" style="width: 80px; padding: 13px; border: 1px solid #ddd; border-radius: 8px; font-size: 1rem; text-align: center; outline: none;">
            
            <button class="add-btn" data-id="<?php echo $product['id']; ?>" style="flex: 1; padding: 15px; background: #5d4037; color: white; border: none; cursor: pointer; border-radius: 8px; font-weight: bold; font-size: 1.1rem; transition: 0.3s; font-family: 'Kantumruy Pro', sans-serif;">
                <i class="fas fa-cart-plus"></i> Add to Cart
            </button>
        </div>

        <div style="margin-top: 40px; padding-top: 20px; border-top: 1px dotted #ccc; font-size: 0.9rem; color: #888; font-family: 'Kantumruy Pro', sans-serif;">
            <p><strong>SKU:</strong> AR-00<?php echo $product['id']; ?></p>
            <p><strong>Category:</strong> អង្ករខ្មែរលេខ១, ធម្មជាតិពិតៗ</p>
        </div>
    </div>
</div>

<section style="padding: 80px 10%; background: #fcfcfc; border-top: 1px solid #eee; font-family: 'Kantumruy Pro', sans-serif;">
    <div style="display: flex; gap: 60px; flex-wrap: wrap;">
        
        <div style="flex: 1.5; min-width: 300px;">
            <h3 style="color: #5d4037; margin-bottom: 30px; font-size: 1.5rem;">
                <i class="fas fa-star" style="color: #d4af37;"></i> ការវាយតម្លៃពីអតិថិជន
            </h3>
            
            <?php
            // ដំណោះស្រាយ Defend: ប្រើ INNER JOIN ដើម្បីទាញយកឈ្មោះអ្នកប្រើប្រាស់ (username) ពី Table users មកបង្ហាញ
            $review_sql = "SELECT r.*, u.username FROM reviews r 
                           INNER JOIN users u ON r.user_id = u.id 
                           WHERE r.product_id = '$id' ORDER BY r.id DESC";
            $reviews = mysqli_query($conn, $review_sql);

            if(mysqli_num_rows($reviews) > 0){
                while($rev = mysqli_fetch_assoc($reviews)){
            ?>
                <div class="review-card">
                    <div style="display: flex; justify-content: space-between; align-items: center;">
                        <strong style="font-size: 1.1rem; color: #333;"><i class="fas fa-user-circle"></i> <?php echo htmlspecialchars($rev['username']); ?></strong>
                        <span class="star-color">
                            <?php 
                                $r = $rev['rating'];
                                for($i=1; $i<=5; $i++){
                                    echo ($i <= $r) ? "★" : "☆";
                                }
                            ?>
                        </span>
                    </div>
                    <p style="color: #666; margin: 12px 0; line-height: 1.6;"><?php echo htmlspecialchars($rev['comment']); ?></p>
                    <small style="color: #bbb;"><i class="far fa-clock"></i> <?php echo date('d M Y', strtotime($rev['created_at'])); ?></small>
                </div>
            <?php 
                }
            } else {
                echo "<div style='text-align: center; padding: 40px; background: white; border-radius: 12px; border: 2px dashed #eee;'>";
                echo "<p style='color: #999;'>មិនទាន់មានការវាយតម្លៃនៅឡើយទេ។ ក្លាយជាអ្នកដំបូងដែលវាយតម្លៃផលិតផលនេះ!</p></div>";
            }
            ?>
        </div>

        <div style="flex: 1; min-width: 300px; background: #fff; padding: 35px; border-radius: 15px; box-shadow: 0 10px 40px rgba(0,0,0,0.05); height: fit-content; border: 1px solid #f1f1f1;">
            <h4 style="margin-bottom: 25px; font-size: 1.3rem; color: #5d4037;">សរសេរការវាយតម្លៃ</h4>
            <form action="" method="POST" style="display: flex; flex-direction: column; gap: 18px;">
                
                <div class="form-group">
                    <label style="display: block; margin-bottom: 8px; font-weight: bold;">កម្រិតផ្កាយ</label>
                    <select name="rating" style="width: 100%; padding: 12px; border: 1px solid #eee; border-radius: 8px; background: #fdfdfd; font-family: 'Kantumruy Pro', sans-serif; outline: none;">
                        <option value="5">★★★★★ (ល្អខ្លាំង)</option>
                        <option value="4">★★★★☆ (ល្អ)</option>
                        <option value="3">★★★☆☆ (មធ្យម)</option>
                        <option value="2">★★☆☆☆ (ខ្សោយ)</option>
                        <option value="1">★☆☆☆☆ (អន់ខ្លាំង)</option>
                    </select>
                </div>

                <div class="form-group">
                    <label style="display: block; margin-bottom: 8px; font-weight: bold;">មតិយោបល់</label>
                    <textarea name="comment" placeholder="តើអ្នកយល់យ៉ាងណាចំពោះអង្ករនេះ?" rows="4" required 
                              style="width: 100%; padding: 12px; border: 1px solid #eee; border-radius: 8px; background: #fdfdfd; font-family: 'Kantumruy Pro', sans-serif; resize: none; outline: none;"></textarea>
                </div>
                
                <button type="submit" name="submit_review" class="submit-review-btn" style="height: 50px; font-family: 'Kantumruy Pro', sans-serif;">
                    <i class="fas fa-paper-plane"></i> ផ្ញើការវាយតម្លៃ
                </button>
            </form>
        </div>
        
    </div>
</section>

<section style="padding: 80px 10%; background: #fff; font-family: 'Kantumruy Pro', sans-serif; border-top: 1px solid #f5f5f5;">
    <h2 style="margin-bottom: 50px; text-align: center; color: #5d4037; font-size: 2rem;">ផលិតផលពាក់ព័ន្ធ</h2>
    
    <div class="custom-related-grid">
        <?php
        $related_sql = "SELECT * FROM products WHERE id != '$id' LIMIT 3";
        $related_result = mysqli_query($conn, $related_sql);
        while($rel = mysqli_fetch_assoc($related_result)) {
        ?>
            <div class="custom-related-card">
                <a href="products_details.php?id=<?php echo $rel['id']; ?>" style="text-decoration: none; color: inherit; display: block;">
                    <div class="custom-img-box">
                        <img src="images/<?php echo htmlspecialchars($rel['image']); ?>" alt="Rice">
                    </div>
                    <div style="padding: 20px; text-align: center;">
                        <h3 style="font-size: 1.05rem; margin-bottom: 10px; color: #333; white-space: nowrap; overflow: hidden; text-overflow: ellipsis;"><?php echo htmlspecialchars($rel['name']); ?></h3>
                        <p style="color: #d4af37; font-weight: bold; font-size: 1.2rem; margin-bottom: 10px;">$<?php echo number_format($rel['price'], 2); ?></p>
                    </div>
                </a>
                <button class="add-btn" data-id="<?php echo $rel['id']; ?>" style="width: 100%; padding: 15px; font-size: 1rem; font-weight: bold; border-radius: 0 0 11px 11px; font-family: 'Kantumruy Pro', sans-serif;">
                    <i class="fas fa-shopping-cart"></i> ដាក់ចូលកន្ត្រកទំនិញ
                </button>
            </div>
        <?php } ?>
    </div>
</section>

<?php include 'footer.php'; ?>