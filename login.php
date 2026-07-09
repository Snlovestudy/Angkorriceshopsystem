<?php
session_start();
include "config/db.php"; // IMPORTANT: connect database

// if ($users['status'] == 'blocked') {
//     echo "🚫 Your account is blocked!";
//     exit();
// }


if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    $email = $_POST['email'];
    $password = $_POST['password'];

    $stmt = $conn->prepare("SELECT * FROM users WHERE email=?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($user = $result->fetch_assoc()) {

        // if (password_verify($password, $user['password'])) {

        //     $_SESSION['user_id'] = $user['id'];
        //     $_SESSION['user_name'] = $user['name'];

        //     $_SESSION['success'] = "ចូលបានជោគជ័យ!";
        //     header("Location:index.php");
        //     exit;
        // }
        if (password_verify($password, $user['password'])) {

            // 💡 ផ្នែកបន្ថែម៖ បើសិនជាហៅមកពីកម្មវិធី Postman ឱ្យវាដាច់កូដ បាញ់ពាក្យជោគជ័យនេះទៅភ្លាម
            if (isset($_SERVER['HTTP_USER_AGENT']) && strpos($_SERVER['HTTP_USER_AGENT'], 'Postman') !== false) {
                echo "Login Successfully";
                exit();
            }

            $_SESSION['user_id'] = $user['id'];
            $_SESSION['user_name'] = $user['name'];

            $_SESSION['success'] = "ចូលបានជោគជ័យ!";
            header("Location:index.php");
            exit;
        } else {
            // បើសិនជាហៅពី Postman តែខុសលេខសម្ងាត់
            if (isset($_SERVER['HTTP_USER_AGENT']) && strpos($_SERVER['HTTP_USER_AGENT'], 'Postman') !== false) {
                echo "Wrong Password!";
                exit();
            }
        }
    } else {
        // បើសិនជាហៅពី Postman តែរកអ៊ីមែលមិនឃើញ
        if (isset($_SERVER['HTTP_USER_AGENT']) && strpos($_SERVER['HTTP_USER_AGENT'], 'Postman') !== false) {
            echo "User Not Found!";
            exit();
        }

    }

    $_SESSION['error'] = "Email ឬ Password មិនត្រឹមត្រូវ!";
}


?>


<!DOCTYPE html>
<html lang="km">
<head>
<meta charset="UTF-8">
<title>Login | Angkor Rice</title>

<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet">

<style>
* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
    font-family: 'Poppins', sans-serif;
}

body {
    height: 100vh;
    background: linear-gradient(135deg, #1f3b2d, #c49a6c);
    display: flex;
    justify-content: center;
    align-items: center;
}

/* CARD */
.auth-container {
    width: 380px;
    background: white;
    border-radius: 12px;
    padding: 30px;
    box-shadow: 0 10px 30px rgba(0,0,0,0.2);
}

/* LOGO */
.logo {
    text-align: center;
    font-size: 22px;
    font-weight: 600;
    color: #1f3b2d;
    margin-bottom: 20px;
}

/* TABS */
.auth-tabs {
    display: flex;
    margin-bottom: 20px;
}

.auth-tabs button {
    flex: 1;
    padding: 10px;
    border: none;
    background: #eee;
    cursor: pointer;
}

.auth-tabs .active {
    background: #1f3b2d;
    color: white;
}

/* FORM */
form label {
    font-size: 14px;
    margin-bottom: 5px;
    display: block;
}

form input {
    width: 100%;
    padding: 10px;
    margin-bottom: 15px;
    border-radius: 6px;
    border: 1px solid #ccc;
}

form input:focus {
    border-color: #1f3b2d;
    outline: none;
}

/* BUTTON */
.submit-btn {
    width: 100%;
    padding: 12px;
    background: #1f3b2d;
    color: white;
    border: none;
    border-radius: 6px;
    cursor: pointer;
    transition: 0.3s;
}

.submit-btn:hover {
    background: #c49a6c;
}

/* ALERT */
.alert {
    position: fixed;
    top: 20px;
    right: 20px;
    padding: 12px 20px;
    border-radius: 6px;
    color: white;
    animation: slide 0.4s ease;
}

.success { background: green; }
.error { background: red; }

@keyframes slide {
    from { transform: translateX(100%); }
    to { transform: translateX(0); }
}

/* BACK */
.back {
    position: absolute;
    top: 20px;
    left: 20px;
    color: white;
    text-decoration: none;
}
</style>
</head>

<body>

<a href="javascript:history.back()" class="back"> ← ត្រឡប់ទៅទំព័រមុន</a>

<!-- ALERT -->
<?php if(isset($_SESSION['success'])): ?>
<div class="alert success"><?= $_SESSION['success']; ?></div>
<?php unset($_SESSION['success']); endif; ?>

<?php if(isset($_SESSION['error'])): ?>
<div class="alert error"><?= $_SESSION['error']; ?></div>
<?php unset($_SESSION['error']); endif; ?>

<div class="auth-container">

    <div class="logo">🌾 ANGKOR RICE</div>

    <div class="auth-tabs">
        <button class="active">Login</button>
        <a href="register.php"><button type="button">Register</button></a>
    </div>

    <form method="POST">

        <label>Email</label>
     <input type="email" name="email" placeholder="អ៊ីមែល" required>

        <label>Password</label>
       <input type="password" name="password" placeholder="លេខសម្ងាត់" required>

        <button class="submit-btn">Login</button>

    </form>

</div>

<script>
setTimeout(()=>{
    const alert = document.querySelector('.alert');
    if(alert) alert.style.display = 'none';
},3000);
</script>

</body>
</html>