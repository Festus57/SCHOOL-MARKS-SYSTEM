<?php
include '../includes/header.php';
include '../config/db.php';

if ($_SESSION['food_role'] !== 'admin') {
    header("Location: ../dashboard/index.php");
    exit();
}

$success = $error = '';

if (isset($_POST['register'])) {
    $fullname = trim($_POST['fullname']);
    $email    = trim($_POST['email']);
    $phone    = trim($_POST['phone']);
    $role     = $_POST['role'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

    $check = mysqli_query($conn, "SELECT id FROM food_users WHERE email='" . mysqli_real_escape_string($conn, $email) . "'");
    if (mysqli_num_rows($check) > 0) {
        $error = "Email already registered.";
    } else {
        $stmt = mysqli_prepare($conn, "INSERT INTO food_users (fullname, email, password, role, phone) VALUES (?,?,?,?,?)");
        mysqli_stmt_bind_param($stmt, 'sssss', $fullname, $email, $password, $role, $phone);
        if (mysqli_stmt_execute($stmt)) {
            $success = "User registered successfully.";
        } else {
            $error = "Failed to register user.";
        }
    }
}
?>
<?php include '../includes/sidebar.php'; ?>

<div class="max-w-xl mx-auto">
    <div class="flex items-center justify-between mb-6">
        <h1 class="text-2xl font-bold text-green-900">Register New User</h1>
        <a href="../users/view.php" class="view-btn"><i class="fa fa-list mr-1"></i> View Users</a>
    </div>

    <?php if ($success): ?><div class="bg-green-100 border border-green-300 text-green-800 p-4 rounded-xl mb-5"><?= $success ?></div><?php endif; ?>
    <?php if ($error): ?><div class="bg-red-100 border border-red-300 text-red-800 p-4 rounded-xl mb-5"><?= $error ?></div><?php endif; ?>

    <div class="card">
        <form method="POST" class="space-y-4">
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Full Name</label>
                <input type="text" name="fullname" placeholder="Enter full name" required>
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Email Address</label>
                <input type="email" name="email" placeholder="Enter email" required>
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Phone</label>
                <input type="text" name="phone" placeholder="Enter phone number">
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Role</label>
                <select name="role" required>
                    <option value="">-- Select Role --</option>
                    <option value="admin">Administrator</option>
                    <option value="storekeeper">Store Keeper</option>
                    <option value="kitchen_manager">Kitchen Manager</option>
                    <option value="accountant">Accountant</option>
                </select>
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Password</label>
                <input type="password" name="password" placeholder="Set password" required>
            </div>
            <button type="submit" name="register"
                class="w-full bg-green-700 hover:bg-green-800 text-white py-3 rounded-xl font-semibold">
                <i class="fa fa-user-plus mr-2"></i> Register User
            </button>
        </form>
    </div>
</div>

<?php include '../includes/footer.php'; ?>
