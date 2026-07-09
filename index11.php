
<?php
//session_start();
include "config/db.php";

$products = $conn->query("SELECT * FROM products");

// ១. ចាប់យកពាក្យ Search និងសម្អាតទិន្នន័យដើម្បីសុវត្ថិភាព
$search = isset($_GET['search']) ? mysqli_real_escape_string($conn, $_GET['search']) : '';

// ២. បង្កើត SQL Query តែមួយគត់ (ប្រសិទ្ធភាពខ្ពស់)
if (!empty($search)) {
    // ស្វែងរកតាមឈ្មោះ ឬការពិពណ៌នា
    $sql = "SELECT * FROM products WHERE name LIKE '%$search%' OR description LIKE '%$search%' ORDER BY id DESC";
} else {
    // បង្ហាញផលិតផលទាំងអស់ធម្មតា
    $sql = "SELECT * FROM products ORDER BY id DESC";
}

$result = $conn->query($sql);

?>


<!DOCTYPE html>
<html lang="km">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Angkor Rice - Premium Cambodian Rice</title>
    <link rel="stylesheet" href="style.css">
    <link href="https://fonts.googleapis.com/css2?family=Kantumruy+Pro:wght@300;400;700&family=Playfair+Display:wght@700&display=swap" rel="stylesheet">
</head>
<body>

<?php include("header.php")?>


    <header class="hero">
        <div class="hero-content">
            <h1>Premium <br> Cambodian Rice</h1>
            <p class="khmer-text">ជ្រើសរើសអង្ករដែលល្អបំផុតសម្រាប់សុខភាពគ្រួសារអ្នក</p>

        <div class="search-box-container" style="margin-top: 30px;">
                <form action="index.php" method="GET" class="search-form" style="display: flex; justify-content: center; gap: 0;">
                    <input type="text" name="search" placeholder="ស្វែងរកឈ្មោះអង្ករ..." 
                        value="<?php echo htmlspecialchars($search); ?>"
                        style="padding: 15px 20px; width: 350px; border: none; border-radius: 30px 0 0 30px; outline: none; font-size: 1rem;">
                    
                    <button type="submit" style="padding: 15px 25px; background: #d4af37; color: white; border: none; border-radius: 0 30px 30px 0; cursor: pointer; transition: 0.3s;">
                        <i class="fas fa-search"></i> ស្វែងរក
                    </button>
                </form>
                
                <?php if(!empty($search)): ?>
                    <p style="margin-top: 15px;">លទ្ធផលស្វែងរកសម្រាប់: <strong>"<?php echo htmlspecialchars($search); ?>"</strong> 
                    | <a href="index.php" style="color: #fff; text-decoration: underline;">បង្ហាញទាំងអស់វិញ</a></p>
                <?php endif; ?>
            </div>

            
        </div>
    </header>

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
                <!-- <button class="add-btn">Add to Cart</button> -->
                 <button class="add-btn" data-id="<?php echo $row['id']; ?>">Add to Cart</button>
            </div>
            <?php
          }  
       ?>
            
        </div>
        
        <!-- <button class="view-all"><link rel="stylesheet" href="products.php">View All Products</button> -->
         <!-- <a href="products.php" class="view-all" style="text-decoration: none; display: inline-block;">View All Products</a> -->
          
       </section>

    <section class="features">
        <h2>Why Choose Angkor Rice?</h2>
        <div class="feature-items">
            <div class="item">
                <div class="icon">🌿</div>
                <h3>100% Natural</h3>
                <p>ធម្មជាតិពិតៗ ១០០%</p>
            </div>
            <div class="item">
                <div class="icon">🚚</div>
                <h3>Fast Delivery</h3>
                <p>សេវាកម្មរហ័សទាន់ចិត្ត</p>
            </div>
            <div class="item">
                <div class="icon">🛡️</div>
                <h3>Best Quality</h3>
                <p>គុណភាពខ្ពស់បំផុត</p>
            </div>
        </div>
    </section>



    <?php include("footer.php")?>
</body>
</html>
========================================
<nav class="navbar">
    <div class="logo">🌾 ANGKOR RICE</div>
    <ul class="nav-links">
        <li><a href="index.php" class="active">Home</a></li>
        <li><a href="products.php">Products</a></li>
        <li><a href="about.php">About Us</a></li>
        <!-- <li><a href="Testimonials.php">Testimonials</a></li> -->
        <li><a href="cotact.php">Contact</a></li>
    </ul>

    <div class="nav-icons">
        <a href="#">🔍</a>
        <a href="cart.php" style="text-decoration: none; font-size: 1.5rem;">
        🛒 <span id="cart-count" style="
            position: absolute;
            top: -10px;
            right: -10px;
            background: #e74c3c;
            color: white;
            font-size: 0.7rem;
            padding: 2px 6px;
            border-radius: 50%;
            font-weight: bold; "><?php echo $cart_count; ?></span>
    </a>
   <?php if(isset($_SESSION['user_id'])): ?>
        <a href="user_profile.php" style="text-decoration: none; color: #5d4037; font-weight: bold;">
            <i class="fas fa-user-circle"></i> Profile (<?php echo $_SESSION['user_name']; ?>)
        </a>
        <span style="margin: 0 10px;">|</span>
        <a href="logout.php" style="text-decoration: none; color: red;">ចាកចេញ</a>
    <?php else: ?>
        <a href="login.php" style="color:black">ចូលប្រើ</a> | <a href="register.php" style="color:black">ចុះឈ្មោះ</a>
    <?php endif; ?>


    <div class="menu-toggle" id="mobile-menu">
            <i class="fas fa-bars"></i>
        </div>

    </div>

</nav>
  /* --- Desktop Styles --- */
.menu-toggle {
    display: none; /* លាក់លើ Desktop */
    font-size: 1.5rem;
    cursor: pointer;
    color: #5d4037;
}

/* --- Mobile Responsive Styles --- */
/* ================= Mobile Responsive ================= */
@media (max-width: 768px) {
    .menu-toggle { display: block; }

    .nav-links {
        position: absolute;
        top: 60px;
        left: 0;
        width: 100%;
        flex-direction: column;
        background: #fff;
        text-align: center;
        padding: 0;
        margin: 0;
        overflow: hidden;
        max-height: 0; /* collapse */
        transition: max-height 0.4s ease;
        box-shadow: 0 5px 10px rgba(0,0,0,0.1);
    }

    .nav-links li { margin: 15px 0; }

    .nav-links.active { max-height: 500px; } /* expand when active */
}
========================================

<?php
//session_start(); // បើក session សម្រាប់ cart
include "config/db.php";

// ១. ចាប់យកពាក្យ Search និងសម្អាតទិន្នន័យដើម្បីសុវត្ថិភាព
$search = isset($_GET['search']) ? mysqli_real_escape_string($conn, $_GET['search']) : '';

// ២. បង្កើត SQL Query តែមួយគត់ (ប្រសិទ្ធភាពខ្ពស់)
if (!empty($search)) {
    // ស្វែងរកតាមឈ្មោះ ឬការពិពណ៌នា
    $sql = "SELECT * FROM products WHERE name LIKE '%$search%' OR description LIKE '%$search%' ORDER BY id DESC";
} else {
    // បង្ហាញផលិតផលទាំងអស់ធម្មតា
    $sql = "SELECT * FROM products ORDER BY id DESC";
}

$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="km">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Angkor Rice - Premium Cambodian Rice</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Kantumruy+Pro:wght@300;400;700&family=Playfair+Display:wght@700&display=swap" rel="stylesheet">
</head>
<body>

<?php include("header.php"); ?>

    <header class="hero">
        <div class="hero-content">
            <h1>Premium <br> Cambodian Rice</h1>
            <p class="khmer-text">ជ្រើសរើសអង្ករដែលល្អបំផុតសម្រាប់សុខភាពគ្រួសារអ្នក</p>

            <div class="search-box-container" style="margin-top: 30px;">
                <form action="index.php" method="GET" class="search-form" style="display: flex; justify-content: center; gap: 0;">
                    <input type="text" name="search" placeholder="ស្វែងរកឈ្មោះអង្ករ..." 
                        value="<?php echo htmlspecialchars($search); ?>"
                        style="padding: 15px 20px; width: 350px; border: none; border-radius: 30px 0 0 30px; outline: none; font-size: 1rem;">
                    
                    <button type="submit" style="padding: 15px 25px; background: #d4af37; color: white; border: none; border-radius: 0 30px 30px 0; cursor: pointer; transition: 0.3s;">
                        <i class="fas fa-search"></i> ស្វែងរក
                    </button>
                </form>
                
                <?php if(!empty($search)): ?>
                    <p style="margin-top: 15px;">លទ្ធផលស្វែងរកសម្រាប់: <strong>"<?php echo htmlspecialchars($search); ?>"</strong> 
                    | <a href="index.php" style="color: #fff; text-decoration: underline;">បង្ហាញទាំងអស់វិញ</a></p>
                <?php endif; ?>
            </div>
        </div>
    </header>

    <section class="collection" style="padding: 60px 10%;">
        <h2 style="text-align: center; margin-bottom: 40px; font-family: 'Playfair Display', serif; font-size: 2.5rem;">
            <?php echo !empty($search) ? "Search Results" : "Our Signature Collection"; ?>
        </h2>

        <div class="product-grid">
            <?php 
            if ($result->num_rows > 0):
                while ($row = $result->fetch_assoc()): 
            ?>
                <div class="card">
                    <a href="products_details.php?id=<?php echo $row['id']; ?>" style="text-decoration: none; color: inherit;">
                        <span class="badge">Premium</span>
                        <img src="images/<?php echo $row['image']; ?>" alt="<?php echo $row['name']; ?>" style="width: 100%; height: 250px; object-fit: cover;">

                        <div class="card-info" style="padding: 15px;">
                            <h3 style="margin: 10px 0;"><?php echo $row['name']; ?></h3>
                            <p class="price" style="color: #d4af37; font-weight: bold; font-size: 1.2rem;">$<?php echo number_format($row['price'], 2); ?></p>
                        </div>
                    </a>
                    <button class="add-btn" data-id="<?php echo $row['id']; ?>" style="width: 100%; padding: 12px; background: #5d4037; color: white; border: none; cursor: pointer; border-radius: 0 0 10px 10px; transition: 0.3s;">
                        <i class="fas fa-cart-plus"></i> Add to Cart
                    </button>
                </div>
            <?php 
                endwhile; 
            else: 
            ?>
                <div style="grid-column: 1 / -1; text-align: center; padding: 50px;">
                    <i class="fas fa-search-minus" style="font-size: 4rem; color: #ccc; margin-bottom: 20px;"></i>
                    <h3 style="color: #888;">សុំទោស! មិនមានអង្ករឈ្មោះ "<?php echo htmlspecialchars($search); ?>" ទេ។</h3>
                    <p>សូមសាកល្បងរកមើលឈ្មោះអង្ករផ្សេងទៀត</p>
                    <a href="index.php" class="view-all" style="margin-top: 20px; display: inline-block; padding: 10px 25px; background: #d4af37; color: white; text-decoration: none; border-radius: 5px;">មើលផលិតផលទាំងអស់</a>
                </div>
            <?php endif; ?>
        </div>
    </section>

    <section class="features" >
        <h2 style="text-align: center; margin-bottom: 40px;">Why Choose Angkor Rice?</h2>
        <div class="feature-items" style="display: flex; justify-content: space-around; gap: 20px; text-align: center;">
            <div class="item">
                <div class="icon" style="font-size: 3rem; margin-bottom: 15px;">🌿</div>
                <h3>100% Natural</h3>
                <p>ធម្មជាតិពិតៗ ១០០%</p>
            </div>
            <div class="item">
                <div class="icon" style="font-size: 3rem; margin-bottom: 15px;">🚚</div>
                <h3>Fast Delivery</h3>
                <p>សេវាកម្មរហ័សទាន់ចិត្ត</p>
            </div>
            <div class="item">
                <div class="icon" style="font-size: 3rem; margin-bottom: 15px;">🛡️</div>
                <h3>Best Quality</h3>
                <p>គុណភាពខ្ពស់បំផុត</p>
            </div>
        </div>
    </section>

<?php include("footer.php"); ?>

</body>
</html>