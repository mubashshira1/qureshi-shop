<?php
require_once "../includes/auth.php";
require_once "../includes/db.php";
require_role("admin");

$title = "Manage Users";
include "../includes/layout.php";

$currentAdminId = (int)$_SESSION['user_id'];
$query = "SELECT id, username, email, role, created_at 
          FROM users 
          WHERE id != $currentAdminId 
          ORDER BY username ASC";
$users = $conn->query($query);
?>

<div class="container my-5" style="max-width: 1000px;">
    <!-- Header -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="mb-1 fs-2 fw-bold">👥 Manage Users</h1>
            <p class="text-muted mb-0">View, edit, and manage all registered users in the system.</p>
        </div>
        <div class="d-flex gap-2">
            <a href="add_user.php" class="btn btn-success btn-sm shadow-sm px-3 fw-semibold">
                ➕ Add User
            </a>
            <a href="admin.php" class="btn btn-outline-primary btn-sm shadow-sm px-3 fw-semibold">
                ← Dashboard
            </a>
        </div>
    </div>

    <!-- Status Alerts -->
    <?php if (isset($_GET['msg']) && $_GET['msg'] === 'deleted'): ?>
        <div class="alert alert-success alert-dismissible fade show shadow-sm rounded" role="alert">
            ✅ User deleted successfully.
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    <?php elseif (isset($_GET['msg']) && $_GET['msg'] === 'updated'): ?>
        <div class="alert alert-success alert-dismissible fade show shadow-sm rounded" role="alert">
            ✅ User updated successfully.
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    <?php endif; ?>

    <!-- Users Table -->
    <?php if (!$users): ?>
        <div class="alert alert-danger shadow-sm rounded">❌ Failed to fetch users. Please try again later.</div>
    <?php elseif ($users->num_rows === 0): ?>
        <div class="alert alert-info shadow-sm rounded">ℹ️ No other users found.</div>
    <?php else: ?>
        <div class="card shadow-sm rounded border border-1 border-secondary-subtle">
            <div class="table-responsive">
                <table class="table table-striped table-hover align-middle mb-0">
                    <thead class="table-dark text-uppercase small">
                        <tr>
                            <th class="text-center" style="width: 5%;">ID</th>
                            <th>Username</th>
                            <th>Email</th>
                            <th style="width: 110px;">Role</th>
                            <th style="width: 150px;">Created At</th>
                            <th style="width: 170px;">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while ($user = $users->fetch_assoc()): ?>
                            <tr>
                                <td class="text-center fw-semibold"><?= (int)$user['id'] ?></td>
                                <td class="fw-semibold"><?= htmlspecialchars($user['username']) ?></td>
                                <td class="text-break">
                                    <?= !empty($user['email']) 
                                        ? "📧 " . htmlspecialchars($user['email']) 
                                        : '<span class="text-muted fst-italic">N/A</span>' ?>
                                </td>
                                <td>
                                    <?php
                                    // Map role to Bootstrap badge classes
                                    $badgeClass = match ($user['role']) {
                                        'admin' => 'badge bg-dark text-white',
                                        'delivery' => 'badge bg-primary',
                                        'customer' => 'badge bg-success',
                                        default => 'badge bg-light text-dark',
                                    };
                                    ?>
                                    <span class="<?= $badgeClass ?> text-uppercase small py-1 px-2">
                                        <?= htmlspecialchars($user['role']) ?>
                                    </span>
                                </td>
                                <td class="text-nowrap">
                                    <?= !empty($user['created_at']) 
                                        ? "📅 " . date("d M Y, h:i A", strtotime($user['created_at'])) 
                                        : '<span class="text-muted fst-italic">N/A</span>' ?>
                                </td>
                                <td>
                                    <div class="d-flex gap-2 justify-content-center flex-nowrap">
                                        <a href="edit_user.php?id=<?= (int)$user['id'] ?>" 
                                           class="btn btn-outline-warning btn-sm fw-semibold" 
                                           title="Edit user">
                                            ✏️ Edit
                                        </a>
                                        <form method="POST" action="delete_user.php" 
                                              onsubmit="return confirm('Are you sure you want to delete this user?');" 
                                              class="mb-0">
                                            <input type="hidden" name="id" value="<?= (int)$user['id'] ?>">
                                            <button type="submit" 
                                                    class="btn btn-outline-danger btn-sm fw-semibold" 
                                                    title="Delete user">
                                                🗑️ Delete
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
        </div>
    <?php endif; ?>
</div>
    <footer>
        <div class="text-center pt-3 border-top border-secondary mt-4">
          <small>&copy; <?= date('Y') ?> Qureshi Shop. All rights reserved.</small>
        </div>
    </footer>