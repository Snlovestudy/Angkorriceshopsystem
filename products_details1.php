
<?php include("config/db.php")?>


<!DOCTYPE html>
<html lang="km">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Product Detail - Angkor Rice</title>
    <link rel="stylesheet" href="style.css">
    <link href="https://fonts.googleapis.com/css2?family=Kantumruy+Pro:wght@300;400;700&display=swap" rel="stylesheet">
    <style>
        .detail-container {
            display: flex;
            padding: 50px 10%;
            gap: 50px;
            flex-wrap: wrap;
            margin-top: 50px;
        }
        .product-imgs { flex: 1; min-width: 300px; }
        .product-imgs img { width: 100%; border-radius: 15px; box-shadow: 0 5px 15px rgba(0,0,0,0.1); }
        
        .product-specs { flex: 1; min-width: 300px; }
        .product-specs h1 { color: #5d4037; font-size: 2.5rem; margin-bottom: 10px; }
        .price-tag { font-size: 1.8rem; color: #d4af37; font-weight: bold; margin-bottom: 20px; }
        
        .description { line-height: 1.8; color: #666; margin-bottom: 25px; }
        
        .options { margin-bottom: 25px; }
        .options label { display: block; margin-bottom: 10px; font-weight: bold; }
        .size-btn {
            padding: 8px 20px;
            border: 1px solid #ddd;
            background: white;
            cursor: pointer;
            margin-right: 10px;
            border-radius: 5px;
        }
        .size-btn.active { background: #5d4037; color: white; border-color: #5d4037; }
        
        .quantity-section { display: flex; align-items: center; gap: 20px; margin-bottom: 30px; }
        .quantity-section input { width: 60px; padding: 10px; text-align: center; border: 1px solid #ddd; }
    </style>
</head>
<body>

   <?php include("header.php")?>


    <div class="detail-container">
        <div class="product-imgs">
            <img src="https://images.unsplash.com/photo-1586201375761-83865001e31c?auto=format&fit=crop&q=80&w=600" alt="Jasmine Rice">
        </div>

        <div class="product-specs">
            <nav style="margin-bottom: 20px; font-size: 0.9rem; color: #888;">
                Home / Products / <span style="color: #5d4037;">Premium Jasmine Rice</span>
            </nav>
            <h1>អង្ករផ្ការំដួលលេខ១ (Premium)</h1>
            <p class="price-tag">$12.50 - $55.00</p>
            
            <div class="description">
                <p>អង្ករផ្ការំដួល គឺជាអង្ករដែលទទួលបានពានរង្វាន់អង្ករល្អបំផុតក្នុងលោក។ វាមានលក្ខណៈពិសេសគឺ គ្រាប់វែង ក្រអូបឈ្ងុយខ្លាំងនៅពេលដាំឆ្អិន និងមានរសជាតិផ្អែមប្រហើរ។ សមស្របបំផុតសម្រាប់អាហារពេលល្ងាចជាលក្ខណៈគ្រួសារ។</p>
            </div>

            <div class="options">
                <label>ជ្រើសរើសទម្ងន់ (Weight):</label>
                <button class="size-btn active">5kg</button>
                <button class="size-btn">10kg</button>
                <button class="size-btn">50kg</button>
            </div>

            <div class="quantity-section">
                <input type="number" value="1" min="1">
                <button class="add-btn" style="padding: 12px 40px;">Add to Cart</button>
            </div>

            <div class="extra-info" style="border-top: 1px solid #eee; padding-top: 20px; font-size: 0.9rem;">
                <p><strong>ប្រភេទ:</strong> អង្ករក្រអូប (Jasmine)</p>
                <p><strong>ស្ថានភាព:</strong> មានក្នុងស្តុក (In Stock)</p>
            </div>
        </div>
    </div>


    <section class="related-products" style="padding: 50px 10%; border-top: 1px solid #eee;">
    <h2 style="margin-bottom: 30px; color: #5d4037;">ផលិតផលពាក់ព័ន្ធ (Related Products)</h2>
    <div class="product-grid">
        <div class="card">
            <img src="https://images.unsplash.com/photo-1536304993881-ff6e9eefa2a6?auto=format&fit=crop&q=80&w=400" alt="Rice">
            <div class="card-info">
                <h3>Premium Neang Khon Rice</h3>
                <p class="price">11.00</p>
                <button class="add-btn">Add to Cart</button>
            </div>
        </div>
        <div class="card">
            <img src="https://images.unsplash.com/photo-1591814441473-7df892417769?auto=format&fit=crop&q=80&w=400" alt="Rice">
            <div class="card-info">
                <h3>Organic Brown Rice</h3>
                <p class="price">10.50</p>
                <button class="add-btn">Add to Cart</button>
            </div>
        </div>
        <div class="card">
            <img src="https://images.unsplash.com/photo-1512152272829-e3139592d56f?auto=format&fit=crop&q=80&w=400" alt="Rice">
            <div class="card-info">
                <h3>Sticky Rice (អង្ករដំណើប)</h3>
                <p class="price">13.00</p>
                <button class="add-btn">Add to Cart</button>
            </div>
        </div>
    </div>
</section>

   

</body>
<?php include("footer.php") ?>

</html>
<script>
    document.querySelectorAll('.size-btn').forEach(btn => {
    btn.addEventListener('click', function() {
        // ដក class active ពីប៊ូតុងផ្សេង
        document.querySelectorAll('.size-btn').forEach(b => b.classList.remove('active'));
        // បន្ថែម class active លើប៊ូតុងដែលចុច
        this.classList.add('active');
    });
});
</script>
==========================
<?php 
include 'config/db.php';
include 'header.php';

// ១. ចាប់យក ID ពី URL (ការពារ SQL Injection)
$id = isset($_GET['id']) ? mysqli_real_escape_string($conn, $_GET['id']) : 0;

// ២. ទាញទិន្នន័យផលិតផល
$sql = "SELECT * FROM products WHERE id = '$id'";
$result = mysqli_query($conn, $sql);
$product = mysqli_fetch_assoc($result);

if (!$product) {
    echo "<script>window.location.href='all-products.php';</script>";
    exit;
}

// ៣. កូដសម្រាប់ Submit Review (ជួសជុលចំណុច error របស់អ្នក)
if(isset($_POST['submit_review'])){
    $c_name = mysqli_real_escape_string($conn, $_POST['customer_name']);
    $rating = (int)$_POST['rating'];
    $comment = mysqli_real_escape_string($conn, $_POST['comment']);
    
    // ថែម query ដែលអ្នកបាន comment ចោលឱ្យដើរវិញ
    // $insert_query = "INSERT INTO reviews (product_id, customer_name, rating, comment) VALUES ('$id', '$c_name', '$rating', '$comment')";
    // ចំណាំ៖ អ្នកត្រូវយក ID របស់ User ដែលកំពុង Login មកប្រើ (ឧទាហរណ៍ពី Session)
$user_id = $_SESSION['user_id']; 

$insert_query = "INSERT INTO reviews (product_id, user_id, rating, comment) VALUES ('$id', '$user_id', '$rating', '$comment')";

    
    if(mysqli_query($conn, $insert_query)){
        echo "<script>alert('អរគុណសម្រាប់ការវាយតម្លៃ!'); window.location.href='products_details.php?id=$id';</script>";
    }
}
?>
<link rel="stylesheet" href="style.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">

<style>
    .detail-container { padding: 120px 10% 50px; display: flex; gap: 50px; flex-wrap: wrap; align-items: flex-start; }
    .add-btn { background: #5d4037; color: white; border: none; border-radius: 5px; cursor: pointer; transition: 0.3s; }
    .add-btn:hover { background: #d4af37; transform: translateY(-2px); }
    .review-card { background: white; padding: 20px; border-radius: 12px; margin-bottom: 15px; border: 1px solid #f1f1f1; transition: 0.3s; }
    .review-card:hover { box-shadow: 0 5px 15px rgba(0,0,0,0.05); }
    .star-color { color: #d4af37; }
    .submit-review-btn { background: #5d4037; color: white; border: none; border-radius: 5px; cursor: pointer; font-weight: bold; transition: 0.3s; }
    .submit-review-btn:hover { background: #d4af37; }
</style>

<div class="detail-container">
    <div class="product-image" style="flex: 1; min-width: 350px;">
        <img src="images/<?php echo $product['image']; ?>" alt="Rice" 
             style="width: 100%; border-radius: 15px; box-shadow: 0 15px 35px rgba(0,0,0,0.1); object-fit: cover;">
    </div>

    <div class="product-info" style="flex: 1.2; min-width: 350px;">
        <nav style="margin-bottom: 20px; font-size: 0.9rem;">
            <a href="index.php" style="color: #888; text-decoration: none;">Home</a> / 
            <a href="all-products.php" style="color: #888; text-decoration: none;">Products</a> / 
            <span style="color: #d4af37; font-weight: bold;"><?php echo $product['name']; ?></span>
        </nav>

        <h1 style="font-size: 2.8rem; color: #5d4037; margin-bottom: 10px;"><?php echo $product['name']; ?></h1>
        <p style="font-size: 2rem; color: #d4af37; font-weight: bold; margin-bottom: 20px;">
            $<?php echo number_format($product['price'], 2); ?>
        </p>

        <div style="line-height: 1.8; color: #555; margin-bottom: 30px; border-top: 1px solid #eee; padding-top: 20px;">
            <h4 style="color: #333; margin-bottom: 10px;"><i class="fas fa-info-circle"></i> ការពិពណ៌នាផលិតផល៖</h4>
            <p><?php echo $product['description']; ?></p>
        </div>

        <div style="margin-bottom: 30px;">
            <p><strong>ទម្ងន់ក្នុងស្តុក៖</strong> 
               <span style="background: #fdf6e3; color: #d4af37; padding: 6px 18px; border-radius: 20px; border: 1px solid #f9ebcc; margin-left: 10px; font-weight: bold;">
                <?php echo $product['weight']; ?>
               </span>
            </p>
        </div>

        <div style="display: flex; gap: 15px; align-items: center;">
            <input type="number" value="1" min="1" style="width: 80px; padding: 15px; border: 1px solid #ddd; border-radius: 8px; font-size: 1rem; text-align: center;">
            <!-- <button class="add-btn" style="flex: 1; padding: 15px; font-size: 1.1rem; font-weight: bold;">
                <i class="fas fa-shopping-cart"></i> ដាក់ចូលកន្ត្រកទំនិញ
            </button> -->

            <button class="add-btn" data-id="<?php echo $product['id']; ?>" style="width: 100%; padding: 12px; background: #5d4037; color: white; border: none; cursor: pointer; border-radius: 0 0 10px 10px; transition: 0.3s;">
                        <i class="fas fa-cart-plus"></i> Add to Cart
            </button>

        </div>

        <div style="margin-top: 40px; padding-top: 20px; border-top: 1px dotted #ccc; font-size: 0.9rem; color: #888;">
            <p><strong>SKU:</strong> AR-00<?php echo $product['id']; ?></p>
            <p><strong>Category:</strong> អង្ករខ្មែរលេខ១, ធម្មជាតិពិតៗ</p>
        </div>
    </div>
</div>

<section style="padding: 80px 10%; background: #fcfcfc; border-top: 1px solid #eee;">
    <div style="display: flex; gap: 60px; flex-wrap: wrap;">
        
        <div style="flex: 1.5; min-width: 300px;">
            <h3 style="color: #5d4037; margin-bottom: 30px; font-size: 1.5rem;">
                <i class="fas fa-star" style="color: #d4af37;"></i> ការវាយតម្លៃពីអតិថិជន
            </h3>
            
            <?php
            // ជួសជុល៖ ប្រើ $id ពី URL មិនមែន $id='' ទេ
            $reviews = mysqli_query($conn, "SELECT * FROM reviews WHERE product_id = '$id' ORDER BY id DESC");
            if(mysqli_num_rows($reviews) > 0){
                while($rev = mysqli_fetch_assoc($reviews)){
            ?>
                <div class="review-card">
                    <div style="display: flex; justify-content: space-between; align-items: center;">
                        <!-- <strong style="font-size: 1.1rem; color: #333;"><?php //echo htmlspecialchars($rev['customer_name']); ?></strong> -->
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

        <div style="flex: 1; min-width: 300px; background: #fff; padding: 35px; border-radius: 15px; box-shadow: 0 10px 40px rgba(0,0,0,0.05);">
            <h4 style="margin-bottom: 25px; font-size: 1.3rem; color: #5d4037;">សរសេរការវាយតម្លៃ</h4>
            <form action="" method="POST" style="display: flex; flex-direction: column; gap: 18px;">
                <div class="form-group">
                    <!-- <label style="display: block; margin-bottom: 8px;">ឈ្មោះរបស់អ្នក</label>
                    <input type="text" name="customer_name" placeholder="ឈ្មោះពេញ..." required 
                           style="width: 100%; padding: 12px; border: 1px solid #eee; border-radius: 8px; background: #fdfdfd;"> -->
                </div>
                
                <div class="form-group">
                    <label style="display: block; margin-bottom: 8px;">កម្រិតផ្កាយ</label>
                    <select name="rating" style="width: 100%; padding: 12px; border: 1px solid #eee; border-radius: 8px; background: #fdfdfd;">
                        <option value="5">★★★★★ (ល្អខ្លាំង)</option>
                        <option value="4">★★★★☆ (ល្អ)</option>
                        <option value="3">★★★☆☆ (មធ្យម)</option>
                        <option value="2">★★☆☆☆ (ខ្សោយ)</option>
                        <option value="1">★☆☆☆☆ (អន់ខ្លាំង)</option>
                    </select>
                </div>

                <div class="form-group">
                    <label style="display: block; margin-bottom: 8px;">មតិយោបល់</label>
                    <textarea name="comment" placeholder="តើអ្នកយល់យ៉ាងណាចំពោះអង្ករនេះ?" rows="4" required 
                              style="width: 100%; padding: 12px; border: 1px solid #eee; border-radius: 8px; background: #fdfdfd;"></textarea>
                </div>
                
                <button type="submit" name="submit_review" class="submit-review-btn" style="height: 50px;">
                    <i class="fas fa-paper-plane"></i> ផ្ញើការវាយតម្លៃ
                </button>
            </form>
        </div>
        
    </div>
</section>

<section style="padding: 80px 10%; background: #fff;">
    <h2 style="margin-bottom: 50px; text-align: center; color: #5d4037; font-size: 2rem;">ផលិតផលពាក់ព័ន្ធ</h2>
    <div class="product-grid" style="display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 30px;">
        <?php
        $related_sql = "SELECT * FROM products WHERE id != '$id' LIMIT 3";
        $related_result = mysqli_query($conn, $related_sql);
        while($rel = mysqli_fetch_assoc($related_result)) {
        ?>
            <div class="card" style="border-radius: 12px; overflow: hidden; box-shadow: 0 5px 15px rgba(0,0,0,0.05); transition: 0.3s;">
                <a href="products_details.php?id=<?php echo $rel['id']; ?>" style="text-decoration: none; color: inherit;">
                    <img src="images/<?php echo $rel['image']; ?>" alt="Rice" style="width:100%; height:220px; object-fit:cover;">
                    <div style="padding: 20px;">
                        <h3 style="font-size: 1.1rem; margin-bottom: 10px;"><?php echo $rel['name']; ?></h3>
                        <p style="color: #d4af37; font-weight: bold; font-size: 1.2rem;">$<?php echo number_format($rel['price'], 2); ?></p>
                    </div>
                    <button class="add-btn" style="flex: 1; padding: 15px; font-size: 1.1rem; font-weight: bold;">
                <i class="fas fa-shopping-cart"></i> ដាក់ចូលកន្ត្រកទំនិញ
            </button>
                </a>
            </div>
        <?php } ?>
    </div>
</section>

<?php include 'footer.php'; ?>