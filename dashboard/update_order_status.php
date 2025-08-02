<?php
require_once "../includes/auth.php";
require_once "../includes/db.php";
require_role("admin");

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $order_id = (int) $_POST["order_id"];
    $status = $_POST["status"];

    $stmt = $conn->prepare("UPDATE orders SET status = ? WHERE id = ?");
    $stmt->bind_param("si", $status, $order_id);
    $stmt->execute();
    $stmt->close();

    header("Location: manage_orders.php?success=1");
    exit;
}
