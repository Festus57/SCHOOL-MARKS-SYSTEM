<?php
include '../includes/header.php';
include '../config/db.php';

$success = $error = '';
$food_items = mysqli_query($conn, "SELECT * FROM food_items ORDER BY name");
$suppliers  = mysqli_query($conn, "SELECT * FROM food_suppliers WHERE status='active' ORDER BY name");

if (isset($_POST['save'])) {
    $food_item_id  = (int)$_POST['food_item_id'];
    $quantity      = (float)$_POST['quantity'];
    $supplier_id   = (int)$_POST['supplier_id'] ?: null;
    $date_received = $_POST['date_received'];
    $cost          = (float)$_POST['cost'];
    $notes         = trim($_POST['notes']);
    $received_by   = $_SESSION['food_user_id'];

    if (!$food_item_id || $quantity <= 0) {
        $error = "Please select a food item and enter a valid quantity.";
    } else {
        $stmt = mysqli_prepare($conn,
            "INSERT INTO food_stock_in (food_item_id, quantity, supplier_id, date_received, cost, notes, received_by)
             VALUES (?,?,?,?,?,?,?)");
        mysqli_stmt_bind_param($stmt, 'ididssi', $food_item_id, $quantity, $supplier_id, $date_received, $cost, $notes, $received_by);
        if (mysqli_stmt_execute($stmt)) {
            mysqli_query($conn, "UPDATE food_items SET quantity = quantity + $quantity WHERE id = $food_item_id");
            $success = "Stock received successfully. Inventory updated.";
        } else {
            $error = "Failed to record stock in.";
        }
    }
}
?>
<?php include '../includes/sidebar.php'; ?>

<div class="max-w-2xl mx-auto">
    <div class="flex items-center justify-between mb-6">
        <h1 class="text-2xl font-bold text-green-900">⬇️ Stock In — Receive Food</h1>
        <a href="view.php" class="view-btn"><i class="fa fa-list mr-1"></i> View Records</a>
    </div>
    <?php if ($success): ?><div class="bg-green-100 border border-green-300 text-green-800 p-4 rounded-xl mb-4"><?= $success ?></div><?php endif; ?>
    <?php if ($error): ?><div class="bg-red-100 border border-red-300 text-red-800 p-4 rounded-xl mb-4"><?= $error ?></div><?php endif; ?>
    <div class="card">
        <form method="POST" class="space-y-4">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div class="md:col-span-2">
                    <label class="block text-sm font-medium text-gray-700 mb-1">Food Item <span class="text-red-500">*</span></label>
                    <select name="food_item_id" required>
                        <option value="">-- Select Food Item --</option>
                        <?php while ($item = mysqli_fetch_assoc($food_items)): ?>
                        <option value="<?= $item['id'] ?>"><?= htmlspecialchars($item['name']) ?> (<?= $item['unit'] ?>)</option>
                        <?php endwhile; ?>
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Quantity Received <span class="text-red-500">*</span></label>
                    <input type="number" name="quantity" step="0.01" min="0.01" placeholder="0.00" required>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Cost (Total)</label>
                    <input type="number" name="cost" step="0.01" min="0" value="0">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Supplier</label>
                    <select name="supplier_id">
                        <option value="">-- Select Supplier --</option>
                        <?php while ($sup = mysqli_fetch_assoc($suppliers)): ?>
                        <option value="<?= $sup['id'] ?>"><?= htmlspecialchars($sup['name']) ?></option>
                        <?php endwhile; ?>
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Date Received <span class="text-red-500">*</span></label>
                    <input type="date" name="date_received" value="<?= date('Y-m-d') ?>" required>
                </div>
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Notes</label>
                <textarea name="notes" rows="2" placeholder="Any additional notes..."></textarea>
            </div>
            <button type="submit" name="save" class="w-full bg-green-700 hover:bg-green-800 text-white py-3 rounded-xl font-semibold">
                <i class="fa fa-arrow-circle-down mr-2"></i> Record Stock In
            </button>
        </form>
    </div>
</div>

<?php include '../includes/footer.php'; ?>
