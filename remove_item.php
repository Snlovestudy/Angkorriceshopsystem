<?php
session_start();
if (isset($_GET['id'])) {
    $id = $_GET['id'];
    // លុប Key ដែលជា ID ចេញពី Session Cart
    unset($_SESSION['cart'][$id]);
}
header('location:cart.php');
?>