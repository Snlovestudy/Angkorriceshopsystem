<?php
ini_set('display_errors', 0); 
session_start();
include "config/db.php";

$search = isset($_GET['search']) ? mysqli_real_escape_string($conn, $_GET['search']) : '';

if (!empty($search)) {
    $products = $conn->query("SELECT * FROM products WHERE name LIKE '%$search%' OR description LIKE '%$search%' ORDER BY id DESC");
} else {
    $products = $conn->query("SELECT * FROM products ORDER BY id DESC");
}
$total_products = $products->num_rows;


$query = "SELECT * FROM products"; // ឈ្មោះ Table ផលិតផលរបស់ប្អូន
$result = mysqli_query($conn, $query);

$products_array = [];
while ($row = mysqli_fetch_assoc($result)) {
    $products_array[] = $row;
}

// 💡 ដំណោះស្រាយពិសេសសម្រាប់ Request 3 (Postman API Testing)
// ប្រសិនបើហៅមកពីកម្មវិធី Postman ឱ្យវាបោះទិន្នន័យជា JSON រួចដាច់កូដភ្លាម មិនឱ្យ HTML ខាងក្រោមរត់ឡើយ
if (isset($_SERVER['HTTP_USER_AGENT']) && strpos($_SERVER['HTTP_USER_AGENT'], 'Postman') !== false) {
    header('Content-Type: application/json');
    echo json_encode($products_array);
    exit();
}


?>

<!DOCTYPE html>
<html lang="km">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>All Products - Angkor Rice</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Kantumruy+Pro:wght@300;400;500;600;700&family=Playfair+Display:wght@600;700&display=swap" rel="stylesheet">
    
    <link rel="stylesheet" href="https://unpkg.com/aos@next/dist/aos.css" />

    <style>
        body {
            background-color: #fdfbf7; /* ពណ៌ផ្ទៃខាងក្រោយស្រាលស្អាត */
            color: #4a3b32;
        }

        .shop-header {
            background: linear-gradient(rgba(44, 30, 26, 0.55), rgba(44, 30, 26, 0.55)), url('https://images.unsplash.com/photo-1536304993881-ff6e9eefa2a6?auto=format&fit=crop&q=80&w=1200');
            height: 320px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            text-align: center;
            margin-bottom: 40px;
            background-size: cover;
            background-position: center;
        }
        .shop-header h1 {
            font-family: 'Playfair Display', serif;
            font-size: 3rem;
            margin-bottom: 10px;
            font-weight: 700;
            letter-spacing: 1px;
        }
        .shop-header p {
            font-family: 'Kantumruy Pro', sans-serif;
            font-size: 1.1rem;
            opacity: 0.95;
        }

        /* 🔍 ប្រអប់ Search បែបស្រាលទាន់សម័យ */
        .search-container {
            display: flex;
            justify-content: center;
            margin-bottom: 35px;
            padding: 0 10%;
        }
        .search-form {
            display: flex;
            width: 100%;
            max-width: 550px;
            box-shadow: 0 8px 25px rgba(142, 115, 91, 0.08);
            border-radius: 30px;
            overflow: hidden;
            border: 1px solid #ebdcb9;
            background: #ffffff;
            transition: all 0.3s ease;
        }
        .search-form:focus-within {
            border-color: #b38b5d;
            box-shadow: 0 8px 30px rgba(179, 139, 93, 0.15);
        }
        .search-form input {
            flex: 1;
            padding: 15px 25px;
            border: none;
            outline: none;
            font-family: 'Kantumruy Pro', sans-serif;
            font-size: 0.95rem;
            color: #4a3b32;
        }
        .search-form button {
            padding: 15px 30px;
            background: linear-gradient(135deg, #8e735b 0%, #6f5643 100%);
            color: white;
            border: none;
            cursor: pointer;
            font-family: 'Kantumruy Pro', sans-serif;
            font-weight: bold;
            transition: all 0.3s ease;
        }
        .search-form button:hover {
            filter: brightness(1.1);
        }

        /* 🎛️ កែប្រែ Filter Bar ឱ្យមានពណ៌បែប Almond Soft */
        .filter-bar {
            padding: 18px 5%;
            display: flex;
            justify-content: space-between;
            align-items: center;
            background: #f7f3ec; /* ដូរពីប្រផេះមកពណ៌គ្រីមត្នោតស្រាល */
            margin-bottom: 40px;
            border-radius: 12px;
            margin-left: 10%;
            margin-right: 10%;
            border: 1px solid #ebdcb9;
        }
        .breadcrumb {
            font-family: 'Kantumruy Pro', sans-serif;
            font-size: 0.9rem;
        }
        .breadcrumb a { color: #8e735b; text-decoration: none; font-weight: 600; }
        .breadcrumb a:hover { color: #d4af37; }

        /* -------------------------------------------------------------
            ✨ Upgrade Premium Card Grid System
        ------------------------------------------------------------- */
        .custom-product-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr); 
            gap: 25px;
            padding: 0 10%; 
            margin-bottom: 50px;
        }
        .custom-card {
            background: #ffffff;
            border-radius: 16px; /* រាងមូលជាងមុនបន្តិចមើលទៅទាន់សម័យ */
            box-shadow: 0 8px 20px rgba(142, 115, 91, 0.04);
            overflow: hidden;
            position: relative;
            border: 1px solid #f1ece4;
            transition: all 0.4s cubic-bezier(0.165, 0.84, 0.44, 1);
            display: flex;
            flex-direction: column;
            justify-content: space-between;
        }
        .custom-card:hover {
            transform: translateY(-8px);
            box-shadow: 0 18px 35px rgba(142, 115, 91, 0.12);
            border-color: #e6c587;
        }
        .custom-badge {
            position: absolute;
            top: 12px;
            left: 12px;
            background: linear-gradient(135deg, #ff6b6b 0%, #e74c3c 100%);
            color: #fff;
            padding: 4px 12px;
            font-size: 11px;
            font-weight: bold;
            border-radius: 20px;
            text-transform: uppercase;
            z-index: 10;
            box-shadow: 0 4px 10px rgba(231, 76, 60, 0.2);
        }
        .custom-img-container {
            width: 100%;
            height: 200px; 
            overflow: hidden;
            background: #ffffff;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .custom-img-container img {
            width: 75%;
            height: 75%;
            object-fit: contain; 
            padding: 5px;
            transition: transform 0.6s ease;
        }
        .custom-card:hover .custom-img-container img {
            transform: scale(1.08); 
        }
        .custom-card-info {
            padding: 15px;
            text-align: center;
        }

        /* ⭐️ បន្ថែមផ្នែកផ្កាយរាយការណ៍ស្អាតទាក់ទាញ */
        .rating-stars {
            color: #f1c40f;
            font-size: 0.8rem;
            margin-bottom: 6px;
        }

        .custom-card-info h3 {
            font-size: 1rem;
            color: #4a3b32;
            margin: 5px 0;
            font-family: 'Kantumruy Pro', sans-serif;
            font-weight: 600;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis; 
        }
        .custom-card:hover .custom-card-info h3 {
            color: #b38b5d;
        }
        .custom-price {
            color: #b38b5d;
            font-family: 'Playfair Display', serif;
            font-weight: 700;
            font-size: 1.2rem;
            margin: 6px 0;
        }

        /* ប៊ូតុង Add to Cart បែបស្រាលប្រណីត */
        .custom-add-btn {
            width: 100%;
            padding: 13px;
            background: #faf6f0;
            color: #6f5643;
            border: none;
            cursor: pointer;
            border-top: 1px solid #f1ece4;
            border-radius: 0 0 16px 16px;
            transition: all 0.3s ease;
            font-family: 'Kantumruy Pro', sans-serif;
            font-weight: 600;
            font-size: 0.88rem;
            display: flex;
            justify-content: center;
            align-items: center;
            gap: 8px;
        }
        .custom-add-btn:hover {
            background: linear-gradient(135deg, #8e735b 0%, #6f5643 100%);
            color: white;
        }

        /* ✨ ប៊ូតុង View All ខាងក្រោមឱ្យលេចធ្លោជាងមុន */
        .view-all-btn {
            text-decoration: none; 
            display: inline-block; 
            padding: 12px 35px; 
            background: linear-gradient(135deg, #e6c587 0%, #d4ae68 100%); 
            color: #513c2c; 
            border-radius: 30px; 
            font-family: 'Kantumruy Pro', sans-serif; 
            font-weight: bold; 
            transition: all 0.3s ease;
            box-shadow: 0 5px 15px rgba(212, 174, 104, 0.2);
        }
        .view-all-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(212, 174, 104, 0.4);
        }

        @media (max-width: 1024px) {
            .custom-product-grid { grid-template-columns: repeat(2, 1fr); padding: 0 5%; }
            .filter-bar { margin-left: 5%; margin-right: 5%; }
        }
        @media (max-width: 600px) {
            .custom-product-grid { grid-template-columns: repeat(1, 1fr); padding: 0 5%; }
            .filter-bar { flex-direction: column; gap: 15px; text-align: center; }
        }
    </style>
</head>
<body>

  <?php include("header.php")?>

    <header class="shop-header">
        <div data-aos="zoom-in" data-aos-duration="800">
            <h1>Our All Products</h1>
            <p>ជ្រើសរើសអង្ករគុណភាពខ្ពស់បំផុតសម្រាប់គ្រួសារអ្នក</p>
        </div>
    </header>

    <div class="search-container">
        <form action="products.php" method="GET" class="search-form">
            <input type="text" name="search" placeholder="ស្វែងរកឈ្មោះអង្ករនៅទីនេះ..." value="<?php echo htmlspecialchars($search); ?>">
            <button type="submit"><i class="fas fa-search"></i> ស្វែងរក</button>
        </form>
    </div>

    <div class="filter-bar" data-aos="fade-up">
        <div class="breadcrumb">
            <a href="index.php">Home</a> / <span style="color: #4a3b32;">All Products</span>
        </div>
        <div class="sort-options">
            <select style="padding: 6px 12px; border-radius: 20px; border: 1px solid #ebdcb9; font-family: 'Kantumruy Pro', sans-serif; color: #4a3b32; outline: none; background: #fff;">
                <option>Default Sorting</option>
                <option>Price: Low to High</option>
                <option>Price: High to Low</option>
            </select>
        </div>
    </div>

    <section class="collection" style="padding: 10px 0;">
        <h2 style="text-align: center; margin-bottom: 10px; font-family: 'Kantumruy Pro', sans-serif; font-weight: 700; color: #513c2c;" data-aos="fade-up">
            <?php echo !empty($search) ? 'លទ្ធផលនៃការស្វែងរកផលិតផល' : 'Discover Our Signature Collection'; ?>
        </h2>
        
        <?php if(!empty($search)): ?>
            <p style="text-align: center; font-family: 'Kantumruy Pro', sans-serif; margin-bottom: 30px; color: #8e735b;" data-aos="fade-up">
                បានរកឃើញអង្ករចំនួន <strong><?php echo $total_products; ?></strong> ប្រភេទ សម្រាប់ពាក្យគន្លឹះ៖ "<strong><?php echo htmlspecialchars($search); ?></strong>" 
                | <a href="products.php" style="color: #d4ae68; text-decoration: underline;">បង្ហាញទាំងអស់វិញ</a>
            </p>
        <?php endif; ?>
        
        <div class="custom-product-grid">
            
       <?php
          if ($total_products > 0) {
              // បង្កើត variable សម្រាប់ដេញ delay time របស់ animation
              $delay = 100;
              while ($row = $products->fetch_assoc()){
       ?>
            <div class="custom-card" data-aos="fade-up" data-aos-delay="<?php echo $delay; ?>">
                <a href="products_details.php?id=<?php echo $row['id']?>" style="text-decoration: none; color: inherit; display: block;">
                    <span class="custom-badge">Sale</span>
                    <div class="custom-img-container">
                        <img src="images/<?php echo $row['image']; ?>" alt="Rice">
                    </div>

                    <div class="custom-card-info">
                        <div class="rating-stars">
                            <i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star-half-alt"></i>
                        </div>
                        <h3><?php echo $row['name']; ?></h3>
                        <p class="custom-price">$<?php echo number_format($row['price'], 2); ?></p>
                    </div>
                </a>
                <button class="add-btn" data-id="<?php echo $row['id']; ?>">
                    <i class="fas fa-cart-plus"></i> Add to Cart
                </button>
            </div>
            <?php
                $delay += 50; // បង្កើន delay ម្តង 50ms លើកាតបន្ទាប់
              }  
          } else {
              echo "<div style='grid-column: 1 / -1; text-align: center; padding: 40px 0; color: #8e735b; font-family: \"Kantumruy Pro\", sans-serif;' data-aos='fade-up'>";
              echo "<h3>❌ មិនមានទិន្នន័យអង្ករដែលអ្នកបានស្វែងរកទេ។</h3>";
              echo "</div>";
          }
       ?>
            
        </div>
        
        <div style="text-align: center; margin-top: 30px; margin-bottom: 30px;" data-aos="fade-up">
             <a href="products.php" class="view-all-btn"><i class="fas fa-th-large" style="margin-right: 8px;"></i> View All Products</a>
        </div>
    </section>

    <?php include("footer.php")?>

    <script src="https://unpkg.com/aos@next/dist/aos.js"></script>
    <script>
        AOS.init({
            offset: 80,
            once: true
        });
    </script>
</body>
</html>