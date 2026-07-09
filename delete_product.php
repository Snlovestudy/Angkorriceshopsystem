<?php 
include("config/db.php");

// ដាក់នៅខាងលើបង្អស់នៃ admin.php
if(isset($_GET['delete'])){
    $id = $_GET['delete'];
    
    // លុបរូបភាពចេញពី Folder images មុននឹងលុបទិន្នន័យក្នុង DB (ដើម្បីកុំឱ្យធ្ងន់ម៉ាស៊ីន)
    $get_img = mysqli_query($conn, "SELECT image FROM products WHERE id = $id");
    $img_data = mysqli_fetch_assoc($get_img);
    unlink("images/".$img_data['image']); 

    mysqli_query($conn, "DELETE FROM products WHERE id = $id");
    header('location:admin.php');
}

?>