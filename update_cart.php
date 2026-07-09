<?php
session_start();

if (isset($_GET['id']) && isset($_GET['action'])) {
    $id = $_GET['id'];
    $action = $_GET['action'];

    if (isset($_SESSION['cart'][$id])) {
        if ($action == 'add') {
            $_SESSION['cart'][$id] += 1;
        } elseif ($action == 'remove') {
            $_SESSION['cart'][$id] -= 1;
            // បើថយចុះដល់ ០ ឱ្យលុបទំនិញនោះចេញតែម្តង
            if ($_SESSION['cart'][$id] <= 0) {
                unset($_SESSION['cart'][$id]);
            }
        }
    }
}
header('location:cart.php');
exit();
?>