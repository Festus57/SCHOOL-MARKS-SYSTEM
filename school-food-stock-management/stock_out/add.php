<?php
include '../includes/header.php';
include '../config/db.php';

$success = $error = '';
$food_items = mysqli_query($conn, "SELECT * FROM food_items WHERE quantity > 0 ORDER BY name");

if (isset($_POST['save'])) {
    $food_item_id = (int)$_POST['food_item_id'];
    $quantity     = (float)$_POST['quantity'];
    $department   = trim($_POST['department']);
    $date_used    = $_POST['date_used'];
    $purpose      = trim($_POST['purpose']);
    $issued_by    = $_SESSION['food_user_id'];

    if (!$food_item_id || $quantity <= 0) {
        $error = "Please select a food item and enter a valid quantity.";
    } else {
        $stock_row = mysqli_fetch_assoc(mysqli_query($conn, "SELECT quantity FROM food_items WHERE id=$food_item_id"));
        if ($stock_row['quantity'] < $quantity) {
            $error = "Insufficient stock. Available: " . number_format($stock_row['quantity'], 2);
        } else {
            $stmt = mysqli_prepare($conn,
                "INSERT INTO food_stock_out (food_item_id, quantity, department, date_used, purpose, issued_by)
                 VALUES (?,?,?,?,?,?)");
            mysqli_stmt_bind_param($stmt, 'idsssi', $food_item_id, $quantity, $department, $date_used, $purpose, $issued_by);
            if (mysqli_stmt_execute($stmt)) {
                mysqli_query($conn, "UPDATE food_items SET quantity = quantity - $quantity WHERE id = $food_item_id");
                $success = "Stock issued successfully. Inventory updated.";
            } else {
                $error = "Failed to record stock out.";
            }
        }
    }
}
?>
<?php include '../includes/sidebar.php'; ?>

<div class="max-w-2xl mx-auto">
    <div class="flex items-center justify-between mb-6">
        <h1 class="text-2xl font-bold text-green-900">⬆️ Stock Out — Issue Food</h1>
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
                        <option value="<?= $item['id'] ?>">
                            <?= htmlspecialchars($item['name']) ?> — Available: <?= number_format($item['quantity'],2) ?> <?= $item['unit'] ?>
                        </option>
                        <?php endwhile; ?>
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Quantity Used <span class="text-red-500">*</span></label>
                    <input type="number" name="quantity" step="0.01" min="0.01" placeholder="0.00" required>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Department / Kitchen</label>
                    <input type="text" name="department" placeholder="e.g. Main Kitchen">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Date Used <span class="text-red-500">*</span></label>
                    <input type="date" name="date_used" value="<?= date('Y-m-d') ?>" required>
                </div>
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Purpose</label>
                <textarea name="purpose" rows="2" placeholder="e.g. Lunch preparation for 200 students..."></textarea>
            </div>
            <button type="submit" name="save" class="w-full bg-orange-600 hover:bg-orange-700 text-white py-3 rounded-xl font-semibold">
                <i class="fa fa-arrow-circle-up mr-2"></i> Record Stock Out
            </button>
        </form>
    </div>
</div>

<?php include '../includes/footer.php'; ?>
