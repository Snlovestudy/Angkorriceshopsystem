<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">

<?php
session_start();
// រាប់ចំនួនទំនិញក្នុងកន្ត្រក
$cart_count = isset($_SESSION['cart']) ? count($_SESSION['cart']) : 0;
?>

<style>
  

#cart-count {
    position: absolute;
    top: -10px;
    right: -10px;
    background: #e74c3c;
    color: white;
    font-size: 0.7rem;
    padding: 2px 6px;
    border-radius: 50%;
    font-weight: bold;
}

.nav-links {
    display: flex;
    list-style: none;
    gap: 20px;
    margin: 0;
    padding: 0;
}

.nav-links li a {
    text-decoration: none;
    color: #5d4037;
    font-weight: 500;
    transition: color 0.3s;
}

.nav-links li a:hover,
.nav-links li a.active { color: #e67e22; }

.nav-icons {
    display: flex;
    align-items: center;
    gap: 15px;
    position: relative;
}
.nav-icons a { text-decoration: none; font-size: 1.2rem; color: #5d4037; }

/* Menu toggle (mobile) */
.menu-toggle {
    display: none;
    font-size: 1.5rem;
    cursor: pointer;
    color: #5d4037;
}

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


</style>

<nav class="navbar">
    <div class="logo">🌾 ANGKOR RICE</div>

    <!-- Navigation Links -->
    <ul class="nav-links" id="navLinks">
        <li><a href="index.php" class="active">Home</a></li>
        <li><a href="products.php">Products</a></li>
        <li><a href="about.php">About Us</a></li>
        <li><a href="cotact.php">Contact</a></li>
    </ul>

    <!-- Icons -->
    <div class="nav-icons">
        <a href="#">🔍</a>
        <a href="cart.php" style="position: relative;">
            🛒 <span id="cart-count"><?php echo $cart_count; ?></span>
        </a>

        <?php if(isset($_SESSION['user_id'])): ?>
            <a href="user_profile.php" style="font-weight: bold; text-decoration:none; color: #5d4037;">
                <i class="fas fa-user-circle"></i> Profile (<?php echo $_SESSION['user_name']; ?>)
            </a>
            <span>|</span>
            <a href="logout.php"  style="text-decoration: none; color: red;">ចាកចេញ</a>
        <?php else: ?>
            <a href="login.php" style="color:black">ចូលប្រើ</a> | <a href="register.php" style="color:black">ចុះឈ្មោះ</a>
        <?php endif; ?>

        <!-- Menu toggle button -->
        <div class="menu-toggle" id="mobile-menu">
            <i class="fas fa-bars"></i>
        </div>
    </div>
</nav>

<div id="preloader">
    <div class="loader-content">
        <div class="rice-spinner"></div>
        <p>🌾 កំពុងផ្ទុកទិន្នន័យ Angkor Rice...</p>
    </div>
</div>

<script>
    window.addEventListener('load', function() {
        var preloader = document.getElementById('preloader');
        // ឱ្យវាថយចុះភាពច្បាស់បន្តិចម្ដងៗ (Fade Out)
        preloader.style.opacity = '0';
        setTimeout(function() {
            preloader.style.display = 'none';
        }, 500); // ០.៥ វិនាទីក្រោយមកបាត់ទាំងស្រុង
    });
</script>



<script>
   const mobileMenu = document.getElementById('mobile-menu');
const navLinks = document.getElementById('navLinks');

mobileMenu.addEventListener('click', () => {
    navLinks.classList.toggle('active');

    // ប្តូររូប Icon ពី Bars ទៅ X
    const icon = mobileMenu.querySelector('i');
    icon.classList.toggle('fa-bars');
    icon.classList.toggle('fa-times');
});
</script>