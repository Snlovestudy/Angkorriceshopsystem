<?php 
ini_set('display_errors', 0); // 
// ១. បើក session ដោយសុវត្ថិភាព មិនឱ្យជាន់គ្នាបង្កកំហុស Call Stack ឡើយ
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// ២. ភ្ជាប់ Database
include("config/db.php");

$success_msg = "";
$error_msg = "";

// ៣. ឆែកថាមានការចុច Button ដែរឬទេ
if (isset($_POST['send_message'])) {
    
    // ៤. ឆែកមើលថា តើ User បាន Login ឬនៅ? 
    if (isset($_SESSION['user_id'])) {
        
        $user_id = $_SESSION['user_id'];
        $subject = mysqli_real_escape_string($conn, $_POST['subject']);
        $message = mysqli_real_escape_string($conn, $_POST['message']);

        $sql = "INSERT INTO messages (user_id, subject, message) VALUES ('$user_id', '$subject', '$message')";
        
        if (mysqli_query($conn, $sql)) {
            $success_msg = "សាររបស់អ្នកត្រូវបានផ្ញើជោគជ័យ! យើងនឹងទាក់ទងទៅវិញឆាប់ៗ។";
        } else {
            $error_msg = "មានបញ្ហាបច្ចេកទេស Database: " . mysqli_error($conn);
        }
        
    } else {
        $error_msg = "សូមចូលប្រើប្រាស់ (Login) ជាមុនសិន ទើបអាចផ្ញើសារបាន។";
    }
}
?>
<!DOCTYPE html>
<html lang="km">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contact Us - Angkor Rice</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Kantumruy+Pro:wght@300;400;700&family=Playfair+Display:wght@700&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Kantumruy Pro', sans-serif;
            background-color: #fcfcfc;
            color: #333;
        }
        .contact-container { 
            max-width: 1200px; 
            margin: 40px auto 80px; 
            padding: 0 20px; 
            display: grid; 
            grid-template-columns: 1.2fr 1fr; /* រៀបជួរឱ្យសមាមាត្រស្អាតជាងមុន */
            gap: 50px; 
            align-items: start;
        }
        .contact-form { 
            background: white; 
            padding: 40px; 
            border-radius: 16px; 
            box-shadow: 0 10px 30px rgba(0,0,0,0.05); 
            border: 1px solid #f1f1f1;
        }
        .form-group { margin-bottom: 22px; }
        .form-group label { 
            display: block; 
            margin-bottom: 9px; 
            font-weight: 700; 
            color: #5d4037; 
            font-size: 0.95rem;
        }
        .form-group input, .form-group textarea { 
            width: 100%; 
            padding: 14px; 
            border: 1px solid #e2e2e2; 
            border-radius: 10px; 
            outline: none; 
            box-sizing: border-box; 
            font-family: 'Kantumruy Pro', sans-serif;
            font-size: 0.95rem;
            transition: all 0.3s ease;
            background: #fcfcfc;
        }
        /* បន្ថែម Effect ពេល User ឃ្លីកលើប្រអប់ Input ឱ្យឡើងពណ៌មាសប្រណីត */
        .form-group input:focus, .form-group textarea:focus {
            border-color: #d4af37;
            background: #fff;
            box-shadow: 0 0 0 4px rgba(212, 175, 55, 0.1);
        }
        .submit-btn { 
            background: #5d4037; /* ប្តូរមកពណ៌ត្នោតកាហ្វេដើម្បីឱ្យស៊ីជាមួយប្រេនអង្ករ */
            color: white; 
            border: none; 
            padding: 16px 30px; 
            border-radius: 10px; 
            cursor: pointer; 
            font-size: 1rem; 
            width: 100%; 
            font-weight: bold;
            font-family: 'Kantumruy Pro', sans-serif;
            transition: 0.3s ease; 
            display: flex;
            justify-content: center;
            align-items: center;
            gap: 10px;
        }
        .submit-btn:hover { 
            background: #d4af37; /* ដាក់ម៉ៅស៍ពីលើឡើងពណ៌មាស */
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(212, 175, 55, 0.3);
        }
        .alert { padding: 15px; margin-bottom: 25px; border-radius: 10px; text-align: center; font-weight: bold; font-size: 0.95rem; }
        .alert-success { background: #d4edda; color: #155724; border: 1px solid #c3e6cb; }
        .alert-error { background: #f8d7da; color: #721c24; border: 1px solid #f5c6cb; }
        
        /* ស្តាយសម្រាប់ព័ត៌មានលម្អិតខាងស្តាំ */
        .contact-info {
            background: #fff;
            padding: 40px;
            border-radius: 16px;
            border: 1px solid #f1f1f1;
            box-shadow: 0 10px 30px rgba(0,0,0,0.03);
        }
        .info-item {
            display: flex;
            align-items: center;
            gap: 15px;
            margin-bottom: 20px;
            font-size: 1rem;
        }
        .info-item i {
            color: #d4af37;
            font-size: 1.2rem;
            width: 25px;
        }

        @media (max-width: 992px) { .contact-container { grid-template-columns: 1fr; gap: 30px; } }
    </style>
</head>
<body>

<?php include("header.php")?>

<section class="contact-section" id="contact">
    <h2 style="text-align: center; margin-top: 50px; font-family: 'Playfair Display', serif; font-size: 2.5rem; color: #5d4037;">Contact Us</h2>
    <p style="text-align: center; color: #888; margin-top: -15px; margin-bottom: 40px;">មានចម្ងល់ ឬសំណួរផ្សេងៗ? ផ្ញើសារមកកាន់យើងខ្ញុំឥឡូវនេះ</p>
    
    <div class="contact-container">

        <div class="contact-form">
            <?php if($success_msg): ?>
                <div class="alert alert-success"><i class="fas fa-check-circle"></i> <?php echo $success_msg; ?></div>
            <?php endif; ?>

            <?php if($error_msg): ?>
                <div class="alert alert-error"><i class="fas fa-exclamation-circle"></i> <?php echo $error_msg; ?></div>
            <?php endif; ?>

            <form method="POST">
                <div class="form-group">
                    <label>ប្រធានបទ</label>
                    <input type="text" name="subject" placeholder="តើអ្នកចង់សួរអំពីអ្វី?" required>
                </div>
                <div class="form-group">
                    <label>សាររបស់អ្នក</label>
                    <textarea name="message" rows="6" placeholder="សរសេរសារលម្អិតនៅទីនេះ..." required></textarea>
                </div>
                <button type="submit" name="send_message" class="submit-btn">
                    <i class="fas fa-paper-plane"></i> ផ្ញើសារឥឡូវនេះ
                </button>
            </form>
        </div>

        <div class="contact-info">
            <div style="display: flex; gap: 15px; margin-bottom: 25px;">
                <img src="https://images.unsplash.com/photo-1534536281715-e28d76689b4d?auto=format&fit=crop&q=80&w=600" alt="Contact" style="width: 50%; height: 140px; border-radius: 12px; object-fit: cover; box-shadow: 0 5px 15px rgba(0,0,0,0.05);">
                <img src="https://images.unsplash.com/photo-1423666639041-f56000c27a9a?auto=format&fit=crop&q=80&w=600" alt="Contact" style="width: 50%; height: 140px; border-radius: 12px; object-fit: cover; box-shadow: 0 5px 15px rgba(0,0,0,0.05);">
            </div>
            
            <p style="color: #666; line-height: 1.6; margin-bottom: 25px;">ប្រសិនបើអ្នកមានចម្ងល់ ឬចង់កុម្ម៉ង់អង្ករក្នុងបរិមាណច្រើន (បោះដុំ) សូមទាក់ទងមកយើងខ្ញុំតាមរយៈព័ត៌មានខាងក្រោម៖</p>
            
            <div class="info-item">
                <i class="fas fa-map-marker-alt"></i>
                <span><strong>អាសយដ្ឋាន:</strong> ផ្លូវលេខ ១២៣, ភ្នំពេញ, កម្ពុជា</span>
            </div>
            <div class="info-item">
                <i class="fas fa-phone-alt"></i>
                <span><strong>ទូរស័ព្ទ:</strong> +855 12 345 678</span>
            </div>
            <div class="info-item">
                <i class="fas fa-envelope"></i>
                <span><strong>អ៊ីមែល:</strong> info@angkorrice.com</span>
            </div>
            
            <div style="margin-top: 35px; padding-top: 20px; border-top: 1px dashed #eee;">
                <h3 style="color: #5d4037; font-size: 1.2rem; margin-bottom: 12px;"><i class="fas fa-clock" style="color: #d4af37;"></i> ម៉ោងធ្វើការ</h3>
                <p style="margin: 6px 0; color: #555;">ច័ន្ទ - សុក្រ: <span style="color: #333; font-weight: bold;">8:00 AM - 5:00 PM</span></p>
                <p style="margin: 6px 0; color: #555;">សៅរ៍: <span style="color: #333; font-weight: bold;">8:00 AM - 12:00 PM</span></p>
            </div>
        </div>
    </div>
</section>

<?php include("footer.php") ?>
</body>
</html>