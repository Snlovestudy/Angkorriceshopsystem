<?php
ini_set('display_errors', 0);
session_start(); // បើក session សម្រាប់ cart ប្រសិនបើត្រូវការ
include "config/db.php";

// ១. ចាប់យកពាក្យ Search និងសម្អាតទិន្នន័យដើម្បីសុវត្ថិភាព
$search = isset($_GET['search']) ? mysqli_real_escape_string($conn, $_GET['search']) : '';

// ២. បង្កើត SQL Query សម្រាប់ទាញផលិតផលទាំងអស់ ឬតាមពាក្យ Search
if (!empty($search)) {
    $sql = "SELECT * FROM products WHERE name LIKE '%$search%' OR description LIKE '%$search%' ORDER BY id DESC";
} else {
    $sql = "SELECT * FROM products ORDER BY id DESC";
}
$result = $conn->query($sql);
$total_products = $result->num_rows;

// ៣. Query ពិសេស៖ ទាញយក "អង្ករលក់ដាច់បំផុត" ចំនួន ៤ មុខ
$best_sql = "SELECT * FROM products ORDER BY price DESC LIMIT 4"; 
$best_result = $conn->query($best_sql);

// ៤. គណនាចំនួនទំនិញក្នុង Cart សម្រាប់បង្ហាញលើ Floating Cart Icon (ឧបមាថាប្រើ Session)
$cart_count = 0;
if (isset($_SESSION['cart'])) {
    $cart_count = array_sum($_SESSION['cart']);
}
?>

<!DOCTYPE html>
<html lang="km">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Angkor Rice - Premium Cambodian Rice Shop</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Kantumruy+Pro:wght@300;400;600;700&family=Playfair+Display:wght@700;800&display=swap" rel="stylesheet">
    
    <link rel="stylesheet" href="https://unpkg.com/aos@next/dist/aos.css" />

    <style>
        /* ==========================================================================
           🎨 ១. LUXURY EARTHY BROWN THEME STYLES (ពណ៌ត្នោតធម្មជាតិ និងមាសកួរស្រូវ)
           ========================================================================== */
        body {
            background-color: #fbf9f4; /* ពណ៌សគ្រាប់អង្ករសម្រាំង */
            color: #2c1e1a; /* ពណ៌ត្នោតងងឹតសម្រាប់អក្សរ */
            overflow-x: hidden;
        }

        /* 🛒 Floating Cart Icon - ប៊ូតុងកន្ត្រកទំនិញអណ្តែត ពណ៌ត្នោតប្រណីតលេចធ្លោ */
        .floating-cart {
            position: fixed;
            bottom: 30px;
            right: 30px;
            background: linear-gradient(135deg, #4a332d 0%, #2c1e1a 100%); /* ពណ៌ត្នោតដីឥដ្ឋចាស់ */
            color: #e5c060; /* រូបតំណាងកន្ត្រកពណ៌មាសស្រូវទុំ */
            width: 65px;
            height: 65px;
            border-radius: 50px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.6rem;
            box-shadow: 0 10px 25px rgba(44, 30, 26, 0.35);
            z-index: 999;
            cursor: pointer;
            transition: all 0.3s cubic-bezier(0.175, 0.885, 0.32, 1.275);
            border: 2px solid #e5c060;
        }
        .floating-cart:hover {
            transform: scale(1.1) rotate(-10deg);
            box-shadow: 0 15px 30px rgba(229, 192, 96, 0.5);
            background: linear-gradient(135deg, #e5c060 0%, #c49a33 100%); /* ប្តូរជាពណ៌មាសទាំងស្រុងពេល Hover */
            color: #2c1e1a;
        }
        .floating-cart .badge {
            position: absolute;
            top: -5px;
            right: -3px;
            background: #ff4757; /* ពណ៌ក្រហមជូនដំណឹង */
            color: white;
            font-size: 0.75rem;
            font-weight: bold;
            padding: 4px 9px;
            border-radius: 50px;
            border: 2px solid #fbf9f4;
            box-shadow: 0 4px 8px rgba(0,0,0,0.15);
        }

        /* 🔍 Search Box បែបកញ្ចក់ថ្លាប្រណីត */
        .search-box-container {
            background: rgba(44, 30, 26, 0.25); /* បន្ថែមស្រមោលត្នោតស្រាល */
            backdrop-filter: blur(10px);
            -webkit-backdrop-filter: blur(10px);
            padding: 10px;
            border-radius: 40px;
            border: 1px solid rgba(255, 255, 255, 0.2);
            display: inline-block;
            box-shadow: 0 15px 35px rgba(0, 0, 0, 0.15);
        }
        .search-form input {
            padding: 15px 25px; 
            width: 380px; 
            border: none; 
            border-radius: 30px 0 0 30px; 
            outline: none; 
            font-size: 1rem; 
            font-family: 'Kantumruy Pro', sans-serif; 
            transition: all 0.3s ease;
            background: rgba(255, 255, 255, 0.95);
            color: #2c1e1a;
        }
        .search-form input:focus {
            box-shadow: inset 0 0 10px rgba(74, 51, 45, 0.2);
            background: #ffffff;
            width: 410px; 
        }
        .search-form button {
            padding: 15px 30px; 
            background: linear-gradient(135deg, #e5c060 0%, #c49a33 100%); /* ពណ៌មាសកួរស្រូវ */
            color: #2c1e1a; 
            border: none; 
            border-radius: 0 30px 30px 0; 
            cursor: pointer; 
            transition: 0.3s; 
            font-family: 'Kantumruy Pro', sans-serif;
            font-weight: bold;
        }
        .search-form button:hover {
            filter: brightness(1.1);
            box-shadow: 0 5px 15px rgba(229, 192, 96, 0.4);
        }

        /* 🔱 ចំណងជើងដេញពណ៌ត្នោតឈើទៅមាសកួរស្រូវទុំ */
        .collection h2, .best-seller-title {
            font-family: 'Playfair Display', serif;
            font-size: 2.8rem;
            font-weight: 800;
            text-align: center;
            background: linear-gradient(135deg, #2c1e1a 0%, #c49a33 100%); 
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            position: relative;
            margin-bottom: 10px !important;
        }
        .collection h2::after, .best-seller-title::after {
            content: '🌾';
            display: block;
            font-size: 1.2rem;
            margin-top: 10px;
            color: #c49a33;
            text-align: center;
        }

        /* Grid System */
        .custom-product-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr); 
            gap: 35px; 
            justify-content: center;
        }

        /* ==========================================================================
           👑 ២. PREMIUM CARD ARCHITECTURE (រចនាសម្ព័ន្ធកាតផលិតផល)
           ========================================================================== */
        .custom-card {
            background: #ffffff;
            border-radius: 24px; 
            box-shadow: 0 10px 30px rgba(44, 30, 26, 0.03);
            overflow: hidden;
            position: relative;
            border: 1px solid #efeae2;
            transition: all 0.5s cubic-bezier(0.165, 0.84, 0.44, 1); 
            display: flex;
            flex-direction: column;
            justify-content: space-between;
        }
        .custom-card:hover {
            transform: translateY(-12px);
            box-shadow: 0 25px 50px rgba(74, 51, 45, 0.15);
            border-color: #e5c060;
        }

        /* ស្លាក Badge ពណ៌កួរស្រូវមាស */
        .custom-badge {
            position: absolute;
            top: 15px;
            left: 15px;
            background: linear-gradient(135deg, #e5c060 0%, #c49a33 100%);
            color: #2c1e1a;
            padding: 5px 14px;
            font-size: 11px;
            font-weight: 700;
            border-radius: 30px;
            text-transform: uppercase;
            z-index: 10;
        }

        .custom-img-container {
            width: 100%;
            height: 230px; 
            overflow: hidden;
            background: #ffffff;
            display: flex;
            align-items: center;
            justify-content: center;
            position: relative;
        }
        .custom-img-container img {
            width: 80%;
            height: 80%;
            object-fit: contain; 
            transition: transform 0.6s cubic-bezier(0.25, 1, 0.5, 1);
        }
        .custom-card:hover .custom-img-container img {
            transform: scale(1.08) rotate(1deg);
        }

        .rating-stars {
            color: #ffb800;
            font-size: 0.85rem;
            margin-bottom: 5px;
        }

        .custom-card-info h3 {
            font-size: 1.1rem;
            color: #2c1e1a; 
            margin: 5px 0;
            font-weight: 700;
            font-family: 'Kantumruy Pro', sans-serif;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis; 
        }
        .custom-card:hover .custom-card-info h3 {
            color: #c49a33; 
        }

        .custom-card-info .price {
            color: #c49a33 !important;
            font-family: 'Playfair Display', serif;
            font-weight: 800 !important;
            font-size: 1.3rem !important;
        }

        /* 🛍️ ប៊ូតុង Add to Cart បែបពណ៌ត្នោតប្រណីត (Premium Earthy Brown Style) */
        .add-btn {
            width: 88% !important; 
            margin: 0 auto 20px auto !important; 
            padding: 13px !important; 
            background: linear-gradient(135deg, #4a332d 0%, #2c1e1a 100%) !important; /* ពណ៌ត្នោតចាស់ */
            color: white !important; 
            border: 1px solid #e5c060 !important; /* គែមព័ទ្ធពណ៌មាស */
            cursor: pointer; 
            border-radius: 50px !important; 
            transition: all 0.4s ease !important; 
            font-family: 'Kantumruy Pro', sans-serif; 
            font-weight: 700 !important; 
            font-size: 0.9rem !important;
            display: flex;
            justify-content: center;
            align-items: center;
            gap: 8px;
        }
        .add-btn:hover {
            background: linear-gradient(135deg, #e5c060 0%, #c49a33 100%) !important; /* ក្លាយជាពណ៌មាសពេល Hover */
            color: #2c1e1a !important;
            transform: scale(1.04);
            box-shadow: 0 6px 20px rgba(229, 192, 96, 0.4);
        }

        /* ==========================================================================
           🔥 ៣. BEST SELLERS STYLES
           ========================================================================== */
        .best-seller-section {
            background-color: #f3ede2; /* ពណ៌ផ្ទៃខាងក្រោយត្នោតខ្ចីបែបធម្មជាតិ */
            padding: 80px 8%;
            border-bottom: 1px dashed #e5c060;
        }
        .tag-hot-luxury {
            position: absolute;
            top: 15px;
            right: 15px;
            background: linear-gradient(135deg, #ff4757 0%, #ff6b81 100%);
            color: white;
            padding: 5px 12px;
            font-size: 11px;
            font-weight: bold;
            border-radius: 20px;
            z-index: 10;
        }
        .buy-now-btn {
            width: 88% !important;
            margin: 0 auto 20px auto !important;
            padding: 13px !important;
            background: linear-gradient(135deg, #c49a33 0%, #a37c22 100%) !important; /* ពណ៌មាសស្រូវទុំ */
            color: #ffffff !important;
            border: none !important;
            cursor: pointer;
            border-radius: 50px !important;
            transition: all 0.4s ease !important;
            font-family: 'Kantumruy Pro', sans-serif;
            font-weight: 700 !important;
            display: flex;
            justify-content: center;
            align-items: center;
            gap: 8px;
        }
        .buy-now-btn:hover {
            transform: scale(1.05) !important;
            /* ក្លាយជាពណ៌ត្នោតពេល Hover */
            box-shadow: 0 6px 20px rgba(44, 30, 26, 0.3) !important;
        }

        /* 📊 ៤. STAT SECTION STYLES (ផ្នែកស្ថិតិខាងក្រោម) */
        .stat-section {
            background: linear-gradient(135deg, #2c1e1a 0%, #1a100e 100%); /* ពណ៌ត្នោតចាស់លំដាប់ Luxury */
            padding: 60px 8%;
            border-top: 1px solid rgba(229, 192, 96, 0.3);
        }
        .stat-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 25px;
            text-align: center;
        }
        .stat-item {
            background: rgba(255, 255, 255, 0.03);
            border: 1px solid rgba(229, 192, 96, 0.15);
            padding: 30px 20px;
            border-radius: 20px;
            backdrop-filter: blur(5px);
            transition: 0.3s ease;
        }
        .stat-item:hover {
            background: rgba(229, 192, 96, 0.05);
            transform: translateY(-5px);
            border-color: #e5c060;
        }
        .stat-item h2 {
            font-family: 'Playfair Display', serif;
            font-size: 2.5rem;
            color: #e5c060;
            margin-bottom: 10px;
            font-weight: 800;
        }
        .stat-item p {
            font-family: 'Kantumruy Pro', sans-serif;
            color: #efeae2;
            font-size: 0.95rem;
        }

        /* 📱 ៥. RESPONSIVE SYSTEM (ការបង្ហាញលើទូរស័ព្ទដៃ) */
        @media (max-width: 1200px) {
            .custom-product-grid { grid-template-columns: repeat(3, 1fr); }
            .stat-grid { grid-template-columns: repeat(2, 1fr); }
        }
        @media (max-width: 992px) {
            .custom-product-grid { grid-template-columns: repeat(2, 1fr); gap: 25px; }
            .search-form input { width: 260px; }
            .search-form input:focus { width: 280px; }
        }
        @media (max-width: 600px) {
            .custom-product-grid { grid-template-columns: repeat(1, 1fr); }
            .stat-grid { grid-template-columns: repeat(1, 1fr); }
            .search-form { flex-direction: column; }
            .search-form input, .search-form button { width: 100% !important; border-radius: 30px !important; margin-bottom: 10px; }
            .search-box-container { width: 100%; background: transparent; border: none; box-shadow: none; }
        }

    </style>
</head>
<body>

<?php include("header.php"); ?>

    <div class="floating-cart" onclick="window.location.href='cart.php';">
        <i class="fas fa-shopping-basket"></i>
        <span class="badge" id="cartBadge"><?php echo $cart_count; ?></span>
    </div>

    <header class="hero">
        <div class="hero-content" data-aos="fade-up" data-aos-duration="1000">
            <h1>Premium <br> Cambodian Rice</h1>
            <p class="khmer-text">ជ្រើសរើសអង្ករដែលល្អបំផុតសម្រាប់សុខភាពគ្រួសារអ្នក</p>

            <div class="search-box-container" style="margin-top: 30px;">
                <form action="index.php" method="GET" class="search-form" style="display: flex; justify-content: center; gap: 0;">
                    <input type="text" name="search" placeholder="ស្វែងរកឈ្មោះអង្ករ..." value="<?php echo htmlspecialchars($search); ?>">
                    <button type="submit"><i class="fas fa-search"></i> ស្វែងរក</button>
                </form>
                
                <?php if(!empty($search)): ?>
                    <p style="margin-top: 15px; color: #fff;">លទ្ធផលស្វែងរកសម្រាប់: <strong>"<?php echo htmlspecialchars($search); ?>"</strong> 
                    | <a href="index.php" style="color: #e5c060; text-decoration: underline;">បង្ហាញទាំងអស់វិញ</a></p>
                <?php endif; ?>
            </div>
        </div>
    </header>

    <?php if(empty($search) && $best_result->num_rows > 0): ?>
    <section class="best-seller-section">
        <h2 class="best-seller-title" data-aos="fade-up">👑 <span>Best</span> Sellers</h2>
        
        <div class="custom-product-grid" data-aos="fade-up" data-aos-delay="200">
            <?php while ($best_row = $best_result->fetch_assoc()): ?>
                <div class="custom-card" style="border: 1px solid #e5c060;"> 
                    <span class="custom-badge">Top Seller</span>
                    <span class="tag-hot-luxury"><i class="fas fa-fire"></i> លក់ដាច់ខ្លាំង</span>
                    
                    <a href="products_details.php?id=<?php echo $best_row['id']; ?>" style="text-decoration: none; color: inherit; display: block;">
                        <div class="custom-img-container">
                            <img src="images/<?php echo $best_row['image']; ?>" alt="<?php echo $best_row['name']; ?>">
                        </div>
                        <div class="custom-card-info" style="padding: 20px 15px 10px 15px; text-align: center;">
                            <div class="rating-stars">
                                <i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i>
                                <span style="color: #7f8c8d; font-size: 0.75rem;">(48)</span>
                            </div>
                            <h3><?php echo $best_row['name']; ?></h3>
                            <p class="price">$<?php echo number_format($best_row['price'], 2); ?></p>
                        </div>
                    </a>
                    
                    <button class="add-btn buy-now-btn" data-id="<?php echo $best_row['id']; ?>">
                        <i class="fas fa-bolt"></i> កុម្ម៉ង់ទិញភ្លាមៗ
                    </button>
                
                </div>
            <?php endwhile; ?>
        </div>
    </section>
    <?php endif; ?>

    <section class="collection" style="padding: 80px 8%;">
        <h2 data-aos="fade-up">
            <?php echo !empty($search) ? "Search Results" : "Our Signature Collection"; ?>
        </h2>
        
        <p style="text-align: center; color: #7f8c8d; font-family: 'Kantumruy Pro', sans-serif; margin-bottom: 40px; font-size: 0.95rem;" data-aos="fade-up" data-aos-delay="100">
            <i class="fas fa-boxes" style="color: #e5c060; margin-right: 5px;"></i> 
            មានអង្ករសម្រាំងចំនួន <strong><?php echo $total_products; ?></strong> ប្រភេទកំពុងបង្ហាញជូន
        </p>

        <div class="custom-product-grid" data-aos="fade-up" data-aos-delay="200">
            <?php 
            if ($total_products > 0):
                while ($row = $result->fetch_assoc()): 
            ?>
                <div class="custom-card">
                    <a href="products_details.php?id=<?php echo $row['id']; ?>" style="text-decoration: none; color: inherit; display: block;">
                        <span class="custom-badge">Premium</span>
                        <div class="custom-img-container">
                            <img src="images/<?php echo $row['image']; ?>" alt="<?php echo $row['name']; ?>">
                        </div>
                        <div class="custom-card-info" style="padding: 20px 15px 10px 15px; text-align: center;">
                            <div class="rating-stars">
                                <i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star-half-alt"></i>
                                <span style="color: #7f8c8d; font-size: 0.75rem;">(25)</span>
                            </div>
                            <h3><?php echo $row['name']; ?></h3>
                            <p class="price">$<?php echo number_format($row['price'], 2); ?></p>
                        </div>
                    </a>
                    <button class="add-btn" data-id="<?php echo $row['id']; ?>">
                        <i class="fas fa-cart-plus"></i> Add to Cart
                    </button>
                </div>
            <?php 
                endwhile; 
            else: 
            ?>
                <div style="grid-column: 1 / -1; text-align: center; padding: 60px 20px;">
                    <i class="fas fa-search-minus" style="font-size: 4.5rem; color: #dddddd; margin-bottom: 20px;"></i>
                    <h3 style="color: #666; font-family: 'Kantumruy Pro', sans-serif; font-weight: 400;">សុំទោស! មិនមានអង្ករឈ្មោះ "<?php echo htmlspecialchars($search); ?>" ទេ។</h3>
                    <a href="index.php" style="margin-top: 25px; display: inline-block; padding: 12px 30px; background: #e5c060; color: #2c1e1a; text-decoration: none; border-radius: 30px; font-family: 'Kantumruy Pro', sans-serif; font-weight: bold;">មើលផលិតផលទាំងអស់វិញ</a>
                </div>
            <?php endif; ?>
        </div>
    </section>

    <section class="features" style="background: linear-gradient(135deg, #2c1e1a 0%, #1a100e 100%); color: white; padding: 80px 10%; border-top: 3px solid #e5c060;">
        <h2 style="text-align: center; margin-bottom: 50px; font-family: 'Playfair Display', serif; font-size: 2.3rem;" data-aos="zoom-in">Why Choose Angkor Rice?</h2>
        <div class="feature-items" style="display: flex; flex-wrap: wrap; justify-content: space-around; gap: 30px; text-align: center;">
            
            <div class="item" data-aos="fade-up" data-aos-delay="100" style="flex: 1; min-width: 200px;">
                <div class="icon" style="font-size: 3.2rem; margin-bottom: 15px; color: #e5c060;"><i class="fas fa-seedling"></i></div>
                <h3 style="font-family: 'Playfair Display', serif; margin-bottom: 8px; color: #e5c060;">100% Natural</h3>
                <p style="font-family: 'Kantumruy Pro', sans-serif; color: #ddd; font-size: 0.95rem;">ធម្មជាតិពិតៗ ១០០% គ្មានសារធាតុគីមី</p>
            </div>

            <div class="item" data-aos="fade-up" data-aos-delay="150" style="flex: 1; min-width: 200px;">
                <div class="icon" style="font-size: 3.2rem; margin-bottom: 15px; color: #e5c060;"><i class="fas fa-shipping-fast"></i></div>
                <h3 style="font-family: 'Playfair Display', serif; margin-bottom: 8px; color: #e5c060;">Fast Delivery</h3>
                <p style="font-family: 'Kantumruy Pro', sans-serif; color: #ddd; font-size: 0.95rem;">សេវាកម្មដឹកជញ្ជូនរហ័សទាន់ចិត្តទូទាំងប្រទេស</p>
            </div>

            <div class="item" data-aos="fade-up" data-aos-delay="200" style="flex: 1; min-width: 200px;">
                <div class="icon" style="font-size: 3.2rem; margin-bottom: 15px; color: #e5c060;"><i class="fas fa-hand-holding-usd"></i></div>
                <h3 style="font-family: 'Playfair Display', serif; margin-bottom: 8px; color: #e5c060;">តម្លៃសមរម្យបំផុត</h3>
                <p style="font-family: 'Kantumruy Pro', sans-serif; color: #ddd; font-size: 0.95rem;">តម្លៃត្រឹមត្រូវនិងយុត្តិធម៌ ចេញផ្ទាល់ពីម៉ាស៊ីនកិនស្រូវ</p>
            </div>

            <div class="item" data-aos="fade-up" data-aos-delay="250" style="flex: 1; min-width: 200px;">
                <div class="icon" style="font-size: 3.2rem; margin-bottom: 15px; color: #e5c060;"><i class="fas fa-users"></i></div>
                <h3 style="font-family: 'Playfair Display', serif; margin-bottom: 8px; color: #e5c060;">គាំទ្រកសិករខ្មែរ</h3>
                <p style="font-family: 'Kantumruy Pro', sans-serif; color: #ddd; font-size: 0.95rem;">រួមចំណែកជួយដល់សហគមន៍កសិកម្មក្នុងស្រុក</p>
            </div>

            <div class="item" data-aos="fade-up" data-aos-delay="300" style="flex: 1; min-width: 200px;">
                <div class="icon" style="font-size: 3.2rem; margin-bottom: 15px; color: #e5c060;"><i class="fas fa-shield-alt"></i></div>
                <h3 style="font-family: 'Playfair Display', serif; margin-bottom: 8px; color: #e5c060;">Best Quality</h3>
                <p style="font-family: 'Kantumruy Pro', sans-serif; color: #ddd; font-size: 0.95rem;">គុណភាពល្អប្រណីត ឆ្លងកាត់ការសម្រិតសម្រាំង</p>
            </div>

        </div>
    </section>

    <section class="stat-section" data-aos="fade-up">
        <div class="stat-grid">
            <div class="stat-item">
                <h2>៥,០០០+</h2>
                <p>🤩 អតិថិជនជឿជាក់</p>
            </div>
            <div class="stat-item">
                <h2>១០+</h2>
                <p>🤝 សហគមន៍ដៃគូ</p>
            </div>
            <div class="stat-item">
                <h2>២០+</h2>
                <p>🌾 ប្រភេទអង្ករសម្រាំង</p>
            </div>
            <div class="stat-item">
                <h2>៥០+ តោន</h2>
                <p>🚛 ផ្គត់ផ្គង់ជោគជ័យ</p>
            </div>
        </div>
    </section>

<?php include("footer.php"); ?>

<script src="https://unpkg.com/aos@next/dist/aos.js"></script>
<script>
    AOS.init({
        offset: 100, 
        once: true   
    });
</script>

</body>
</html>