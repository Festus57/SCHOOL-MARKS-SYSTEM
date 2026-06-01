<?php
include '../includes/header.php';
include '../config/db.php';

$id  = (int)($_GET['id'] ?? 0);
$row = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM food_categories WHERE id=$id"));
if (!$row) { header("Location: view.php"); exit(); }

$success = $error = '';

if (isset($_POST['update'])) {
    $name = trim($_POST['name']);
    $desc = trim($_POST['description']);
    $stmt = mysqli_prepare($conn, "UPDATE food_categories SET name=?, description=? WHERE id=?");
    mysqli_stmt_bind_param($stmt, 'ssi', $name, $desc, $id);
    if (mysqli_stmt_execute($stmt)) {
        $success = "Category updated successfully.";
        $row['name'] = $name; $row['description'] = $desc;
    } else {
        $error = "Update failed.";
    }
}
?>
<?php include '../includes/sidebar.php'; ?>

<div class="max-w-lg mx-auto">
    <div class="flex items-center justify-between mb-6">
        <h1 class="text-2xl font-bold text-green-900">Edit Category</h1>
        <a href="view.php" class="view-btn"><i class="fa fa-list mr-1"></i> View All</a>
    </div>
    <?php if ($success): ?><div class="bg-green-100 border border-green-300 text-green-800 p-4 rounded-xl mb-4"><?= $success ?></div><?php endif; ?>
    <?php if ($error): ?><div class="bg-red-100 border border-red-300 text-red-800 p-4 rounded-xl mb-4"><?= $error ?></div><?php endif; ?>
    <div class="card">
        <form method="POST" class="space-y-4">
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Category Name</label>
                <input type="text" name="name" value="<?= htmlspecialchars($row['name']) ?>" required>
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Description</label>
                <textarea name="description" rows="3"><?= htmlspecialchars($row['description'] ?? '') ?></textarea>
            </div>
            <button type="submit" name="update" class="w-full bg-green-700 hover:bg-green-800 text-white py-3 rounded-xl font-semibold">
                <i class="fa fa-save mr-2"></i> Update Category
            </button>
        </form>
    </div>
</div>

<?php include '../includes/footer.php'; ?>
