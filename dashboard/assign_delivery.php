<?php
require_once "../includes/auth.php";
require_role("admin");
require_once "../includes/db.php";
include "../includes/layout.php";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $order_id = intval($_POST['order_id']);
    $delivery_person_id = intval($_POST['delivery_person_id']);

    // Only assign if the delivery person is valid
    $stmt = $conn->prepare("SELECT id FROM users WHERE id = ? AND role = 'delivery'");
    $stmt->bind_param("i", $delivery_person_id);
    $stmt->execute();
    $stmt->store_result();

    if ($stmt->num_rows === 1) {
        $update = $conn->prepare("UPDATE orders SET delivery_person_id = ?, status = 'Shipped' WHERE id = ?");
        $update->bind_param("ii", $delivery_person_id, $order_id);
        $update->execute();
    }

    header("Location: manage_orders.php");
    exit;
}
?>
    <footer>
        <div class="text-center pt-3 border-top border-secondary mt-4">
          <small>&copy; <?= date('Y') ?> Qureshi Shop. All rights reserved.</small>
        </div>
    </footer>