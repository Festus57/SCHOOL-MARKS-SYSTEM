<?php
include '../includes/header.php';
include '../config/db.php';
if ($_SESSION['food_role'] !== 'admin') { header("Location: ../dashboard/index.php"); exit(); }

$users = mysqli_query($conn, "SELECT * FROM food_users ORDER BY created_at DESC");
?>
<?php include '../includes/sidebar.php'; ?>

<div class="flex items-center justify-between mb-6">
    <h1 class="text-2xl font-bold text-green-900">👥 User Management</h1>
    <a href="../auth/register.php" class="bg-green-700 hover:bg-green-800 text-white px-5 py-2 rounded-xl text-sm font-semibold">
        <i class="fa fa-user-plus mr-1"></i> Add User
    </a>
</div>

<div class="card overflow-x-auto">
    <table>
        <thead><tr><th>#</th><th>Full Name</th><th>Email</th><th>Phone</th><th>Role</th><th>Status</th><th>Joined</th><th>Actions</th></tr></thead>
        <tbody>
        <?php $i=1; while ($row = mysqli_fetch_assoc($users)):
            $rc = ['admin'=>'badge-red','storekeeper'=>'badge-blue','kitchen_manager'=>'badge-yellow','accountant'=>'badge-green'][$row['role']] ?? 'badge-blue';
        ?>
        <tr>
            <td class="text-gray-400"><?= $i++ ?></td>
            <td class="font-semibold">
                <div class="flex items-center gap-2">
                    <div class="w-8 h-8 bg-green-700 text-white rounded-full flex items-center justify-center text-xs font-bold"><?= strtoupper(substr($row['fullname'],0,1)) ?></div>
                    <?= htmlspecialchars($row['fullname']) ?>
                </div>
            </td>
            <td><?= htmlspecialchars($row['email']) ?></td>
            <td><?= htmlspecialchars($row['phone'] ?? '—') ?></td>
            <td><span class="<?= $rc ?>"><?= ucwords(str_replace('_',' ',$row['role'])) ?></span></td>
            <td><?= $row['status']==='active' ? '<span class="badge-green">Active</span>' : '<span class="badge-red">Inactive</span>' ?></td>
            <td class="text-gray-400"><?= date('d M Y', strtotime($row['created_at'])) ?></td>
            <td class="flex gap-2">
                <a href="edit.php?id=<?= $row['id'] ?>" class="edit-btn"><i class="fa fa-edit"></i></a>
                <?php if ($row['id'] != $_SESSION['food_user_id']): ?>
                <a href="delete.php?id=<?= $row['id'] ?>" class="delete-btn" onclick="return confirm('Delete this user?')"><i class="fa fa-trash"></i></a>
                <?php endif; ?>
            </td>
        </tr>
        <?php endwhile; ?>
        </tbody>
    </table>
</div>

<?php include '../includes/footer.php'; ?>
