<?php
include '../includes/header.php';
include '../config/db.php';

// Admin only
if ($_SESSION['food_role'] !== 'admin') {
    header("Location: ../dashboard/index.php"); exit();
}

$success = $error = '';

// ── ADD USER ─────────────────────────────────────────────────
if (isset($_POST['save'])) {
    $fullname = trim($_POST['fullname']);
    $email    = trim($_POST['email']);
    $phone    = trim($_POST['phone']);
    $role     = $_POST['role'];
    $username_val = trim($_POST['username'] ?? '');
    $pw       = password_hash($_POST['password'], PASSWORD_DEFAULT);

    // Check duplicate email
    $check = mysqli_query($conn, "SELECT id FROM food_users WHERE email='".mysqli_real_escape_string($conn,$email)."'");
    if (mysqli_num_rows($check) > 0) {
        $error = "Email already registered.";
    } elseif (empty($fullname) || empty($email) || empty($_POST['password'])) {
        $error = "Full name, email and password are required.";
    } else {
        $fn = mysqli_real_escape_string($conn,$fullname);
        $em = mysqli_real_escape_string($conn,$email);
        $ph = mysqli_real_escape_string($conn,$phone);
        $stmt = mysqli_prepare($conn,
            "INSERT INTO food_users (fullname,email,password,role,phone) VALUES (?,?,?,?,?)");
        mysqli_stmt_bind_param($stmt,'sssss',$fn,$em,$pw,$role,$ph);
        if (mysqli_stmt_execute($stmt)) {
            $success = "User added successfully.";
        } else {
            $error = "Failed: ".mysqli_error($conn);
        }
    }
}

// ── TOGGLE STATUS ────────────────────────────────────────────
if (isset($_GET['toggle'])) {
    $tid = (int)$_GET['toggle'];
    $cur = mysqli_fetch_assoc(mysqli_query($conn,"SELECT status FROM food_users WHERE id=$tid"));
    $ns  = $cur['status']==='active' ? 'inactive' : 'active';
    mysqli_query($conn,"UPDATE food_users SET status='$ns' WHERE id=$tid AND id!='{$_SESSION['food_user_id']}'");
    header("Location: view.php?msg=toggled"); exit();
}

// ── DELETE ───────────────────────────────────────────────────
if (isset($_GET['delete'])) {
    $did = (int)$_GET['delete'];
    if ($did !== (int)$_SESSION['food_user_id']) {
        mysqli_query($conn,"DELETE FROM food_users WHERE id=$did");
    }
    header("Location: view.php?msg=deleted"); exit();
}

// ── LOAD USERS ───────────────────────────────────────────────
$filter = $_GET['role'] ?? 'all';
$where  = $filter === 'all' ? '' : "WHERE role='".mysqli_real_escape_string($conn,$filter)."'";
$users  = mysqli_query($conn,"SELECT * FROM food_users $where ORDER BY role,fullname");

$counts = [];
foreach (['all','admin','storekeeper','kitchen_manager','accountant'] as $r) {
    $w = $r === 'all' ? '' : "WHERE role='$r'";
    $counts[$r] = mysqli_fetch_assoc(mysqli_query($conn,"SELECT COUNT(*) c FROM food_users $w"))['c'];
}
?>
<?php include '../includes/sidebar.php'; ?>

<div class="flex items-center justify-between mb-6">
    <div>
        <h1 class="text-2xl font-bold text-green-900">👥 User Management</h1>
        <p class="text-gray-500 text-sm mt-1">Manage system users and their access roles</p>
    </div>
    <button onclick="document.getElementById('addForm').classList.toggle('hidden')"
        class="btn btn-primary flex items-center gap-2">
        <i class="fa fa-user-plus"></i> Add User
    </button>
</div>

<!-- ALERTS -->
<?php if ($success): ?>
<div class="bg-green-50 border border-green-300 text-green-800 p-4 rounded-xl mb-5 flex items-center gap-3">
    <i class="fa fa-check-circle text-green-500 text-lg"></i> <?= $success ?>
</div>
<?php endif; ?>
<?php if ($error): ?>
<div class="bg-red-50 border border-red-300 text-red-700 p-4 rounded-xl mb-5 flex items-center gap-3">
    <i class="fa fa-times-circle text-red-400 text-lg"></i> <?= $error ?>
</div>
<?php endif; ?>
<?php if (isset($_GET['msg'])): ?>
<div class="bg-blue-50 border border-blue-200 text-blue-700 p-3 rounded-xl mb-5 text-sm">
    <?= $_GET['msg']==='deleted'?'User deleted.':'User status updated.' ?>
</div>
<?php endif; ?>

<!-- ADD USER FORM -->
<div id="addForm" class="card mb-6 <?= $error?'':'hidden' ?>">
    <h2 class="font-bold text-green-900 text-lg mb-4">Add New User</h2>
    <form method="POST" class="grid grid-cols-1 md:grid-cols-3 gap-4">
        <div>
            <label class="block text-xs font-semibold text-gray-600 mb-1">Full Name <span class="text-red-500">*</span></label>
            <input type="text" name="fullname" placeholder="John Doe" required>
        </div>
        <div>
            <label class="block text-xs font-semibold text-gray-600 mb-1">Email <span class="text-red-500">*</span></label>
            <input type="email" name="email" placeholder="user@example.com" required>
        </div>
        <div>
            <label class="block text-xs font-semibold text-gray-600 mb-1">Phone</label>
            <input type="text" name="phone" placeholder="+255 700 000 000">
        </div>
        <div>
            <label class="block text-xs font-semibold text-gray-600 mb-1">Role <span class="text-red-500">*</span></label>
            <select name="role" required>
                <option value="admin">Administrator</option>
                <option value="storekeeper" selected>Store Keeper</option>
                <option value="kitchen_manager">Kitchen Manager</option>
                <option value="accountant">Accountant</option>
            </select>
        </div>
        <div>
            <label class="block text-xs font-semibold text-gray-600 mb-1">Password <span class="text-red-500">*</span></label>
            <input type="password" name="password" placeholder="Set password" required>
        </div>
        <div class="flex items-end">
            <button type="submit" name="save"
                class="w-full bg-green-700 hover:bg-green-800 text-white py-2.5 rounded-xl font-semibold text-sm transition">
                <i class="fa fa-save mr-1"></i> Save User
            </button>
        </div>
    </form>
</div>

<!-- ROLE FILTER TABS -->
<div class="flex gap-2 mb-5 flex-wrap">
    <?php
    $tabs = ['all'=>'All Users','admin'=>'Admins','storekeeper'=>'Store Keepers',
             'kitchen_manager'=>'Kitchen Managers','accountant'=>'Accountants'];
    foreach ($tabs as $k=>$v):
    ?>
    <a href="view.php?role=<?= $k ?>"
       class="px-4 py-2 rounded-xl text-xs font-semibold transition <?= $filter===$k?'bg-green-700 text-white':'bg-white text-gray-600 border border-gray-200 hover:bg-green-50' ?>">
        <?= $v ?> <span class="<?= $filter===$k?'opacity-70':'text-gray-400' ?>">(<?= $counts[$k] ?>)</span>
    </a>
    <?php endforeach; ?>
</div>

<!-- USERS TABLE -->
<div class="card overflow-x-auto p-0 overflow-hidden">
    <table>
        <thead>
            <tr>
                <th style="padding-left:20px">#</th>
                <th>User</th>
                <th>Email</th>
                <th>Phone</th>
                <th>Role</th>
                <th>Status</th>
                <th>Joined</th>
                <th style="padding-right:20px;text-align:right">Actions</th>
            </tr>
        </thead>
        <tbody>
        <?php $i=1; while ($row = mysqli_fetch_assoc($users)):
            $role_badge = [
                'admin'           => '<span class="badge-red">Admin</span>',
                'storekeeper'     => '<span class="badge-blue">Store Keeper</span>',
                'kitchen_manager' => '<span class="badge-yellow">Kitchen Mgr</span>',
                'accountant'      => '<span class="badge-green">Accountant</span>',
            ][$row['role']] ?? '<span class="badge-blue">'.ucfirst($row['role']).'</span>';
            $is_me = $row['id'] == $_SESSION['food_user_id'];
        ?>
        <tr>
            <td style="padding-left:20px;color:#94a3b8"><?= $i++ ?></td>
            <td>
                <div style="display:flex;align-items:center;gap:10px">
                    <div style="width:36px;height:36px;background:#14532d;color:white;border-radius:50%;display:flex;align-items:center;justify-content:center;font-weight:800;font-size:13px;flex-shrink:0">
                        <?= strtoupper(substr($row['fullname'],0,1)) ?>
                    </div>
                    <div>
                        <p class="font-semibold text-gray-800" style="font-size:13px"><?= htmlspecialchars($row['fullname']) ?></p>
                        <?php if($is_me): ?><span style="font-size:10px;color:#16a34a;font-weight:600">● You</span><?php endif; ?>
                    </div>
                </div>
            </td>
            <td class="text-gray-600"><?= htmlspecialchars($row['email']) ?></td>
            <td class="text-gray-500"><?= htmlspecialchars($row['phone'] ?? '—') ?></td>
            <td><?= $role_badge ?></td>
            <td>
                <?php if ($row['status']==='active'): ?>
                <span class="badge-green">● Active</span>
                <?php else: ?>
                <span class="badge-red">○ Inactive</span>
                <?php endif; ?>
            </td>
            <td class="text-gray-400" style="font-size:12px"><?= date('d M Y', strtotime($row['created_at'])) ?></td>
            <td style="padding-right:20px;text-align:right">
                <div style="display:flex;gap:6px;justify-content:flex-end">
                    <a href="edit.php?id=<?= $row['id'] ?>" class="action-btn edit-btn">
                        <i class="fa fa-edit"></i>
                    </a>
                    <?php if (!$is_me): ?>
                    <a href="view.php?toggle=<?= $row['id'] ?>"
                       style="background:<?=$row['status']==='active'?'#f97316':'#16a34a'?>;color:white;padding:6px 12px;border-radius:7px;font-size:12px;text-decoration:none;display:inline-block"
                       title="<?= $row['status']==='active'?'Deactivate':'Activate' ?>">
                        <i class="fa <?= $row['status']==='active'?'fa-ban':'fa-check' ?>"></i>
                    </a>
                    <a href="view.php?delete=<?= $row['id'] ?>" class="action-btn delete-btn"
                       onclick="return confirm('Delete <?= htmlspecialchars(addslashes($row['fullname'])) ?>?')">
                        <i class="fa fa-trash"></i>
                    </a>
                    <?php else: ?>
                    <span style="color:#94a3b8;font-size:11px;padding:6px 4px">Protected</span>
                    <?php endif; ?>
                </div>
            </td>
        </tr>
        <?php endwhile; ?>
        <?php if (mysqli_num_rows($users) === 0): ?>
        <tr>
            <td colspan="8" style="text-align:center;padding:50px;color:#94a3b8">
                <div style="font-size:40px;margin-bottom:10px">👥</div>
                No users found for this role.
            </td>
        </tr>
        <?php endif; ?>
        </tbody>
    </table>
</div>

<?php include '../includes/footer.php'; ?>
