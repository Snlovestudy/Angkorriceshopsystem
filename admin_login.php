<?php
session_start();
include 'config/db.php';

if (isset($_POST['login'])) {
    $user_input = mysqli_real_escape_string($conn, $_POST['username']);
    $pass_input = $_POST['password'];

    // ទាញទិន្នន័យពី Table admins
    $sql = "SELECT * FROM admin WHERE username = '$user_input' LIMIT 1";
    $result = mysqli_query($conn, $sql);

    if ($row = mysqli_fetch_assoc($result)) {
        // ផ្ទៀងផ្ទាត់ Password Hash
        if (password_verify($pass_input, $row['password'])) {
            $_SESSION['admin_id'] = $row['id'];
            $_SESSION['admin_user'] = $row['username'];
            
            header('location:dashboard.php'); // ចូលទៅកាន់ Dashboard
            exit();
        } else {
            $error = "លេខសម្ងាត់មិនត្រឹមត្រូវ!";
        }
    } else {
        $error = "រកមិនឃើញគណនី Admin នេះទេ!";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Admin Login</title>
    <style>
        body { font-family: sans-serif; background: #2c3e50; display: flex; justify-content: center; align-items: center; height: 100vh; margin: 0; }
        .login-card { background: white; padding: 30px; border-radius: 8px; width: 320px; box-shadow: 0 10px 25px rgba(0,0,0,0.3); }
        input { width: 100%; padding: 10px; margin: 10px 0; border: 1px solid #ddd; border-radius: 4px; box-sizing: border-box; }
        button { width: 100%; padding: 10px; background: #e67e22; color: white; border: none; border-radius: 4px; cursor: pointer; }
        .err { color: red; font-size: 0.8rem; text-align: center; }
    </style>
</head>
<body>
    <div class="login-card">
        <h2 style="text-align: center;">Admin Login</h2>
        <?php if(isset($error)) echo "<p class='err'>$error</p>"; ?>
        <form method="POST">
            <input type="text" name="username" placeholder="Username" required>
            <input type="password" name="password" placeholder="Password" required>
            <button type="submit" name="login">ចូលប្រព័ន្ធ</button>
        </form>
    </div>
</body>
</html>