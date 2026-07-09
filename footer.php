<section class="testimonials">
        <h2>What Our Customers Say</h2>
        <div class="testimonial-content">
            <img src="https://images.unsplash.com/photo-1544005313-94ddf0286df2?auto=format&fit=crop&q=80&w=150" alt="Srey Pov" class="customer-img">
            <blockquote>
                "ពិតជាអង្ករដែលមានគុណភាពខ្ពស់ ធំក្លិនឈ្ងុយ និងទន់ឆ្ងាញ់ខ្លាំងណាស់!"
            </blockquote>
            <p class="customer-name">— Srey Pov</p>
            <div class="dots">
                <span></span><span class="active"></span><span></span><span></span>
            </div>
        </div>
    </section>

  <style>
    .main-footer {
        background: #111;
        color: #fff;
        padding: 60px 0 20px;
        font-family: 'Kantumruy Pro', sans-serif;
    }

    .footer-container {
        max-width: 1200px;
        margin: 0 auto;
        display: grid;
        /* បែងចែកជា ៤ Column លើកុំព្យូទ័រ */
        grid-template-columns: 1.5fr 1fr 1fr 1fr;
        gap: 40px;
        padding: 0 20px;
    }

    .footer-col h4 {
        color: #d4af37;
        margin-bottom: 20px;
        font-size: 1.1rem;
        border-bottom: 2px solid #d4af37;
        display: inline-block;
        padding-bottom: 5px;
    }

    .footer-col ul {
        list-style: none;
        padding: 0;
        margin: 0;
    }

    .footer-col ul li {
        margin-bottom: 10px;
    }

    .footer-col ul li a {
        color: #bbb;
        text-decoration: none;
        font-size: 0.9rem;
        transition: 0.3s;
    }

    .footer-col ul li a:hover {
        color: #d4af37;
        padding-left: 5px;
    }

    .footer-col p, .footer-col div {
        color: #bbb;
        font-size: 0.9rem;
        line-height: 1.6;
    }

    .social-icons a {
        color: #fff;
        font-size: 1.2rem;
        margin-right: 15px;
        transition: 0.3s;
    }

    .social-icons a:hover {
        color: #d4af37;
    }

    /* === ផ្នែក Responsive (សំខាន់បំផុត) === */
    
    /* សម្រាប់ Tablet (អេក្រង់មធ្យម) */
    @media (max-width: 992px) {
        .footer-container {
            grid-template-columns: 1fr 1fr; /* ប្តូរមកសល់ ២ Column */
        }
    }

    /* សម្រាប់ទូរស័ព្ទ (អេក្រង់តូច) */
    @media (max-width: 576px) {
        .footer-container {
            grid-template-columns: 1fr; /* ប្តូរមកសល់ ១ Column (រៀបជួរដេក) */
            text-align: center; /* ដាក់អក្សរនៅកណ្តាលឱ្យស្អាតលើទូរស័ព្ទ */
        }
        
        .footer-col h4 {
            display: block;
            width: fit-content;
            margin: 0 auto 20px;
        }

        .social-icons {
            justify-content: center;
        }
    }
</style>

<footer class="main-footer">
    <div class="footer-container">
        
        <div class="footer-col">
            <div class="footer-logo" style="font-size: 1.5rem; font-weight: bold; color: #d4af37; margin-bottom: 20px;">
                🌾 ANGKOR RICE
            </div>
            <p>
                យើងផ្តល់ជូននូវអង្ករដែលមានគុណភាពខ្ពស់បំផុតពីទឹកដីកម្ពុជា។ គុណភាព និងទំនុកចិត្តគឺជាចម្បងរបស់យើង។
            </p>
            <div class="social-icons" style="margin-top: 20px;">
                <a href="#"><i class="fab fa-facebook-f"></i></a>
                <a href="#"><i class="fab fa-instagram"></i></a>
                <a href="#"><i class="fab fa-telegram"></i></a>
            </div>
        </div>
        
        <div class="footer-col">
            <h4>Quick Links</h4>
            <ul>
                <li><a href="index.php">Home</a></li>
                <li><a href="products.php">Products</a></li>
                <li><a href="about.php">About Us</a></li>
                <li><a href="contact.php">Contact</a></li>
            </ul>
        </div>

        <div class="footer-col">
            <h4>Contact Info</h4>
            <p>📍 ផ្លូវលេខ ១២៣, ភ្នំពេញ, កម្ពុជា</p>
            <p>📞 +855 12 345 678</p>
        </div>

        <div class="footer-col">
            <h4>Follow Us</h4>
            <div style="font-weight: bold; color: #d4af37;">
                <a href="#" style="color: #d4af37; text-decoration: none;">FB</a> | 
                <a href="#" style="color: #d4af37; text-decoration: none;">IG</a> | 
                <a href="#" style="color: #d4af37; text-decoration: none;">TG</a>
            </div>
        </div>
    </div>

    <div style="text-align: center; margin-top: 50px; padding-top: 20px; border-top: 1px solid #333; color: #666; font-size: 0.8rem;">
        &copy; 2024 Angkor Rice. All Rights Reserved.
    </div>
</footer>


    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
$(document).ready(function() {
    $('.add-btn').click(function(e) {
        e.preventDefault();
        
        // ចាប់យក ID ពី Attribute របស់ប៊ូតុង (អ្នកត្រូវថែម data-id ក្នុងប៊ូតុងសិន)
        var productId = $(this).data('id');

        $.ajax({
            url: 'add_to_cart.php',
            method: 'POST',
            data: { product_id: productId },
            success: function(response) {
                // បច្ចុប្បន្នភាពលេខលើកន្ត្រក
                $('#cart-count').text(response);
                alert('បានដាក់ចូលកន្ត្រកហើយ!');
            }
        });
    });
});
</script>