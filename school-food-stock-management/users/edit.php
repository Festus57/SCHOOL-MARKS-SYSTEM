<?php
include '../includes/header.php';
include '../config/db.php';
if ($_SESSION['food_role'] !== 'admin') { header("Location: ../dashboard/index.php"); exit(); }

$id  = (int)($_GET['id'] ?? 0);
$row = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM food_users WHERE id=$id"));
if (!$row) { header("Location: view.php"); exit(); }

$success = $error = '';

if (isset($_POST['update'])) {
    $fullname = trim($_POST['fullname']);
    $email    = trim($_POST['email']);
    $phone    = trim($_POST['phone']);
    $role     = $_POST['role'];
    $status   = $_POST['status'];

    if (!empty($_POST['password'])) {
        $pw   = password_hash($_POST['password'], PASSWORD_DEFAULT);
        $stmt = mysqli_prepare($conn, "UPDATE food_users SET fullname=?,email=?,phone=?,role=?,status=?,password=? WHERE id=?");
        mysqli_stmt_bind_param($stmt, 'ssssssi', $fullname, $email, $phone, $role, $status, $pw, $id);
    } else {
        $stmt = mysqli_prepare($conn, "UPDATE food_users SET fullname=?,email=?,phone=?,role=?,status=? WHERE id=?");
        mysqli_stmt_bind_param($stmt, 'sssssi', $fullname, $email, $phone, $role, $status, $id);
    }

    if (mysqli_stmt_execute($stmt)) {
        $success = "User updated successfully.";
        $row = array_merge($row, compact('fullname','email','phone','role','status'));
    } else {
        $error = "Update failed: " . mysqli_error($conn);
    }
}
?>
<?php include '../includes/sidebar.php'; ?>

<div class="max-w-xl mx-auto">
    <div class="flex items-center justify-between mb-6">
        <h1 class="text-2xl font-bold text-green-900">✏️ Edit User</h1>
        <a href="view.php" class="view-btn"><i class="fa fa-list mr-1"></i> View All</a>
    </div>
    <?php if ($success): ?><div class="bg-green-100 border border-green-300 text-green-800 p-4 rounded-xl mb-4"><?= $success ?></div><?php endif; ?>
    <?php if ($error): ?><div class="bg-red-100 border border-red-300 text-red-800 p-4 rounded-xl mb-4"><?= $error ?></div><?php endif; ?>
    <div class="card">
        <form method="POST" class="space-y-4">
            <div><label class="block text-sm font-medium text-gray-700 mb-1">Full Name</label><input type="text" name="fullname" value="<?= htmlspecialchars($row['fullname']) ?>" required></div>
            <div><label class="block text-sm font-medium text-gray-700 mb-1">Email</label><input type="email" name="email" value="<?= htmlspecialchars($row['email']) ?>" required></div>
            <div><label class="block text-sm font-medium text-gray-700 mb-1">Phone</label><input type="text" name="phone" value="<?= htmlspecialchars($row['phone'] ?? '') ?>"></div>
            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Role</label>
                    <select name="role">
                        <option value="admin"           <?= $row['role']==='admin'           ?'selected':'' ?>>Administrator</option>
                        <option value="storekeeper"     <?= $row['role']==='storekeeper'     ?'selected':'' ?>>Store Keeper</option>
                        <option value="kitchen_manager" <?= $row['role']==='kitchen_manager' ?'selected':'' ?>>Kitchen Manager</option>
                        <option value="accountant"      <?= $row['role']==='accountant'      ?'selected':'' ?>>Accountant</option>
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Status</label>
                    <select name="status">
                        <option value="active"   <?= $row['status']==='active'  ?'selected':'' ?>>Active</option>
                        <option value="inactive" <?= $row['status']==='inactive'?'selected':'' ?>>Inactive</option>
                    </select>
                </div>
            </div>
            <div><label class="block text-sm font-medium text-gray-700 mb-1">New Password <span class="text-gray-400 text-xs">(leave blank to keep current)</span></label><input type="password" name="password" placeholder="Enter new password"></div>
            <button type="submit" name="update" class="w-full bg-green-700 hover:bg-green-800 text-white py-3 rounded-xl font-semibold"><i class="fa fa-save mr-2"></i> Update User</button>
        </form>
    </div>
</div>

<?php include '../includes/footer.php'; ?>
