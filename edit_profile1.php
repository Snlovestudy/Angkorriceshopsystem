<?php
session_start();
include "config/db.php";

// Protect Page
if (!isset($_SESSION['user_id'])) {
    header('location:login.php');
    exit();
}

$user_id = $_SESSION['user_id'];
$message = "";
$message_type = "";

// Get user
$stmt = $conn->prepare("SELECT * FROM users WHERE id=?");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();
$user = $result->fetch_assoc();

if (!$user) {
    die("User not found!");
}

// Update profile
if (isset($_POST['update_profile'])) {
    $username = trim($_POST['username']);
    $email = trim($_POST['email']);

    

    // Upload image
    if (!empty($_FILES['avatar']['name'])) {
        $file = $_FILES['avatar'];

        $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
        $allowed = ['jpg', 'jpeg', 'png'];

        if (in_array($ext, $allowed)) {
            $new_name = time() . '.' . $ext;
            $target = "images/avatars/" . $new_name;

            if (move_uploaded_file($file['tmp_name'], $target)) {
                $avatar_name = $new_name;
            }
        }
    }

   $stmt = $conn->prepare("UPDATE users SET username=?, email=? WHERE id=?");
$stmt->bind_param("ssi", $username, $email, $user_id);

    if ($stmt->execute()) {
        $_SESSION['user_name'] = $username;
        $message = "✅ Updated successfully!";
        $message_type = "success";

        // refresh data
        $stmt = $conn->prepare("SELECT * FROM users WHERE id=?");
        $stmt->bind_param("i", $user_id);
        $stmt->execute();
        $user = $stmt->get_result()->fetch_assoc();
    } else {
        $message = "❌ Update failed!";
        $message_type = "error";
    }
}

// ៣. ផ្នែកប្តូរលេខសម្ងាត់ (Change Password)
if (isset($_POST['change_password'])) {
    $old_pass = $_POST['old_password'];
    $new_pass = $_POST['new_password'];
    $confirm_pass = $_POST['confirm_password'];

    // ឆែកលេខសម្ងាត់ចាស់ (ប្រើ password_verify ប្រសិនបើអ្នកប្រើ Password Hash ក្នុង Database)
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
<style>
body {
    background: linear-gradient(135deg, #f5f7fa, #e4ecf7);
    font-family: 'Segoe UI', sans-serif;
}

.edit-wrapper {
    max-width: 500px;
    margin: 50px auto;
}

.edit-card {
    background: #fff;
    padding: 30px;
    border-radius: 20px;
    box-shadow: 0 15px 40px rgba(0,0,0,0.1);
    text-align: center;
}

.avatar-box {
    position: relative;
    width: 130px;
    margin: auto;
}

.avatar-preview {
    width: 130px;
    height: 130px;
    border-radius: 50%;
    object-fit: cover;
    border: 4px solid #d4af37;
    transition: 0.3s;
}

.avatar-box:hover .avatar-preview {
    transform: scale(1.05);
}

.upload-btn {
    position: absolute;
    bottom: 0;
    right: 0;
    background: #d4af37;
    color: #fff;
    border-radius: 50%;
    padding: 10px;
    cursor: pointer;
}

input {
    width: 100%;
    padding: 12px;
    margin-top: 10px;
    border-radius: 10px;
    border: 1px solid #ddd;
}

.btn-save {
    margin-top: 20px;
    width: 100%;
    padding: 14px;
    border: none;
    background: #5d4037;
    color: white;
    border-radius: 10px;
    font-size: 16px;
    transition: 0.3s;
}

.btn-save:hover {
    background: #3e2723;
}

.alert {
    padding: 12px;
    margin-bottom: 15px;
    border-radius: 10px;
}

.success { background: #d4edda; }
.error { background: #f8d7da; }
</style>

<div class="edit-wrapper">
<div class="edit-card">

<h2>Edit Profile</h2>

<?php if($message): ?>
<div class="alert <?php echo $message_type; ?>">
    <?php echo $message; ?>
</div>
<?php endif; ?>

<form method="POST" enctype="multipart/form-data">

<div class="avatar-box">
    <img src="images/avatars/<?php echo !empty($user['avatar']) ? $user['avatar'] : 'default-user.png'; ?>" class="avatar-preview" id="preview">

    <label class="upload-btn">
        <i class="fas fa-camera"></i>
        <input type="file" name="avatar" hidden onchange="previewImage(event)">
    </label>
</div>

<input type="text" name="username" value="<?php echo htmlspecialchars($user['username']); ?>" placeholder="Username" required>

<input type="email" name="email" value="<?php echo htmlspecialchars($user['email']); ?>" placeholder="Email" required>

<button type="submit" name="update_profile" class="btn-save">
    Save Changes
</button>

</form>

</div>
</div>

<script>
function previewImage(event) {
    const reader = new FileReader();
    reader.onload = function() {
        document.getElementById('preview').src = reader.result;
    }
    reader.readAsDataURL(event.target.files[0]);
}
</script>





/***** */
<?php
session_start();
include "config/db.php";

if (!isset($_SESSION['user_id'])) {
    header('location:login.php');
    exit();
}

$user_id = $_SESSION['user_id'];
$message = "";
$message_type = "";

// ១. ទាញទិន្នន័យ User មកបង្ហាញ
$query = mysqli_query($conn, "SELECT * FROM users WHERE id = '$user_id'");
$user = mysqli_fetch_assoc($query);

// ២. ផ្នែកកែប្រែព័ត៌មានទូទៅ (General Info)
if (isset($_POST['update_profile'])) {
    $username = mysqli_real_escape_string($conn, $_POST['username']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    
    $update_sql = "UPDATE users SET username='$username', email='$email' WHERE id='$user_id'";
    if (mysqli_query($conn, $update_sql)) {
        $_SESSION['user_name'] = $username;
        $message = "ព័ត៌មានទូទៅត្រូវបានកែប្រែជោគជ័យ!";
        $message_type = "success";
        $user['username'] = $username; // Update សម្រាប់ការបង្ហាញក្នុង Form វិញ
        $user['email'] = $email;
    }
}

// ៣. ផ្នែកប្តូរលេខសម្ងាត់ (Change Password)
if (isset($_POST['change_password'])) {
    $old_pass = $_POST['old_password'];
    $new_pass = $_POST['new_password'];
    $confirm_pass = $_POST['confirm_password'];

    // ឆែកលេខសម្ងាត់ចាស់ (ប្រើ password_verify ប្រសិនបើអ្នកប្រើ Password Hash ក្នុង Database)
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
        .container { max-width: 800px; margin: 40px auto; display: grid; grid-template-columns: 1fr 1fr; gap: 30px; padding: 0 20px; }
        .card { background: white; padding: 25px; border-radius: 12px; box-shadow: 0 5px 15px rgba(0,0,0,0.08); }
        .card h3 { color: #5d4037; border-bottom: 2px solid #f1f1f1; padding-bottom: 10px; margin-bottom: 20px; }
        .form-group { margin-bottom: 15px; }
        label { display: block; margin-bottom: 5px; font-size: 0.9rem; font-weight: bold; }
        input { width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 6px; box-sizing: border-box; }
        .btn { width: 100%; padding: 12px; border: none; border-radius: 6px; cursor: pointer; font-weight: bold; transition: 0.3s; }
        .btn-update { background: #5d4037; color: white; }
        .btn-password { background: #d4af37; color: white; }
        .alert { grid-column: 1 / -1; padding: 15px; border-radius: 8px; text-align: center; margin-bottom: 10px; }
        .alert-success { background: #d4edda; color: #155724; }
        .alert-error { background: #f8d7da; color: #721c24; }
        @media (max-width: 768px) { .container { grid-template-columns: 1fr; } }
    </style>
</head>
<body>

<?php include("header.php"); ?>

<div class="container">
    <?php if($message): ?>
        <div class="alert alert-<?php echo $message_type; ?>"><?php echo $message; ?></div>
    <?php endif; ?>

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

    <div class="card">
        <h3><i class="fas fa-key"></i> សុវត្ថិភាពគណនី</h3>
        <form method="POST">
            <div class="form-group">
                <label>លេខសម្ងាត់ចាស់</label>
                <input type="password" name="old_password" required>
            </div>
            <div class="form-group">
                <label>លេខសម្ងាត់ថ្មី</label>
                <input type="password" name="new_password" required>
            </div>
            <div class="form-group">
                <label>បញ្ជាក់លេខសម្ងាត់ថ្មី</label>
                <input type="password" name="confirm_password" required>
            </div>
            <button type="submit" name="change_password" class="btn btn-password">ប្តូរលេខសម្ងាត់</button>
        </form>
    </div>
    
    <div style="grid-column: 1/-1; text-align: center;">
        <a href="user_profile.php" style="color: #888; text-decoration: none;"><i class="fas fa-arrow-left"></i> ត្រឡប់ទៅទំព័រ Profile វិញ</a>
    </div>
</div>

<?php include("footer.php"); ?>

</body>
</html>
