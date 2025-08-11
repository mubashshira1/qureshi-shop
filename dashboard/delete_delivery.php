<?php
require_once "../includes/auth.php";
require_role("admin");
require_once "../includes/db.php";
include "../includes/layout.php";

if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST['id'])) {
    $id = intval($_POST['id']);

    // Prevent deleting self (optional safety)
    if ($id === $_SESSION['user_id']) {
        die("❌ You cannot delete your own account.");
    }

    $stmt = $conn->prepare("DELETE FROM users WHERE id = ? AND role = 'delivery'");
    $stmt->bind_param("i", $id);
    if ($stmt->execute()) {
        header("Location: delivery_list.php?msg=deleted");
        exit;
    } else {
        echo "❌ Failed to delete.";
    }
} else {
    echo "⚠️ Invalid request.";
}
?>
<?php include "../includes/layout_footer.php"; ?>