<?php
include '../includes/header.php';
include '../config/db.php';

$user_id = $_SESSION['food_user_id'];
$msg = '';
$msg_type = '';

if (isset($_POST['update_profile'])) {
    $fullname = mysqli_real_escape_string($conn, trim($_POST['fullname']));
    $email    = mysqli_real_escape_string($conn, trim($_POST['email']));
    $phone    = mysqli_real_escape_string($conn, trim($_POST['phone']));
    $password = trim($_POST['password']);
    
    // Check if email is already taken by another user
    $check = mysqli_query($conn, "SELECT id FROM food_users WHERE email='$email' AND id != '$user_id'");
    if (mysqli_num_rows($check) > 0) {
        $msg = "Email is already taken by another user.";
        $msg_type = "red";
    } else {
        if (!empty($password)) {
            $hashed = password_hash($password, PASSWORD_DEFAULT);
            $query = "UPDATE food_users SET fullname='$fullname', email='$email', phone='$phone', password='$hashed' WHERE id='$user_id'";
        } else {
            $query = "UPDATE food_users SET fullname='$fullname', email='$email', phone='$phone' WHERE id='$user_id'";
        }
        
        if (mysqli_query($conn, $query)) {
            $_SESSION['food_fullname'] = $fullname; // Update session
            $msg = "Profile updated successfully!";
            $msg_type = "green";
        } else {
            $msg = "Error updating profile.";
            $msg_type = "red";
        }
    }
}

$user = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM food_users WHERE id='$user_id'"));
?>
<?php include '../includes/sidebar.php'; ?>

<div class="food-content">
    <div class="max-w-2xl mx-auto">
        <h1 class="text-2xl font-bold text-green-900 mb-6">👤 My Profile</h1>
        
        <?php if ($msg): ?>
        <div class="bg-<?= $msg_type ?>-100 text-<?= $msg_type ?>-800 p-4 rounded-xl mb-6 font-medium">
            <?= $msg ?>
        </div>
        <?php endif; ?>

        <div class="card">
            <form method="POST" class="space-y-5">
                <div>
                    <label class="form-label">Full Name <span class="text-red-500">*</span></label>
                    <input type="text" name="fullname" required value="<?= htmlspecialchars($user['fullname'] ?? '') ?>">
                </div>
                
                <div>
                    <label class="form-label">Email Address <span class="text-red-500">*</span></label>
                    <input type="email" name="email" required value="<?= htmlspecialchars($user['email'] ?? '') ?>">
                </div>
                
                <div>
                    <label class="form-label">Phone Number</label>
                    <input type="text" name="phone" value="<?= htmlspecialchars($user['phone'] ?? '') ?>">
                </div>
                
                <div class="pt-4 border-t border-green-100">
                    <label class="form-label">New Password</label>
                    <input type="password" name="password" placeholder="Leave blank to keep current password">
                    <p class="text-xs text-gray-400 mt-1">Only fill this if you want to change your password.</p>
                </div>
                
                <div class="pt-4">
                    <button type="submit" name="update_profile" class="btn btn-primary w-full py-3">
                        Save Changes
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<?php include '../includes/footer.php'; ?>
