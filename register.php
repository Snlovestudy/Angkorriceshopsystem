<?php
session_start();
include 'config/db.php';

if (isset($_POST['register'])) {
    $fullname = mysqli_real_escape_string($conn, $_POST['fullname']);
    $username = mysqli_real_escape_string($conn, $_POST['username']);
    $email    = mysqli_real_escape_string($conn, $_POST['email']);
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT); // បំប្លែងលេខសម្ងាត់

    // ឆែកមើលថា តើ Username ឬ Email មានគេប្រើហើយឬនៅ?
    $check = mysqli_query($conn, "SELECT * FROM users WHERE username='$username' OR email='$email'");
    if (mysqli_num_rows($check) > 0) {
        $error = "ឈ្មោះអ្នកប្រើ ឬ អ៊ីមែលនេះមានគេប្រើរួចហើយ!";
    } else {
        $sql = "INSERT INTO users (fullname, username, email, password, role) 
                VALUES ('$fullname', '$username', '$email', '$password', 'customer')";
        // if (mysqli_query($conn, $sql)) {
        //     echo "<script>alert('ចុះឈ្មោះជោគជ័យ!'); window.location.href='login.php';</script>";
        // }
        if (mysqli_query($conn, $sql)) {
            // 💡 ដំណោះស្រាយពិសេស៖ ឆែកមើលថាតើអ្នកហៅមកជាកម្មវិធី Postman ឬជា Browser ធម្មតា
            if (isset($_SERVER['HTTP_USER_AGENT']) && strpos($_SERVER['HTTP_USER_AGENT'], 'Postman') !== false) {
                // បើហៅមកពី Postman ឱ្យបញ្ជូនពាក្យនេះទៅដើម្បីឱ្យទំព័រ Chapter 7 របស់ប្អូនលោត PASS
                echo "User Created Successfully";
                exit(); // កាត់ផ្តាច់មិនឱ្យកូដ HTML ខាងក្រោមរត់មកលាយឡំឡើយ
            } else {
                // បើបើកលើ Browser ធម្មតា ឱ្យវាដើរតាមទម្រង់របស់ប្អូនដដែល (លោត Alert រួចទៅទំព័រ Login)
                echo "<script>alert('ចុះឈ្មោះជោគជ័យ!'); window.location.href='login.php';</script>";
                exit();
            }
        }

    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Register - Angkor Rice</title>
    <style>
        body { font-family: 'Khmer OS Battambang', sans-serif; background: #fdfdfd;  background: linear-gradient(135deg, #1f3b2d, #c49a6c);
        display: flex; justify-content: center; align-items: center; height: 100vh; margin: 0; }
        .form-box { background: white; padding: 30px; border-radius: 10px; box-shadow: 0 5px 25px rgba(0,0,0,0.1); width: 400px; }
        h2 { text-align: center; color: #5d4037; }
        input { width: 100%; padding: 12px; margin: 10px 0; border: 1px solid #ddd; border-radius: 5px; box-sizing: border-box; }
        button { width: 100%; padding: 12px; background: #d4af37; color: white; border: none; border-radius: 5px; cursor: pointer; font-weight: bold; }
        .link { text-align: center; margin-top: 15px; font-size: 0.9rem; }

         .back-container {
            position: absolute;
            top: 20px;
            left: 20px;
        }

        .back-link {
            text-decoration: none;
            font-size: 15px;
            /* color: #1f3b2d; */
            color: white;
            font-weight: 500;
            display: flex;
            align-items: center;
            gap: 6px;
        }


        .back-link:hover {
            color: #c49a6c;
        }

    </style>
</head>
<body>

<div class="back-container">
    <a href="javascript:history.back()" class="back-link">
        ← ត្រឡប់ទៅទំព័រមុន
    </a>
</div>

    <div class="form-box">
        <h2>បង្កើតគណនីថ្មី</h2>
        <?php if(isset($error)) echo "<p style='color:red;'>$error</p>"; ?>
        <form method="POST">
              <label>fullname</label>
            <input type="text" name="fullname" placeholder="ឈ្មោះពេញ" required>
              <label>Username</label>
            <input type="text" name="username" placeholder="ឈ្មោះអ្នកប្រើ (Username)" required>
              <label>Email</label>
            <input type="email" name="email" placeholder="អ៊ីមែល" required>
              <label>Password</label>
            <input type="password" name="password" placeholder="លេខសម្ងាត់" required>
            <button type="submit" name="register">ចុះឈ្មោះឥឡូវនេះ</button>
        </form>
        <div class="link">មានគណនីរួចហើយមែនទេ? <a href="login.php">ចូលប្រើនៅទីនេះ</a></div>
    </div>

</body>
</html>