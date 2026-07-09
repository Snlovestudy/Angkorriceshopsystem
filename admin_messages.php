<?php
include ("config/db.php"); // ប្រាកដថា Path ទៅកាន់ db ត្រឹមត្រូវ

// การพารមិនឱ្យអ្នកផ្សេងចូលក្រៅពី Admin (អាចបើកប្រើវិញបាន)
// if (!isset($_SESSION['admin_id'])) {
//     header('location:admin_login.php');
//     exit();
// }

// 💡 ជួសជុល៖ ប្រើ intval ដើម្បីការពារសុវត្ថិភាពទិន្នន័យ ID ពីការវាយប្រហារ (SQL Injection)
// មុខងារលុបសារ
if (isset($_GET['delete'])) {
    $id = intval($_GET['delete']);
    mysqli_query($conn, "DELETE FROM messages WHERE id = $id");
    header('location:admin_messages.php');
    exit();
}

// 💡 ជួសជុល៖ ប្រើ LEFT JOIN ដើម្បីទាញយកឈ្មោះអតិថិជន (username) មកបង្ហាញជំនួសលេខ ID
$sql = "SELECT messages.*, users.username 
        FROM messages 
        LEFT JOIN users ON messages.user_id = users.id 
        ORDER BY messages.created_at DESC";

$result = mysqli_query($conn, $sql);
?>

<!DOCTYPE html>
<html lang="km">
<head>
    <meta charset="UTF-8">
    <title>Customer Messages - Admin</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        body { 
            font-family: 'Khmer OS Battambang', sans-serif; 
            background: #f4f7f6; 
            margin: 0; 
        }
        
        .main-content { 
            width: 90%; 
            max-width: 1200px;
            margin: 5rem auto; 
            padding: 20px; 
            background: white;
            border-radius: 12px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.05);
        }
        
        h1 {
            font-size: 1.8rem;
            color: #2c3e50;
            margin-bottom: 25px;
            text-align: center;
        }

        table { 
            width: 100%; 
            border-collapse: collapse; 
            background: white; 
            border-radius: 8px; 
            overflow: hidden; 
        }
        
        th, td { 
            padding: 15px; 
            text-align: center; /* 💡 ប្ដូរឱ្យនៅកណ្ដាលដើម្បីមើលទៅមានរបៀប */
            border-bottom: 1px solid #eee; 
        }
        
        th { 
            background: #5d4037; /* 💡 ប្ដូរពណ៌ Header ឱ្យស៊ីគ្នានឹងប្រព័ន្ធ Angkor Rice */
            color: white; 
        }
        
        tr:hover {
            background: #fcfcfc;
        }

        .btn { 
            padding: 6px 14px; 
            border-radius: 5px; 
            text-decoration: none; 
            font-size: 13px; 
            font-weight: bold;
            display: inline-block;
            margin: 2px;
            transition: 0.2s;
        }
        
        .btn-delete { background: #e74c3c; color: white; }
        .btn-view { background: #3498db; color: white; }
        
        .btn:hover {
            opacity: 0.9;
            transform: translateY(-1px);
        }

        /* 💡 បន្ថែម៖ រៀបចំ Style ប៊ូតុងត្រឡប់ទៅ Dashboard ឱ្យស្អាតលេចធ្លោមិនបាត់ពីអេក្រង់ */
        .back-container {
            width: 90%;
            max-width: 1200px;
            margin: 10rem auto 0;
            text-align: left;
        }
        .back-link {
            text-decoration: none;
            background: #5d4037;
            color: white;
            padding: 10px 20px;
            border-radius: 6px;
            font-weight: bold;
            display: inline-block;
            font-size: 0.9rem;
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
            transition: 0.2s;
        }
        .back-link:hover {
            background: #4e342e;
            transform: translateY(-1px);
        }
    </style>
</head>
<body>

<div class="back-container">
    <a href="dashboard.php" class="back-link">
        🏠 ត្រឡប់ទៅ Dashboard
    </a>
</div>

<div class="main-content">
    <h1>📩 សារដែលទទួលបានពីអតិថិជន</h1>
    
    <div style="overflow-x: auto;">
        <table>
            <thead>
                <tr>
                    <th>ឈ្មោះអតិថិជន</th>
                    <th>ប្រធានបទ</th>
                    <th>កាលបរិច្ឆេទ</th>
                    <th>សកម្មភាព</th>
                </tr>
            </thead>
            <tbody>
                <?php while($row = mysqli_fetch_assoc($result)): ?>
                <tr>
                    <td style="font-weight: bold; color: #2c3e50;">
                        <?php echo !empty($row['username']) ? htmlspecialchars($row['username']) : 'ភ្ញៀវទូទៅ (ID: '.$row['user_id'].')'; ?>
                    </td>
                   
                    <td style="color: #5d4037; font-weight: bold;"><?php echo htmlspecialchars($row['subject']); ?></td>
                    <td><?php echo date('d-M-Y H:i', strtotime($row['created_at'])); ?></td>
                    <td>
                        <a href="#" onclick="alert('✉️ សារលម្អិត៖ \n\n<?php echo addslashes($row['message']); ?>')" class="btn btn-view">មើលសារ</a>
                        <a href="admin_messages.php?delete=<?php echo $row['id']; ?>" class="btn btn-delete" onclick="return confirm('តើអ្នកពិតជាចង់លុបសារនេះមែនទេ?')">លុប</a>
                    </td>
                </tr>
                <?php endwhile; ?>
                
                <?php if(mysqli_num_rows($result) == 0): ?>
                    <tr><td colspan="4" style="text-align:center; padding: 30px; color: #999;">❌ មិនទាន់មានសារនៅឡើយទេ។</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>


</html>