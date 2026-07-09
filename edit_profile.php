
<?php include("header.php"); ?>
<?php

include "config/db.php";

if (!isset($_SESSION['user_id'])) {
    header('location:login.php');
    exit();
}

$user_id = $_SESSION['user_id'];
$message = "";
$message_type = "";

// Fetch user data
$query = mysqli_query($conn, "SELECT * FROM users WHERE id = '$user_id'");
$user = mysqli_fetch_assoc($query);

// Update General Info
if (isset($_POST['update_profile'])) {
    $username = mysqli_real_escape_string($conn, $_POST['username']);
    $email    = mysqli_real_escape_string($conn, $_POST['email']);
    
    $update_sql = "UPDATE users SET username='$username', email='$email' WHERE id='$user_id'";
    if (mysqli_query($conn, $update_sql)) {
        $_SESSION['user_name'] = $username;
        $message = "ព័ត៌មានទូទៅត្រូវបានកែប្រែជោគជ័យ!";
        $message_type = "success";
        $user['username'] = $username;
        $user['email'] = $email;
    }
}

// Change Password
if (isset($_POST['change_password'])) {
    $old_pass     = $_POST['old_password'];
    $new_pass     = $_POST['new_password'];
    $confirm_pass = $_POST['confirm_password'];

    if (password_verify($old_pass, $user['password'])) {
        if ($new_pass === $confirm_pass) {
            $hashed_password = password_hash($new_pass, PASSWORD_DEFAULT);
            $update_pass_sql = "UPDATE users SET password='$hashed_password' WHERE id='$user_id'";
            if (mysqli_query($conn, $update_pass_sql)) {
                $message = "លេខសម្ងាត់ត្រូវបានផ្លាស់ប្តូរដោយជោគជ័យ!";
                $message_type = "success";
            }
        } else {
            $message = "លេខសម្ងាត់ថ្មីមិនស៊ីគ្នាទេ!";
            $message_type = "error";
        }
    } else {
        $message = "លេខសម្ងាត់ចាស់មិនត្រឹមត្រូវទេ!";
        $message_type = "error";
    }
}
?>

<!DOCTYPE html>
<html lang="km">
<head>
    <meta charset="UTF-8">
    <title>Edit Profile & Security - Angkor Rice</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        body { background: #f8f8f8; font-family: 'Arial', sans-serif; color: #333; }

        .container {
            max-width: 900px;
            margin: 10rem auto;
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 30px;
            padding: 0 20px;
        }

        @media (max-width: 768px) {
            .container { grid-template-columns: 1fr; }
        }

        .card {
            background: #fff;
            padding: 30px 25px;
            border-radius: 12px;
            box-shadow: 0 5px 20px rgba(0,0,0,0.08);
        }

        .card h3 {
            color: #5d4037;
            border-bottom: 2px solid #f1f1f1;
            padding-bottom: 10px;
            margin-bottom: 20px;
            font-size: 1.2rem;
        }

        .form-group { margin-bottom: 15px; }
        label {
            display: block;
            margin-bottom: 5px;
            font-size: 0.9rem;
            font-weight: bold;
        }
        input {
            width: 100%;
            padding: 10px;
            border: 1px solid #ddd;
            border-radius: 6px;
            box-sizing: border-box;
            font-size: 0.95rem;
        }

        .btn {
            width: 100%;
            padding: 12px;
            border: none;
            border-radius: 6px;
            cursor: pointer;
            font-weight: bold;
            transition: 0.3s;
            font-size: 1rem;
        }

        .btn-update { background: #5d4037; color: white; }
        .btn-update:hover { background: #4b322e; }

        .btn-password { background: #d4af37; color: white; }
        .btn-password:hover { background: #bfa22c; }

        .alert {
            grid-column: 1 / -1;
            padding: 15px;
            border-radius: 8px;
            text-align: center;
            margin-bottom: 20px;
            font-weight: bold;
        }
        .alert-success { background: #d4edda; color: #155724; }
        .alert-error { background: #f8d7da; color: #721c24; }

        .back-link {
            grid-column: 1 / -1;
            text-align: center;
            margin-top: 20px;
        }
        .back-link a {
            color: #888;
            text-decoration: none;
            transition: 0.3s;
        }
        .back-link a:hover { color: #5d4037; }

        /* Show/Hide Password Toggle */
        .password-toggle {
            position: relative;
        }
        .password-toggle i {
            position: absolute;
            top: 50%;
            right: 10px;
            transform: translateY(-50%);
            cursor: pointer;
            color: #999;
        }
    </style>
</head>
<body>


<div class="container">

    <?php if($message): ?>
        <div class="alert alert-<?php echo $message_type; ?>">
            <?php echo $message; ?>
        </div>
    <?php endif; ?>

    <!-- General Info -->
    <div class="card">
        <h3><i class="fas fa-user-circle"></i> ព័ត៌មានទូទៅ</h3>
        <form method="POST">
            <div class="form-group">
                <label>Username</label>
                <input type="text" name="username" value="<?php echo htmlspecialchars($user['username']); ?>" required>
            </div>
            <div class="form-group">
                <label>Email</label>
                <input type="email" name="email" value="<?php echo htmlspecialchars($user['email']); ?>" required>
            </div>
            <button type="submit" name="update_profile" class="btn btn-update">រក្សាទុកការកែប្រែ</button>
        </form>
    </div>

    <!-- Change Password -->
    <div class="card">
        <h3><i class="fas fa-key"></i> សុវត្ថិភាពគណនី</h3>
        <form method="POST">
            <div class="form-group password-toggle">
                <label>លេខសម្ងាត់ចាស់</label>
                <input type="password" name="old_password" id="old_password" required>
                <i class="fas fa-eye" onclick="togglePassword('old_password', this)"></i>
            </div>
            <div class="form-group password-toggle">
                <label>លេខសម្ងាត់ថ្មី</label>
                <input type="password" name="new_password" id="new_password" required>
                <i class="fas fa-eye" onclick="togglePassword('new_password', this)"></i>
            </div>
            <div class="form-group password-toggle">
                <label>បញ្ជាក់លេខសម្ងាត់ថ្មី</label>
                <input type="password" name="confirm_password" id="confirm_password" required>
                <i class="fas fa-eye" onclick="togglePassword('confirm_password', this)"></i>
            </div>
            <button type="submit" name="change_password" class="btn btn-password">ប្តូរលេខសម្ងាត់</button>
        </form>
    </div>

    <!-- Back Link -->
    <div class="back-link">
        <a href="user_profile.php"><i class="fas fa-arrow-left"></i> ត្រឡប់ទៅទំព័រ Profile វិញ</a>
    </div>
</div>

<script>
function togglePassword(fieldId, icon) {
    const input = document.getElementById(fieldId);
    if (input.type === "password") {
        input.type = "text";
        icon.classList.remove("fa-eye");
        icon.classList.add("fa-eye-slash");
    } else {
        input.type = "password";
        icon.classList.remove("fa-eye-slash");
        icon.classList.add("fa-eye");
    }
}
</script>

<?php include("footer.php"); ?>
</body>
</html>