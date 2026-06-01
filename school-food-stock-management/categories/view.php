<?php
include '../includes/header.php';
include '../config/db.php';

$categories = mysqli_query($conn,
    "SELECT c.*, COUNT(fi.id) as item_count
     FROM food_categories c
     LEFT JOIN food_items fi ON c.id = fi.category_id
     GROUP BY c.id ORDER BY c.name");
?>
<?php include '../includes/sidebar.php'; ?>

<div class="flex items-center justify-between mb-6">
    <h1 class="text-2xl font-bold text-green-900">🏷️ Food Categories</h1>
    <a href="add.php" class="bg-green-700 hover:bg-green-800 text-white px-5 py-2 rounded-xl text-sm font-semibold transition">
        <i class="fa fa-plus mr-1"></i> Add Category
    </a>
</div>

<div class="card">
    <table>
        <thead>
            <tr><th>#</th><th>Category Name</th><th>Description</th><th>Food Items</th><th>Created</th><th>Actions</th></tr>
        </thead>
        <tbody>
        <?php $i=1; while ($row = mysqli_fetch_assoc($categories)): ?>
        <tr>
            <td class="text-gray-400"><?= $i++ ?></td>
            <td class="font-semibold text-gray-800"><?= htmlspecialchars($row['name']) ?></td>
            <td class="text-gray-500"><?= htmlspecialchars($row['description'] ?? '—') ?></td>
            <td><span class="badge-blue"><?= $row['item_count'] ?> items</span></td>
            <td class="text-gray-400"><?= date('d M Y', strtotime($row['created_at'])) ?></td>
            <td class="flex gap-2">
                <a href="edit.php?id=<?= $row['id'] ?>" class="edit-btn"><i class="fa fa-edit"></i></a>
                <a href="delete.php?id=<?= $row['id'] ?>" class="delete-btn"
                   onclick="return confirm('Delete this category?')"><i class="fa fa-trash"></i></a>
            </td>
        </tr>
        <?php endwhile; ?>
        <?php if (mysqli_num_rows($categories) === 0): ?>
        <tr><td colspan="6" class="text-center text-gray-400 py-8">No categories found. <a href="add.php" class="text-green-600 underline">Add one</a></td></tr>
        <?php endif; ?>
        </tbody>
    </table>
</div>

<?php include '../includes/footer.php'; ?>
