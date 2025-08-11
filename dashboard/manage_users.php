<?php
require_once "../includes/auth.php";
require_once "../includes/db.php";
require_role("admin");

$title = "Manage Users";
include "../includes/layout.php";

// Fetch all users except current admin for safety
$currentAdminId = (int)$_SESSION['user_id'];
$query = "SELECT id, username, role FROM users WHERE id != $currentAdminId ORDER BY username ASC";

$users = $conn->query($query);
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h1 class="mb-0">👥 Manage Users</h1>
    <a href="admin.php" class="btn btn-outline-secondary btn-sm">← Back to Dashboard</a>
</div>

<?php if (isset($_GET['msg']) && $_GET['msg'] === 'deleted'): ?>
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        ✅ User deleted successfully.
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
<?php elseif (isset($_GET['msg']) && $_GET['msg'] === 'updated'): ?>
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        ✅ User updated successfully.
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
<?php endif; ?>

<?php if (!$users): ?>
    <div class="alert alert-danger">❌ Failed to fetch users. Please try again later.</div>
<?php elseif ($users->num_rows === 0): ?>
    <div class="alert alert-info">No other users found.</div>
<?php else: ?>
    <div class="table-responsive shadow-sm rounded">
        <table class="table table-bordered table-hover align-middle mb-0 bg-white">
            <thead class="table-dark">
                <tr>
                    <th style="width: 5%;">ID</th>
                    <th>Username</th>
                    <th>Email</th>
                    <th style="width: 120px;">Role</th>
                    <th style="width: 160px;">Created At</th>
                    <th style="width: 180px;">Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($user = $users->fetch_assoc()): ?>
                    <tr>
                        <td><?= (int)$user['id'] ?></td>
                        <td><?= htmlspecialchars($user['username']) ?></td>
                        <?php if (isset($user['email'])): ?>
                            <td><?= htmlspecialchars($user['email']) ?></td>
                        <?php else: ?>
                            <td><span class="text-muted fst-italic">N/A</span></td>
                        <?php endif; ?>

                        <td>
                            <span class="badge 
                                <?php 
                                    echo match ($user['role']) {
                                        'admin' => 'bg-danger',
                                        'delivery' => 'bg-info text-dark',
                                        'customer' => 'bg-secondary',
                                        default => 'bg-light text-dark',
                                    };
                                ?>">
                                <?= ucfirst($user['role']) ?>
                            </span>
                        </td>

                        <?php
                        // Created At column, currently commented out for future use:
                        // echo '<td>' . date("d M Y, h:i A", strtotime($user['created_at'])) . '</td>';
                        ?>
                        <td></td>

                        <td>
                            <div class="d-flex gap-2">
                                <a href="edit_user.php?id=<?= (int)$user['id'] ?>" class="btn btn-sm btn-warning" title="Edit user">✏️ Edit</a>
                                <form method="POST" action="delete_user.php" onsubmit="return confirm('Are you sure you want to delete this user?');" class="mb-0">
                                    <input type="hidden" name="id" value="<?= (int)$user['id'] ?>">
                                    <button type="submit" class="btn btn-sm btn-danger" title="Delete user">🗑️ Delete</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>
<?php endif; ?>

<?php include "../includes/layout_footer.php"; ?>
