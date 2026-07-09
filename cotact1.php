<?php 
include("config/db.php");

$success_msg = "";
$error_msg = "";

if (isset($_POST['send_message'])) {
    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $subject = mysqli_real_escape_string($conn, $_POST['subject']);
    $message = mysqli_real_escape_string($conn, $_POST['message']);

    $sql = "INSERT INTO messages (name, email, subject, message) VALUES ('$name', '$email', '$subject', '$message')";
    
    if (mysqli_query($conn, $sql)) {
        $success_msg = "សាររបស់អ្នកត្រូវបានផ្ញើជោគជ័យ! យើងនឹងទាក់ទងទៅវិញឆាប់ៗ។";
    } else {
        $error_msg = "មានបញ្ហាបច្ចេកទេស! សូមព្យាយាមម្តងទៀត។";
    }
}
?>
<link rel="stylesheet" href="style.css">
 <link href="https://fonts.googleapis.com/css2?family=Kantumruy+Pro:wght@300;400;700&family=Playfair+Display:wght@700&display=swap" rel="stylesheet">
<style>
        .contact-container { max-width: 1200px; margin: 50px auto; padding: 0 20px; display: grid; grid-template-columns: 1fr 1.5fr; gap: 40px; }
        .contact-info { background: #5d4037; color: white; padding: 40px; border-radius: 15px; }
        .contact-form { background: white; padding: 40px; border-radius: 15px; box-shadow: 0 5px 20px rgba(0,0,0,0.1); }
        .form-group { margin-bottom: 20px; }
        .form-group label { display: block; margin-bottom: 8px; font-weight: bold; }
        .form-group input, .form-group textarea { width: 100%; padding: 12px; border: 1px solid #ddd; border-radius: 8px; outline: none; }
        .submit-btn { background: #d4af37; color: white; border: none; padding: 15px 30px; border-radius: 8px; cursor: pointer; font-size: 1rem; width: 100%; transition: 0.3s; }
        .submit-btn:hover { background: #b8962d; }
        .alert { padding: 15px; margin-bottom: 20px; border-radius: 8px; text-align: center; }
        .alert-success { background: #d4edda; color: #155724; }
        @media (max-width: 768px) { .contact-container { grid-template-columns: 1fr; } }
</style>

 <?php include("header.php")?>

<section class="contact-section" id="contact">
    <h2>Contact Us</h2>
    <div class="contact-wrapper">

        <div class="contact-form">

        <?php if($success_msg): ?>
            <div class="alert alert-success"><?php echo $success_msg; ?></div>
        <?php endif; ?>

        <form method="POST">
            <div class="form-group">
                <label>ឈ្មោះពេញ</label>
                <input type="text" name="name" placeholder="បញ្ចូលឈ្មោះរបស់អ្នក" required>
            </div>
            <div class="form-group">
                <label>អ៊ីមែល</label>
                <input type="email" name="email" placeholder="បញ្ចូលអ៊ីមែល" required>
            </div>
            <div class="form-group">
                <label>ប្រធានបទ</label>
                <input type="text" name="subject" placeholder="តើអ្នកចង់សួរអំពីអ្វី?">
            </div>
            <div class="form-group">
                <label>សាររបស់អ្នក</label>
                <textarea name="message" rows="5" placeholder="សរសេរសារនៅទីនេះ..." required></textarea>
            </div>
            <button type="submit" name="send_message" class="submit-btn">ផ្ញើសារឥឡូវនេះ</button>
        </form>
         <!-- 
            <input type="text" placeholder="Your Name">
            <input type="email" placeholder="Your Email">
            <textarea placeholder="Your Message" rows="5"></textarea>
            <button class="send-btn">Send Message</button> -->
        </div>


        <div class="contact-map">
            <div class="map-placeholder">
                <div class="cotact" style="display: flex">
                     <img src="https://st3.depositphotos.com/1518767/14768/i/450/depositphotos_147688917-stock-photo-contact-me-text-with-drawings.jpg" alt="" style="width: 50%">
                <img src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcQW2LJHR6EYdaC31xTfsIcbzNX4lGQlxlTxXw&s" alt="" style="width:50%">
                </div>
                <p style="margin-bottom: 30px;">ប្រសិនបើអ្នកមានចម្ងល់ ឬចង់កុម្ម៉ង់អង្ករក្នុងបរិមាណច្រើន សូមទាក់ទងមកយើងខ្ញុំតាមរយៈព័ត៌មានខាងក្រោម៖</p>
                <p><i class="fas fa-map-marker-alt"></i> អាសយដ្ឋាន: ផ្លូវលេខ ១២៣, ភ្នំពេញ, កម្ពុជា</p>
                <p><i class="fas fa-phone"></i>Phone: +855 12 345 678</p>
                <p><i class="fas fa-envelope"></i>Email: info@angkorrice.com</p>
                <!-- <p>📍 អាសយដ្ឋាន៖ ផ្ទះលេខ ៨៨, ផ្លូវសុធារស, ភ្នំពេញ</p>
                <p>📧 Email: info@angkorrice.com</p>
                <p>📞 Phone: 012 345 678 / 098 765 432</p> -->
                <div style="margin-top: 40px;">
                    <h3>ម៉ោងធ្វើការ</h3>
                    <p>ច័ន្ទ - សុក្រ: 8:00 AM - 5:00 PM</p>
                    <p>សៅរ៍: 8:00 AM - 12:00 PM</p>
                </div>
            </div>
        </div>
    </div>
</section>

<?php include("footer.php") ?>