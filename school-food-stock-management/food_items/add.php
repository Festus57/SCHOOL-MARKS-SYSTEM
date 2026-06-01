<?php
include '../includes/header.php';
include '../config/db.php';

$success = $error = '';
$categories = mysqli_query($conn, "SELECT * FROM food_categories ORDER BY name");

if (isset($_POST['save'])) {
    $name        = trim($_POST['name']);
    $category_id = (int)$_POST['category_id'];
    $quantity    = (float)$_POST['quantity'];
    $unit        = $_POST['unit'];
    $expiry_date = $_POST['expiry_date'] ?: null;
    $price       = (float)$_POST['price'];
    $description = trim($_POST['description']);
    $barcode     = trim($_POST['barcode']);

    if (empty($name)) {
        $error = "Item name is required.";
    } else {
        $stmt = mysqli_prepare($conn,
            "INSERT INTO food_items (name, category_id, quantity, unit, expiry_date, price, description, barcode)
             VALUES (?,?,?,?,?,?,?,?)");
        mysqli_stmt_bind_param($stmt, 'sidssdss', $name, $category_id, $quantity, $unit, $expiry_date, $price, $description, $barcode);
        $success = mysqli_stmt_execute($stmt) ? "Food item added successfully." : "Failed to add item.";
    }
}
?>
<?php include '../includes/sidebar.php'; ?>

<div class="max-w-2xl mx-auto">
    <div class="flex items-center justify-between mb-6">
        <h1 class="text-2xl font-bold text-green-900">📦 Add Food Item</h1>
        <a href="view.php" class="view-btn"><i class="fa fa-list mr-1"></i> View All</a>
    </div>
    <?php if ($success): ?><div class="bg-green-100 border border-green-300 text-green-800 p-4 rounded-xl mb-4"><?= $success ?></div><?php endif; ?>
    <?php if ($error): ?><div class="bg-red-100 border border-red-300 text-red-800 p-4 rounded-xl mb-4"><?= $error ?></div><?php endif; ?>
    <div class="card">
        <form method="POST" class="space-y-4">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Item Name <span class="text-red-500">*</span></label>
                    <input type="text" name="name" placeholder="e.g. White Rice" required>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Category</label>
                    <select name="category_id">
                        <option value="">-- Select Category --</option>
                        <?php while ($cat = mysqli_fetch_assoc($categories)): ?>
                        <option value="<?= $cat['id'] ?>"><?= htmlspecialchars($cat['name']) ?></option>
                        <?php endwhile; ?>
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Quantity</label>
                    <input type="number" name="quantity" step="0.01" min="0" value="0">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Unit</label>
                    <select name="unit">
                        <?php foreach (['Kg','Liters','Pieces','Grams','Packets','Bags','Boxes','Cans'] as $u): ?>
                        <option value="<?= $u ?>"><?= $u ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Price (per unit)</label>
                    <input type="number" name="price" step="0.01" min="0" value="0">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Expiry Date</label>
                    <input type="date" name="expiry_date">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Barcode (optional)</label>
                    <input type="text" name="barcode" placeholder="Scan or enter barcode">
                </div>
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Description</label>
                <textarea name="description" rows="3" placeholder="Item description..."></textarea>
            </div>
            <button type="submit" name="save" class="w-full bg-green-700 hover:bg-green-800 text-white py-3 rounded-xl font-semibold">
                <i class="fa fa-save mr-2"></i> Save Food Item
            </button>
        </form>
    </div>
</div>

<?php include '../includes/footer.php'; ?>
