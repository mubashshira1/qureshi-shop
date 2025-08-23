<?php
require_once "../includes/auth.php";
require_once "../includes/db.php";
require_role("admin");
include "../includes/layout.php";

// Check if POST id is set and numeric
if (!isset($_POST['id']) || !is_numeric($_POST['id'])) {
    header("Location: manage_users.php?msg=invalid_id");
    exit;
}

$id = (int)$_POST['id'];

// Prevent admin from deleting themselves
if ($id === (int)$_SESSION['user_id']) {
    header("Location: manage_users.php?msg=cannot_delete_self");
    exit;
}

// Begin transaction for safety
$conn->begin_transaction();

try {
    // Delete all carts related to this user to avoid foreign key constraint error
    $deleteCarts = $conn->query("DELETE FROM carts WHERE user_id = $id");
    if (!$deleteCarts) {
        throw new Exception("Failed to delete user's carts: " . $conn->error);
    }

    // Delete user
    $deleteUser = $conn->query("DELETE FROM users WHERE id = $id");
    if (!$deleteUser) {
        throw new Exception("Failed to delete user: " . $conn->error);
    }

    // Commit if both deletions succeeded
    $conn->commit();
    header("Location: manage_users.php?msg=deleted");
    exit;

} catch (Exception $e) {
    // Rollback changes on error
    $conn->rollback();
    error_log($e->getMessage());
    header("Location: manage_users.php?msg=error");
    exit;
}
?>
    <footer>
        <div class="text-center pt-3 border-top border-secondary mt-4">
          <small>&copy; <?= date('Y') ?> Qureshi Shop. All rights reserved.</small>
        </div>
    </footer>