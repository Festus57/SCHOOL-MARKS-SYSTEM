<?php
include '../includes/header.php';
include '../config/db.php';

$id  = (int)($_GET['id'] ?? 0);
$row = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM food_suppliers WHERE id=$id"));
if (!$row) { header("Location: view.php"); exit(); }

$success = $error = '';

if (isset($_POST['update'])) {
    $name     = trim($_POST['name']);
    $phone    = trim($_POST['phone']);
    $email    = trim($_POST['email']);
    $address  = trim($_POST['address']);
    $products = trim($_POST['products_supplied']);
    $status   = $_POST['status'];

    $stmt = mysqli_prepare($conn,
        "UPDATE food_suppliers SET name=?, phone=?, email=?, address=?, products_supplied=?, status=? WHERE id=?");
    mysqli_stmt_bind_param($stmt, 'ssssssi', $name, $phone, $email, $address, $products, $status, $id);
    if (mysqli_stmt_execute($stmt)) {
        $success = "Supplier updated successfully.";
        $row = array_merge($row, compact('name','phone','email','address','products','status'));
    } else {
        $error = "Update failed.";
    }
}
?>
<?php include '../includes/sidebar.php'; ?>

<div class="max-w-2xl mx-auto">
    <div class="flex items-center justify-between mb-6">
        <h1 class="text-2xl font-bold text-green-900">✏️ Edit Supplier</h1>
        <a href="view.php" class="view-btn"><i class="fa fa-list mr-1"></i> View All</a>
    </div>
    <?php if ($success): ?><div class="bg-green-100 border border-green-300 text-green-800 p-4 rounded-xl mb-4"><?= $success ?></div><?php endif; ?>
    <?php if ($error): ?><div class="bg-red-100 border border-red-300 text-red-800 p-4 rounded-xl mb-4"><?= $error ?></div><?php endif; ?>
    <div class="card">
        <form method="POST" class="space-y-4">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Supplier Name</label>
                    <input type="text" name="name" value="<?= htmlspecialchars($row['name']) ?>" required>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Phone</label>
                    <input type="text" name="phone" value="<?= htmlspecialchars($row['phone'] ?? '') ?>">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Email</label>
                    <input type="email" name="email" value="<?= htmlspecialchars($row['email'] ?? '') ?>">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Status</label>
                    <select name="status">
                        <option value="active"   <?= $row['status']==='active'  ?'selected':'' ?>>Active</option>
                        <option value="inactive" <?= $row['status']==='inactive'?'selected':'' ?>>Inactive</option>
                    </select>
                </div>
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Address</label>
                <textarea name="address" rows="2"><?= htmlspecialchars($row['address'] ?? '') ?></textarea>
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Products Supplied</label>
                <textarea name="products_supplied" rows="2"><?= htmlspecialchars($row['products_supplied'] ?? '') ?></textarea>
            </div>
            <button type="submit" name="update" class="w-full bg-green-700 hover:bg-green-800 text-white py-3 rounded-xl font-semibold">
                <i class="fa fa-save mr-2"></i> Update Supplier
            </button>
        </form>
    </div>
</div>

<?php include '../includes/footer.php'; ?>
