<?php
include '../includes/header.php';
include '../config/db.php';

$success = $error = '';

if (isset($_POST['save'])) {
    $name     = trim($_POST['name']);
    $phone    = trim($_POST['phone']);
    $email    = trim($_POST['email']);
    $address  = trim($_POST['address']);
    $products = trim($_POST['products_supplied']);
    $status   = $_POST['status'];

    if (empty($name)) {
        $error = "Supplier name is required.";
    } else {
        $stmt = mysqli_prepare($conn,
            "INSERT INTO food_suppliers (name, phone, email, address, products_supplied, status) VALUES (?,?,?,?,?,?)");
        mysqli_stmt_bind_param($stmt, 'ssssss', $name, $phone, $email, $address, $products, $status);
        $success = mysqli_stmt_execute($stmt) ? "Supplier added successfully." : "Failed to add supplier.";
    }
}
?>
<?php include '../includes/sidebar.php'; ?>

<div class="max-w-2xl mx-auto">
    <div class="flex items-center justify-between mb-6">
        <h1 class="text-2xl font-bold text-green-900">🚚 Add Supplier</h1>
        <a href="view.php" class="view-btn"><i class="fa fa-list mr-1"></i> View All</a>
    </div>
    <?php if ($success): ?><div class="bg-green-100 border border-green-300 text-green-800 p-4 rounded-xl mb-4"><?= $success ?></div><?php endif; ?>
    <?php if ($error): ?><div class="bg-red-100 border border-red-300 text-red-800 p-4 rounded-xl mb-4"><?= $error ?></div><?php endif; ?>
    <div class="card">
        <form method="POST" class="space-y-4">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Supplier Name <span class="text-red-500">*</span></label>
                    <input type="text" name="name" placeholder="e.g. Fresh Foods Ltd" required>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Phone</label>
                    <input type="text" name="phone" placeholder="+255 700 000 000">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Email</label>
                    <input type="email" name="email" placeholder="supplier@email.com">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Status</label>
                    <select name="status">
                        <option value="active">Active</option>
                        <option value="inactive">Inactive</option>
                    </select>
                </div>
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Address</label>
                <textarea name="address" rows="2" placeholder="Physical address..."></textarea>
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Products Supplied</label>
                <textarea name="products_supplied" rows="2" placeholder="e.g. Rice, Maize, Cooking Oil..."></textarea>
            </div>
            <button type="submit" name="save" class="w-full bg-green-700 hover:bg-green-800 text-white py-3 rounded-xl font-semibold">
                <i class="fa fa-save mr-2"></i> Save Supplier
            </button>
        </form>
    </div>
</div>

<?php include '../includes/footer.php'; ?>
