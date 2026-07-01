<?php
include 'layout.php';
include '../includes/connection.php';

$user_id = $_SESSION['user_id'];
$message = "";

// Fetch current user info
$query = mysqli_query($conn, "SELECT * FROM users WHERE id='$user_id'");
$user = mysqli_fetch_assoc($query);

if(isset($_POST['update_profile'])){
    $email = mysqli_real_escape_string($conn, trim($_POST['email']));
    $password = $_POST['password'];
    
    // Check if email already exists for another user
    $check_email = mysqli_query($conn, "SELECT * FROM users WHERE email='$email' AND id != '$user_id'");
    
    if(mysqli_num_rows($check_email) > 0){
        $message = "<div class='bg-red-100 border-l-4 border-red-500 text-red-700 p-4 rounded-lg mb-6'>Email is already taken by another user.</div>";
    } else {
        if(!empty($password)){
            // Update email and password
            $hashed_password = password_hash($password, PASSWORD_DEFAULT);
            mysqli_query($conn, "UPDATE users SET email='$email', password='$hashed_password' WHERE id='$user_id'");
            $message = "<div class='bg-green-100 border-l-4 border-green-500 text-green-700 p-4 rounded-lg mb-6'>Profile updated successfully including new password.</div>";
        } else {
            // Update email only
            mysqli_query($conn, "UPDATE users SET email='$email' WHERE id='$user_id'");
            $message = "<div class='bg-green-100 border-l-4 border-green-500 text-green-700 p-4 rounded-lg mb-6'>Email updated successfully.</div>";
        }
        
        // Refresh user info after update
        $query = mysqli_query($conn, "SELECT * FROM users WHERE id='$user_id'");
        $user = mysqli_fetch_assoc($query);
    }
}
?>

<div class="p-4 md:p-8">

    <!-- HEADER -->
    <div class="bg-gradient-to-r from-blue-900 to-blue-700 rounded-3xl p-6 md:p-8 text-white mb-8 shadow-lg">
        <div class="flex items-center gap-4">
            <div class="w-16 h-16 bg-white/20 rounded-full flex items-center justify-center text-3xl font-bold">
                <?= strtoupper(substr($user['fullname'], 0, 1)) ?>
            </div>
            <div>
                <h1 class="text-3xl md:text-4xl font-black">My Profile</h1>
                <p class="text-blue-100 mt-2">Update your login credentials and email address.</p>
            </div>
        </div>
    </div>

    <!-- PROFILE FORM -->
    <div class="bg-white rounded-3xl shadow-sm border border-gray-100 p-6 md:p-8 max-w-2xl mx-auto">
        
        <?= $message ?>
        
        <form method="POST">
            
            <div class="mb-6">
                <label class="block text-gray-700 font-semibold mb-2">Full Name (Read Only)</label>
                <input type="text" value="<?= htmlspecialchars($user['fullname']) ?>" readonly
                       class="w-full border border-gray-200 bg-gray-50 rounded-2xl p-3 text-gray-500 cursor-not-allowed">
            </div>

            <div class="mb-6">
                <label class="block text-gray-700 font-semibold mb-2">Email Address</label>
                <input type="email" name="email" value="<?= htmlspecialchars($user['email']) ?>" required
                       class="w-full border border-gray-300 rounded-2xl p-3 focus:outline-none focus:ring-2 focus:ring-blue-300 transition">
            </div>

            <div class="mb-8">
                <label class="block text-gray-700 font-semibold mb-2">New Password</label>
                <input type="password" name="password" placeholder="Leave blank to keep current password"
                       class="w-full border border-gray-300 rounded-2xl p-3 focus:outline-none focus:ring-2 focus:ring-blue-300 transition">
                <p class="text-xs text-gray-500 mt-2 ml-1">If you don't want to change your password, simply leave this field blank.</p>
            </div>
            
            <button type="submit" name="update_profile"
                    class="w-full bg-blue-800 hover:bg-blue-900 text-white font-bold py-3 rounded-2xl transition duration-300 shadow-lg">
                <i class="fa fa-save mr-2"></i> Save Changes
            </button>
            
        </form>
    </div>

</div>

<?php include 'footer.php'; ?>
