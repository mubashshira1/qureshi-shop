<?php
require_once "../includes/auth.php";
require_role("customer");
require_once "../includes/db.php";

$user_id = $_SESSION['user_id'];
$title = "Edit Profile";
include "../includes/layout.php";

$message = "";
$error = "";

// Fetch current user info
$stmt = $conn->prepare("
    SELECT username, full_name, email, phone, dob, street, city, postal_code, country, billing_address, payment_method, created_at, last_login
    FROM users WHERE id = ?
");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();
$user = $result->fetch_assoc();
$stmt->close();

// Handle form submission
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $username         = trim($_POST['username']);
    $full_name        = trim($_POST['full_name']);
    $email            = trim($_POST['email']);
    $phone            = trim($_POST['phone']);
    $dob              = $_POST['dob'] ?: null;
    $street           = trim($_POST['street']);
    $city             = trim($_POST['city']);
    $postal_code      = trim($_POST['postal_code']);
    $country          = trim($_POST['country']);
    $billing_address  = trim($_POST['billing_address']);
    $payment_method   = trim($_POST['payment_method']);
    $password         = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];

    // Validation
    if (empty($username) || empty($email)) {
        $error = "Username and email are required.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = "Invalid email format.";
    } elseif ($password && $password !== $confirm_password) {
        $error = "Passwords do not match.";
    } elseif ($password && strlen($password) < 6) {
        $error = "Password must be at least 6 characters long.";
    } else {
        if ($password) {
            $hashed_password = password_hash($password, PASSWORD_DEFAULT);
            $stmt = $conn->prepare("
                UPDATE users 
                SET username = ?, full_name = ?, email = ?, phone = ?, dob = ?, street = ?, city = ?, postal_code = ?, country = ?, billing_address = ?, payment_method = ?, password = ? 
                WHERE id = ?
            ");
            $stmt->bind_param("ssssssssssssi", 
                $username, $full_name, $email, $phone, $dob, $street, $city, $postal_code, $country, $billing_address, $payment_method, $hashed_password, $user_id
            );
        } else {
            $stmt = $conn->prepare("
                UPDATE users 
                SET username = ?, full_name = ?, email = ?, phone = ?, dob = ?, street = ?, city = ?, postal_code = ?, country = ?, billing_address = ?, payment_method = ? 
                WHERE id = ?
            ");
            $stmt->bind_param("sssssssssssi", 
                $username, $full_name, $email, $phone, $dob, $street, $city, $postal_code, $country, $billing_address, $payment_method, $user_id
            );
        }

        if ($stmt->execute()) {
            $message = "Profile updated successfully.";
            $stmt->close();
            // Refresh user data
            $stmt = $conn->prepare("
                SELECT username, full_name, email, phone, dob, street, city, postal_code, country, billing_address, payment_method, created_at, last_login
                FROM users WHERE id = ?
            ");
            $stmt->bind_param("i", $user_id);
            $stmt->execute();
            $result = $stmt->get_result();
            $user = $result->fetch_assoc();
            $stmt->close();
        } else {
            $error = "Failed to update profile.";
        }
    }
}

// Alert helper
function alert_box($type, $message) {
    if (!$message) return '';
    $classes = [
        'success' => 'alert-success bg-success bg-opacity-10 text-success border border-success',
        'danger'  => 'alert-danger bg-danger bg-opacity-10 text-danger border border-danger'
    ];
    $class = $classes[$type] ?? 'alert-info';
    return "<div class='alert alert-dismissible fade show {$class}' role='alert'>"
           . htmlspecialchars($message) .
           "<button type='button' class='btn-close' data-bs-dismiss='alert' aria-label='Close'></button></div>";
}
?>
<br>
<div class="text-center mb-4">
    <a href="customer.php" class="btn btn-outline-secondary">
        ← Back to Dashboard
    </a>
</div>

<main class="container my-5" style="max-width: 1000px;">
    <div class="card shadow-lg border-0 rounded-4 overflow-hidden">
        
        <!-- Profile Header -->
        <div class="bg-secondary bg-opacity-10 p-4 d-flex justify-content-between align-items-center">
            <div>
                <h3 class="fw-bold mb-1"><?= htmlspecialchars($user['full_name'] ?: $user['username']) ?></h3>
                <p class="text-muted mb-0"><?= htmlspecialchars($user['email']) ?> | <?= htmlspecialchars($user['phone']) ?></p>
            </div>
            <div class="text-end">
                <span class="badge bg-dark rounded-pill">Member since <?= date("F Y", strtotime($user['created_at'])) ?></span>
            </div>
        </div>

        <div class="card-body p-4">

            <?= alert_box('success', $message) ?>
            <?= alert_box('danger', $error) ?>

            <!-- Tabs -->
            <ul class="nav nav-tabs nav-pills mb-4" id="profileTabs" role="tablist">
                <li class="nav-item"><button class="nav-link active" data-bs-toggle="tab" data-bs-target="#personal" type="button"><i class="bi bi-person-circle me-1"></i> Personal</button></li>
                <li class="nav-item"><button class="nav-link" data-bs-toggle="tab" data-bs-target="#address" type="button"><i class="bi bi-house-door me-1"></i> Address</button></li>
                <li class="nav-item"><button class="nav-link" data-bs-toggle="tab" data-bs-target="#preferences" type="button"><i class="bi bi-gear me-1"></i> Preferences</button></li>
                <li class="nav-item"><button class="nav-link" data-bs-toggle="tab" data-bs-target="#security" type="button"><i class="bi bi-shield-lock me-1"></i> Security</button></li>
            </ul>

            <form method="POST" novalidate>
                <div class="tab-content">

                    <!-- Personal Info -->
                    <div class="tab-pane fade show active" id="personal">
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label fw-semibold">Full Name</label>
                                <input type="text" name="full_name" class="form-control rounded-3" value="<?= htmlspecialchars($user['full_name']) ?>">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-semibold">Username *</label>
                                <input type="text" name="username" class="form-control rounded-3" required value="<?= htmlspecialchars($user['username']) ?>">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-semibold">Email *</label>
                                <input type="email" name="email" class="form-control rounded-3" required value="<?= htmlspecialchars($user['email']) ?>">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-semibold">Phone</label>
                                <input type="tel" name="phone" class="form-control rounded-3" value="<?= htmlspecialchars($user['phone']) ?>">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-semibold">Date of Birth</label>
                                <input type="date" name="dob" class="form-control rounded-3" value="<?= htmlspecialchars($user['dob']) ?>">
                            </div>
                        </div>
                    </div>

                    <!-- Address -->
                    <div class="tab-pane fade" id="address">
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label fw-semibold">Street / Area</label>
                                <input type="text" name="street" class="form-control rounded-3" value="<?= htmlspecialchars($user['street']) ?>">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-semibold">City</label>
                                <input type="text" name="city" class="form-control rounded-3" value="<?= htmlspecialchars($user['city']) ?>">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-semibold">Postal Code</label>
                                <input type="text" name="postal_code" class="form-control rounded-3" value="<?= htmlspecialchars($user['postal_code']) ?>">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-semibold">Country</label>
                                <input type="text" name="country" class="form-control rounded-3" value="<?= htmlspecialchars($user['country']) ?>">
                            </div>
                            <div class="col-12">
                                <label class="form-label fw-semibold">Billing Address</label>
                                <textarea name="billing_address" class="form-control rounded-3"><?= htmlspecialchars($user['billing_address']) ?></textarea>
                            </div>
                        </div>
                    </div>

                    <!-- Preferences -->
                    <div class="tab-pane fade" id="preferences">
                        <div class="mb-3">
                            <label class="form-label fw-semibold">Preferred Payment Method</label>
                            <select name="payment_method" class="form-select rounded-3">
                                <option value="">-- Select --</option>
                                <option value="COD" <?= $user['payment_method']=='COD'?'selected':'' ?>>Cash on Delivery</option>
                                <option value="bKash" <?= $user['payment_method']=='bKash'?'selected':'' ?>>bKash</option>
                                <option value="Nagad" <?= $user['payment_method']=='Nagad'?'selected':'' ?>>Nagad</option>
                                <option value="Card" <?= $user['payment_method']=='Card'?'selected':'' ?>>Credit/Debit Card</option>
                            </select>
                        </div>
                        <div class="alert alert-secondary small rounded-3">
                            <i class="bi bi-clock-history me-1"></i> Account Created: <strong><?= htmlspecialchars($user['created_at']) ?></strong><br>
                            <i class="bi bi-box-arrow-in-right me-1"></i> Last Login: <strong><?= htmlspecialchars($user['last_login']) ?: 'N/A' ?></strong>
                        </div>
                    </div>

                    <!-- Security -->
                    <div class="tab-pane fade" id="security">
                        <p class="text-muted fst-italic small mb-3">
                            Leave password fields empty if you don't want to change your password.
                        </p>
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label fw-semibold">New Password</label>
                                <input type="password" name="password" class="form-control rounded-3" minlength="6">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-semibold">Confirm New Password</label>
                                <input type="password" name="confirm_password" class="form-control rounded-3" minlength="6">
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Save Button -->
                <div class="d-grid mt-4">
                    <button type="submit" class="btn btn-dark btn-lg fw-semibold rounded-3 shadow-sm">
                        <i class="bi bi-save me-1"></i> Save Changes
                    </button>
                </div>
            </form>
        </div>
    </div>
</main>


<footer>
    <div class="text-center pt-3 border-top border-secondary mt-4">
        <small>&copy; <?= date('Y') ?> Qureshi Shop. All rights reserved.</small>
    </div>
</footer>
<br>
