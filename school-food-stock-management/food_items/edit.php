<?php
include '../includes/header.php';
include '../config/db.php';

$id  = (int)($_GET['id'] ?? 0);
$row = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM food_items WHERE id=$id"));
if (!$row) { header("Location: view.php"); exit(); }

$categories = mysqli_query($conn, "SELECT * FROM food_categories ORDER BY name");
$success = $error = '';

if (isset($_POST['update'])) {
    $name        = trim($_POST['name']);
    $category_id = (int)$_POST['category_id'];
    $quantity    = (float)$_POST['quantity'];
    $unit        = $_POST['unit'];
    $expiry_date = $_POST['expiry_date'] ?: null;
    $price       = (float)$_POST['price'];
    $description = trim($_POST['description']);
    $barcode     = trim($_POST['barcode']);

    $stmt = mysqli_prepare($conn,
        "UPDATE food_items SET name=?, category_id=?, quantity=?, unit=?, expiry_date=?, price=?, description=?, barcode=? WHERE id=?");
    mysqli_stmt_bind_param($stmt, 'sidssdssi', $name, $category_id, $quantity, $unit, $expiry_date, $price, $description, $barcode, $id);
    if (mysqli_stmt_execute($stmt)) {
        $success = "Food item updated successfully.";
        $row = array_merge($row, compact('name','category_id','quantity','unit','expiry_date','price','description','barcode'));
    } else {
        $error = "Update failed.";
    }
}
?>
<?php include '../includes/sidebar.php'; ?>

<div class="max-w-2xl mx-auto">
    <div class="flex items-center justify-between mb-6">
        <h1 class="text-2xl font-bold text-green-900">✏️ Edit Food Item</h1>
        <a href="view.php" class="view-btn"><i class="fa fa-list mr-1"></i> View All</a>
    </div>
    <?php if ($success): ?><div class="bg-green-100 border border-green-300 text-green-800 p-4 rounded-xl mb-4"><?= $success ?></div><?php endif; ?>
    <?php if ($error): ?><div class="bg-red-100 border border-red-300 text-red-800 p-4 rounded-xl mb-4"><?= $error ?></div><?php endif; ?>
    <div class="card">
        <form method="POST" class="space-y-4">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Item Name</label>
                    <input type="text" name="name" value="<?= htmlspecialchars($row['name']) ?>" required>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Category</label>
                    <select name="category_id">
                        <option value="">-- Select Category --</option>
                        <?php while ($cat = mysqli_fetch_assoc($categories)): ?>
                        <option value="<?= $cat['id'] ?>" <?= $cat['id']==$row['category_id']?'selected':'' ?>>
                            <?= htmlspecialchars($cat['name']) ?>
                        </option>
                        <?php endwhile; ?>
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Quantity</label>
                    <input type="number" name="quantity" step="0.01" min="0" value="<?= $row['quantity'] ?>">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Unit</label>
                    <select name="unit">
                        <?php foreach (['Kg','Liters','Pieces','Grams','Packets','Bags','Boxes','Cans'] as $u): ?>
                        <option value="<?= $u ?>" <?= $row['unit']===$u?'selected':'' ?>><?= $u ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Price</label>
                    <input type="number" name="price" step="0.01" min="0" value="<?= $row['price'] ?>">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Expiry Date</label>
                    <input type="date" name="expiry_date" value="<?= $row['expiry_date'] ?>">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Barcode</label>
                    <input type="text" name="barcode" value="<?= htmlspecialchars($row['barcode'] ?? '') ?>">
                </div>
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Description</label>
                <textarea name="description" rows="3"><?= htmlspecialchars($row['description'] ?? '') ?></textarea>
            </div>
            <button type="submit" name="update" class="w-full bg-green-700 hover:bg-green-800 text-white py-3 rounded-xl font-semibold">
                <i class="fa fa-save mr-2"></i> Update Food Item
            </button>
        </form>
    </div>
</div>

<?php include '../includes/footer.php'; ?>
