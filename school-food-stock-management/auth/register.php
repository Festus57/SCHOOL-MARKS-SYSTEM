<?php
include '../includes/header.php';
include '../config/db.php';

if ($_SESSION['food_role'] !== 'admin') {
    header("Location: ../dashboard/index.php"); exit();
}

$success = $error = '';

if (isset($_POST['register'])) {
    $fullname = trim($_POST['fullname']);
    $email    = trim($_POST['email']);
    $phone    = trim($_POST['phone']);
    $role     = $_POST['role'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

    $check = mysqli_query($conn,"SELECT id FROM food_users WHERE email='".mysqli_real_escape_string($conn,$email)."'");
    if (mysqli_num_rows($check) > 0) {
        $error = "Email already registered.";
    } else {
        $fn = mysqli_real_escape_string($conn,$fullname);
        $em = mysqli_real_escape_string($conn,$email);
        $ph = mysqli_real_escape_string($conn,$phone);
        $stmt = mysqli_prepare($conn,
            "INSERT INTO food_users (fullname,email,password,role,phone) VALUES (?,?,?,?,?)");
        mysqli_stmt_bind_param($stmt,'sssss',$fn,$em,$password,$role,$ph);
        if (mysqli_stmt_execute($stmt)) {
            header("Location: ../users/view.php?msg=added"); exit();
        } else {
            $error = "Failed: ".mysqli_error($conn);
        }
    }
}
?>
<?php include '../includes/sidebar.php'; ?>

<div class="flex items-center justify-between mb-6">
    <h1 class="text-2xl font-bold text-green-900">➕ Register New User</h1>
    <a href="../users/view.php" class="action-btn view-btn"><i class="fa fa-list mr-1"></i> All Users</a>
</div>

<?php if ($error): ?>
<div class="bg-red-50 border border-red-300 text-red-700 p-4 rounded-xl mb-5"><?= $error ?></div>
<?php endif; ?>

<div class="card max-w-xl">
    <form method="POST" class="space-y-4">
        <div>
            <label class="block text-xs font-semibold text-gray-600 mb-1">Full Name *</label>
            <input type="text" name="fullname" placeholder="Enter full name" required>
        </div>
        <div>
            <label class="block text-xs font-semibold text-gray-600 mb-1">Email *</label>
            <input type="email" name="email" placeholder="user@email.com" required>
        </div>
        <div>
            <label class="block text-xs font-semibold text-gray-600 mb-1">Phone</label>
            <input type="text" name="phone" placeholder="+255 700 000 000">
        </div>
        <div>
            <label class="block text-xs font-semibold text-gray-600 mb-1">Role *</label>
            <select name="role" required>
                <option value="admin">Administrator</option>
                <option value="storekeeper" selected>Store Keeper</option>
                <option value="kitchen_manager">Kitchen Manager</option>
                <option value="accountant">Accountant</option>
            </select>
        </div>
        <div>
            <label class="block text-xs font-semibold text-gray-600 mb-1">Password *</label>
            <input type="password" name="password" placeholder="Set password" required>
        </div>
        <button type="submit" name="register"
            class="w-full btn btn-primary w-full py-3 text-sm transition">
            <i class="fa fa-user-plus mr-2"></i> Register User
        </button>
    </form>
</div>

<?php include '../includes/footer.php'; ?>
