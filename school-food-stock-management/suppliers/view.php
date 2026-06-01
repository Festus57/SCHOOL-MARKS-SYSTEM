<?php
include '../includes/header.php';
include '../config/db.php';

$suppliers = mysqli_query($conn, "SELECT * FROM food_suppliers ORDER BY name");
?>
<?php include '../includes/sidebar.php'; ?>

<div class="flex items-center justify-between mb-6">
    <h1 class="text-2xl font-bold text-green-900">🚚 Suppliers</h1>
    <a href="add.php" class="bg-green-700 hover:bg-green-800 text-white px-5 py-2 rounded-xl text-sm font-semibold transition">
        <i class="fa fa-plus mr-1"></i> Add Supplier
    </a>
</div>

<div class="card overflow-x-auto">
    <table>
        <thead>
            <tr><th>#</th><th>Supplier Name</th><th>Phone</th><th>Email</th><th>Address</th><th>Products Supplied</th><th>Status</th><th>Actions</th></tr>
        </thead>
        <tbody>
        <?php $i=1; while ($row = mysqli_fetch_assoc($suppliers)): ?>
        <tr>
            <td class="text-gray-400"><?= $i++ ?></td>
            <td class="font-semibold text-gray-800"><?= htmlspecialchars($row['name']) ?></td>
            <td class="text-gray-600"><?= htmlspecialchars($row['phone'] ?? '—') ?></td>
            <td class="text-gray-600"><?= htmlspecialchars($row['email'] ?? '—') ?></td>
            <td class="text-gray-500 max-w-xs truncate"><?= htmlspecialchars($row['address'] ?? '—') ?></td>
            <td class="text-gray-500 max-w-xs truncate"><?= htmlspecialchars($row['products_supplied'] ?? '—') ?></td>
            <td><?= $row['status']==='active' ? '<span class="badge-green">Active</span>' : '<span class="badge-red">Inactive</span>' ?></td>
            <td class="flex gap-2">
                <a href="edit.php?id=<?= $row['id'] ?>" class="edit-btn"><i class="fa fa-edit"></i></a>
                <a href="delete.php?id=<?= $row['id'] ?>" class="delete-btn" onclick="return confirm('Delete this supplier?')"><i class="fa fa-trash"></i></a>
            </td>
        </tr>
        <?php endwhile; ?>
        <?php if (mysqli_num_rows($suppliers) === 0): ?>
        <tr><td colspan="8" class="text-center text-gray-400 py-8">No suppliers found. <a href="add.php" class="text-green-600 underline">Add one</a></td></tr>
        <?php endif; ?>
        </tbody>
    </table>
</div>

<?php include '../includes/footer.php'; ?>
