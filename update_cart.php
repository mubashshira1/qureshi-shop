<?php
session_start();

if (!isset($_SESSION['cart']) || !isset($_POST['action'])) {
    header("Location: cart.php");
    exit;
}

$cart = $_SESSION['cart'];
list($action, $id) = explode('-', $_POST['action']);
$id = (int)$id;

switch ($action) {
    case 'increase':
        $cart[$id] = ($cart[$id] ?? 0) + 1;
        break;
    case 'decrease':
        if (isset($cart[$id]) && $cart[$id] > 1) {
            $cart[$id]--;
        } else {
            unset($cart[$id]);
        }
        break;
    case 'remove':
        unset($cart[$id]);
        break;
}

$_SESSION['cart'] = $cart;
header("Location: cart.php");
exit;
