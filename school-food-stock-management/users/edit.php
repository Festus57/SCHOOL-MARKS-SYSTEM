<?php
include '../includes/header.php';
include '../config/db.php';

if ($_SESSION['food_role'] !== 'admin') {
    header("Location: ../dashboard/index.php"); exit();
}

$id  = (int)($_GET['id'] ?? 0);
$row = mysqli_fetch_assoc(mysqli_query($conn,"SELECT * FROM food_users WHERE id=$id"));
if (!$row) { header("Location: view.php"); exit(); }

$success = $error = '';

if (isset($_POST['update'])) {
    $fullname = trim($_POST['fullname']);
    $email    = trim($_POST['email']);
    $phone    = trim($_POST['phone']);
    $role     = $_POST['role'];
    $status   = $_POST['status'];

    $fn = mysqli_real_escape_string($conn,$fullname);
    $em = mysqli_real_escape_string($conn,$email);
    $ph = mysqli_real_escape_string($conn,$phone);

    if (!empty($_POST['password'])) {
        $pw   = password_hash($_POST['password'], PASSWORD_DEFAULT);
        $stmt = mysqli_prepare($conn,
            "UPDATE food_users SET fullname=?,email=?,phone=?,role=?,status=?,password=? WHERE id=?");
        mysqli_stmt_bind_param($stmt,'ssssssi',$fn,$em,$ph,$role,$status,$pw,$id);
    } else {
        $stmt = mysqli_prepare($conn,
            "UPDATE food_users SET fullname=?,email=?,phone=?,role=?,status=? WHERE id=?");
        mysqli_stmt_bind_param($stmt,'sssssi',$fn,$em,$ph,$role,$status,$id);
    }

    if (mysqli_stmt_execute($stmt)) {
        $success = "User updated successfully.";
        $row = array_merge($row, ['fullname'=>$fullname,'email'=>$email,'phone'=>$phone,'role'=>$role,'status'=>$status]);
    } else {
        $error = "Update failed: ".mysqli_error($conn);
    }
}
?>
<?php include '../includes/sidebar.php'; ?>

<div class="flex items-center justify-between mb-6">
    <div>
        <h1 class="text-2xl font-bold text-green-900">✏️ Edit User</h1>
        <p class="text-gray-500 text-sm">Update user details and access role</p>
    </div>
    <a href="view.php" class="view-btn flex items-center gap-2"><i class="fa fa-list"></i> All Users</a>
</div>

<?php if ($success): ?>
<div class="bg-green-50 border border-green-300 text-green-800 p-4 rounded-xl mb-5 flex items-center gap-3">
    <i class="fa fa-check-circle text-green-500"></i> <?= $success ?>
</div>
<?php endif; ?>
<?php if ($error): ?>
<div class="bg-red-50 border border-red-300 text-red-700 p-4 rounded-xl mb-5 flex items-center gap-3">
    <i class="fa fa-times-circle text-red-400"></i> <?= $error ?>
</div>
<?php endif; ?>

<div class="card max-w-2xl">
    <!-- User avatar -->
    <div class="flex items-center gap-4 mb-6 pb-5 border-b border-gray-100">
        <div style="width:56px;height:56px;background:#14532d;color:white;border-radius:50%;display:flex;align-items:center;justify-content:center;font-weight:900;font-size:22px">
            <?= strtoupper(substr($row['fullname'],0,1)) ?>
        </div>
        <div>
            <p class="font-bold text-gray-800"><?= htmlspecialchars($row['fullname']) ?></p>
            <p class="text-gray-400 text-xs">ID: <?= $row['id'] ?> · Joined: <?= date('d M Y',strtotime($row['created_at'])) ?></p>
        </div>
    </div>

    <form method="POST" class="space-y-4">
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div>
                <label class="block text-xs font-semibold text-gray-600 mb-1">Full Name <span class="text-red-500">*</span></label>
                <input type="text" name="fullname" value="<?= htmlspecialchars($row['fullname']) ?>" required>
            </div>
            <div>
                <label class="block text-xs font-semibold text-gray-600 mb-1">Email <span class="text-red-500">*</span></label>
                <input type="email" name="email" value="<?= htmlspecialchars($row['email']) ?>" required>
            </div>
            <div>
                <label class="block text-xs font-semibold text-gray-600 mb-1">Phone</label>
                <input type="text" name="phone" value="<?= htmlspecialchars($row['phone']??'') ?>">
            </div>
            <div>
                <label class="block text-xs font-semibold text-gray-600 mb-1">Role</label>
                <select name="role">
                    <?php foreach (['admin'=>'Administrator','storekeeper'=>'Store Keeper','kitchen_manager'=>'Kitchen Manager','accountant'=>'Accountant'] as $v=>$l): ?>
                    <option value="<?= $v ?>" <?= $row['role']===$v?'selected':'' ?>><?= $l ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div>
                <label class="block text-xs font-semibold text-gray-600 mb-1">Status</label>
                <select name="status">
                    <option value="active"   <?= $row['status']==='active'  ?'selected':'' ?>>Active</option>
                    <option value="inactive" <?= $row['status']==='inactive'?'selected':'' ?>>Inactive</option>
                </select>
            </div>
            <div>
                <label class="block text-xs font-semibold text-gray-600 mb-1">New Password
                    <span class="text-gray-400 font-normal">(leave blank to keep current)</span>
                </label>
                <input type="password" name="password" placeholder="Enter new password">
            </div>
        </div>
        <div class="flex gap-3 pt-2">
            <button type="submit" name="update"
                class="bg-green-700 hover:bg-green-800 text-white py-2.5 px-8 rounded-xl font-semibold text-sm transition">
                <i class="fa fa-save mr-1"></i> Update User
            </button>
            <a href="view.php" class="bg-gray-100 hover:bg-gray-200 text-gray-600 py-2.5 px-6 rounded-xl font-semibold text-sm transition">
                Cancel
            </a>
        </div>
    </form>
</div>

<?php include '../includes/footer.php'; ?>
