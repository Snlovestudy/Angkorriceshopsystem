<?php
//session_start();
include "config/db.php";

$products = $conn->query("SELECT * FROM products");

?>



<!DOCTYPE html>
<html lang="km">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>All Products - Angkor Rice</title>
    <link rel="stylesheet" href="style.css">
    <link href="https://fonts.googleapis.com/css2?family=Kantumruy+Pro:wght@300;400;700&display=swap" rel="stylesheet">
    <style>
        /* CSS បន្ថែមសម្រាប់តែទំព័រផលិតផលនេះ */
        .shop-header {
            background: linear-gradient(rgba(0,0,0,0.6), rgba(0,0,0,0.6)), url('https://images.unsplash.com/photo-1536304993881-ff6e9eefa2a6?auto=format&fit=crop&q=80&w=1200');
            height: 300px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            text-align: center;
            margin-bottom: 50px;
        }
        .filter-bar {
            padding: 20px 10%;
            display: flex;
            justify-content: space-between;
            align-items: center;
            background: #f1f1f1;
            margin-bottom: 30px;
            border-radius: 8px;
            margin-left: 10%;
            margin-right: 10%;
        }
        .breadcrumb a { color: #5d4037; text-decoration: none; }
    </style>
</head>
<body>

  <?php include("header.php")?>

    <header class="shop-header">
        <div>
            <h1>Our All Products</h1>
            <p>ជ្រើសរើសអង្ករគុណភាពខ្ពស់បំផុតសម្រាប់គ្រួសារអ្នក</p>
        </div>
    </header>

    <div class="filter-bar">
        <div class="breadcrumb">
            <a href="index.html">Home</a> / <span>All Products</span>
        </div>
        <div class="sort-options">
            <select style="padding: 5px; border-radius: 5px;">
                <option>Default Sorting</option>
                <option>Price: Low to High</option>
                <option>Price: High to Low</option>
            </select>
        </div>
    </div>

    

    <section class="collection">
        <h2>Discover Our Signature Collection</h2>
        <div class="product-grid">
            
       <?php
          while ($row= $products->fetch_assoc()){
            ?>
          <div class="card">
                <a href="products_details.php?id=<?php echo $row['id']?>" style="text-decoration: none; color: inherit;">
                <span class="badge">Sale</span>
                <img src="images/<?php echo $row['image']; ?>" alt="Rice">

                 <div class="card-info">
                 <h3><?php echo $row['name']; ?></h3>
                 <p class="price">$<?php echo $row['price']; ?></p>
                </div>
                </a>
               <button class="add-btn" data-id="<?php echo $row['id']; ?>">Add to Cart</button>
            </div>
            <?php
          }  
       ?>
            
        </div>
        
        <!-- <button class="view-all"><link rel="stylesheet" href="products.php">View All Products</button> -->
         <a href="products.php" class="view-all" style="text-decoration: none; display: inline-block;">View All Products</a>
    </section>


    <?php
    // កូដសម្រាប់ Submit Review
    if(isset($_POST['submit_review'])){
        $c_name = mysqli_real_escape_string($conn, $_POST['customer_name']);
        $rating = $_POST['rating'];
        $comment = mysqli_real_escape_string($conn, $_POST['comment']);
    
        $query = "INSERT INTO reviews (product_id, customer_name, rating, comment) VALUES ('$c_name', '$rating', '$comment')";
        // mysqli_query($conn, $query);
        echo "<script>alert('អរគុណសម្រាប់ការវាយតម្លៃ!'); window.location.href='products_details.php?id;</script>";
    }
    ?>

<!-- <section style="padding: 50px 10%; background: #64626210; border-top: 1px solid #eee;">
    <div style="display: flex; gap: 50px; flex-wrap: wrap;">
        
        <div style="flex: 1.5; min-width: 300px;">
            <h3 style="color: #5d4037; margin-bottom: 20px;">ការវាយតម្លៃពីអតិថិជន</h3>
            <?php
            $id='';
            $reviews = mysqli_query($conn, "SELECT * FROM reviews WHERE product_id = '$id' ORDER BY id DESC");
            if(mysqli_num_rows($reviews) > 0){
                while($rev = mysqli_fetch_assoc($reviews)){
                    echo "<div style='border-bottom: 1px solid #f1f1f1; padding: 15px 0;'>";
                    echo "<strong>" . htmlspecialchars($rev['customer_name']) . "</strong> ";
                    echo "<span style='color: #d4af37;'>" . str_repeat("★", $rev['rating']) . str_repeat("☆", 5-$rev['rating']) . "</span>";
                    echo "<p style='color: #666; margin-top: 5px;'>" . htmlspecialchars($rev['comment']) . "</p>";
                    echo "<small style='color: #999;'>" . $rev['created_at'] . "</small>";
                    echo "</div>";
                }
            } else {
                echo "<p style='color: #999;'>មិនទាន់មានការវាយតម្លៃនៅឡើយទេ។ ក្លាយជាអ្នកដំបូងដែលវាយតម្លៃផលិតផលនេះ!</p>";
            }
            ?>
        </div>

        <div style="flex: 1; min-width: 300px; background: #f9f9f9; padding: 25px; border-radius: 10px;">
            <h4 style="margin-bottom: 15px;">សរសេរការវាយតម្លៃរបស់អ្នក</h4>
            <form action="" method="POST" style="display: flex; flex-direction: column; gap: 15px;">
                <input type="text" name="customer_name" placeholder="ឈ្មោះរបស់អ្នក" required style="padding: 10px; border: 1px solid #ddd; border-radius: 5px;">
                
                <label>កម្រិតផ្កាយ៖</label>
                <select name="rating" style="padding: 10px; border: 1px solid #ddd; border-radius: 5px;">
                    <option value="5">★★★★★ (ល្អខ្លាំង)</option>
                    <option value="4">★★★★☆ (ល្អ)</option>
                    <option value="3">★★★☆☆ (មធ្យម)</option>
                    <option value="2">★★☆☆☆ (ខ្សោយ)</option>
                    <option value="1">★☆☆☆☆ (អន់ខ្លាំង)</option>
                </select>

                <textarea name="comment" placeholder="មតិយោបល់របស់អ្នក..." rows="4" required style="padding: 10px; border: 1px solid #ddd; border-radius: 5px;"></textarea>
                
                <button type="submit" name="submit_review" class="" style="background:#666;; color:white; height:2.5rem; border:none;">ផ្ញើការវាយតម្លៃ</button>
            </form>
        </div>
        
    </div>
</section> -->

    <?php include("footer.php")?>

    

</body>
</html>
/*** */

<?php
ini_set('display_errors', 0); // 👈 បន្ថែមកូដជួរនេះ ដើម្បីបិទផ្ទាំងពណ៌លឿង Call Stack ទាំងស្រុង
//session_start();
include "config/db.php";

$products = $conn->query("SELECT * FROM products");


?>



<!DOCTYPE html>
<html lang="km">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>All Products - Angkor Rice</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Kantumruy+Pro:wght@300;400;700&display=swap" rel="stylesheet">
    <style>
        /* CSS បន្ថែមសម្រាប់តែទំព័រផលិតផលនេះ */
        .shop-header {
            background: linear-gradient(rgba(0,0,0,0.6), rgba(0,0,0,0.6)), url('https://images.unsplash.com/photo-1536304993881-ff6e9eefa2a6?auto=format&fit=crop&q=80&w=1200');
            height: 300px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            text-align: center;
            margin-bottom: 50px;
        }
        .filter-bar {
            padding: 20px 10%;
            display: flex;
            justify-content: space-between;
            align-items: center;
            background: #f1f1f1;
            margin-bottom: 30px;
            border-radius: 8px;
            margin-left: 10%;
            margin-right: 10%;
        }
        .breadcrumb a { color: #5d4037; text-decoration: none; }

        /* -------------------------------------------------------------
           បន្ថែម CSS ពិសេសនេះ ដើម្បីបង្ខំឱ្យចេញ ៤ រូបភាពក្នុងមួយជួរ និងមានទំហំតូចស្អាត
        ------------------------------------------------------------- */
        .custom-product-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr); /* បង្ខំឱ្យចេញ ៤ កាតក្នុងមួយជួរនៅលើ Desktop */
            gap: 20px;
            padding: 0 10%; /* តម្រឹមឱ្យស្មើជាមួយ filter-bar */
            margin-bottom: 40px;
        }
        .custom-card {
            background: #ffffff;
            border-radius: 12px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.06);
            overflow: hidden;
            position: relative;
            border: 1px solid #eaeaea;
            transition: all 0.3s ease;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
        }
        /* ចលនាអណ្តែតឡើងលើ និងចេញស្រមោលស្អាតពេល Hover */
        .custom-card:hover {
            transform: translateY(-6px);
            box-shadow: 0 12px 20px rgba(0,0,0,0.12);
            border-color: #d4af37;
        }
        .custom-badge {
            position: absolute;
            top: 12px;
            left: 12px;
            background: #e74c3c; /* ពណ៌ក្រហមសម្រាប់ពាក្យ Sale ឱ្យលេចធ្លោ */
            color: #fff;
            padding: 4px 10px;
            font-size: 11px;
            font-weight: bold;
            border-radius: 20px;
            text-transform: uppercase;
            z-index: 10;
        }
        .custom-img-container {
            width: 100%;
            height: 190px; /* កម្ពស់សមសួនសម្រាប់ទម្រង់ ៤ រូបភាព */
            overflow: hidden;
            background: #f9f9f9;
        }
        .custom-img-container img {
            width: 100%;
            height: 100%;
            object-fit: contain; /* រក្សាទម្រង់រូបភាពកុំឱ្យហែក ឬខូចរាង */
            padding: 10px;
            transition: transform 0.5s ease;
        }
        .custom-card:hover .custom-img-container img {
            transform: scale(1.06); /* រូបភាពរីកធំបន្តិចយ៉ាងរលូនពេលដាក់ម៉ៅស៍ពីលើ */
        }
        .custom-card-info {
            padding: 15px 15px 5px 15px;
            text-align: center;
        }
        .custom-card-info h3 {
            font-size: 0.95rem;
            color: #333;
            margin: 5px 0;
            font-family: 'Kantumruy Pro', sans-serif;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis; /* បើឈ្មោះវែងពេក វានឹងកាត់ត្រឹម... */
        }
        .custom-price {
            color: #d4af37;
            font-weight: 700;
            font-size: 1.1rem;
            margin: 8px 0;
        }
        .custom-add-btn {
            width: 100%;
            padding: 12px;
            background: #5d4037;
            color: white;
            border: none;
            cursor: pointer;
            border-radius: 0 0 11px 11px;
            transition: 0.3s;
            font-family: 'Kantumruy Pro', sans-serif;
            font-weight: bold;
            font-size: 0.85rem;
        }
        .custom-add-btn:hover {
            background: #442e28;
        }

        /* Responsive: បើកលើទូរស័ព្ទ ឬ Tablet ឱ្យវាសម្រួលមកសល់ ២ ឬ ១ ជួរវិញ */
        @media (max-width: 1024px) {
            .custom-product-grid {
                grid-template-columns: repeat(2, 1fr);
                padding: 0 5%;
            }
        }
        @media (max-width: 600px) {
            .custom-product-grid {
                grid-template-columns: repeat(1, 1fr);
                padding: 0 5%;
            }
        }
    </style>
</head>
<body>

  <?php include("header.php")?>

    <header class="shop-header">
        <div>
            <h1>Our All Products</h1>
            <p>ជ្រើសរើសអង្ករគុណភាពខ្ពស់បំផុតសម្រាប់គ្រួសារអ្នក</p>
        </div>
    </header>

    <div class="filter-bar">
        <div class="breadcrumb">
            <a href="index.php">Home</a> / <span>All Products</span>
        </div>
        <div class="sort-options">
            <select style="padding: 5px; border-radius: 5px; font-family: 'Kantumruy Pro', sans-serif;">
                <option>Default Sorting</option>
                <option>Price: Low to High</option>
                <option>Price: High to Low</option>
            </select>
        </div>
    </div>

    <section class="collection" style="padding: 20px 0;">
        <h2 style="text-align: center; margin-bottom: 40px; font-family: 'Kantumruy Pro', sans-serif;">Discover Our Signature Collection</h2>
        
        <div class="custom-product-grid">
            
       <?php
          while ($row = $products->fetch_assoc()){
            ?>
            <div class="custom-card">
                <a href="products_details.php?id=<?php echo $row['id']?>" style="text-decoration: none; color: inherit; display: block;">
                    <span class="custom-badge">Sale</span>
                    <div class="custom-img-container">
                        <img src="images/<?php echo $row['image']; ?>" alt="Rice">
                    </div>

                    <div class="custom-card-info">
                        <h3><?php echo $row['name']; ?></h3>
                        <p class="custom-price">$<?php echo $row['price']; ?></p>
                    </div>
                </a>
                <button class="add-btn" data-id="<?php echo $row['id']; ?>" style="width: 100%; padding: 12px; background: #5d4037; color: white; border: none; cursor: pointer; border-radius: 0 0 11px 11px; transition: 0.3s; font-family: 'Kantumruy Pro', sans-serif; font-weight: bold; font-size: 0.85rem;">
                        <i class="fas fa-cart-plus"></i> Add to Cart
                    </button>
              
            </div>
            <?php
          }  
       ?>
            
        </div>
        
        <div style="text-align: center; margin-top: 20px;">
             <a href="products.php" class="view-all" style="text-decoration: none; display: inline-block; padding: 10px 30px; background: #d4af37; color: white; border-radius: 5px; font-family: 'Kantumruy Pro', sans-serif; font-weight: bold; transition: 0.3s;">View All Products</a>
        </div>
    </section>


    <?php
    // កូដសម្រាប់ Submit Review
    if(isset($_POST['submit_review'])){
        $c_name = mysqli_real_escape_string($conn, $_POST['customer_name']);
        $rating = $_POST['rating'];
        $comment = mysqli_real_escape_string($conn, $_POST['comment']);
    
        $query = "INSERT INTO reviews (product_id, customer_name, rating, comment) VALUES ('$c_name', '$rating', '$comment')";
        // mysqli_query($conn, $query);
        echo "<script>alert('អរគុណសម្រាប់ការវាយតម្លៃ!'); window.location.href='products_details.php?id';</script>";
    }
    ?>

    <?php include("footer.php")?>

</body>
</html>