<?php
include '../includes/header.php';
include '../config/db.php';

$success = $error = '';
$food_items = mysqli_query($conn, "SELECT * FROM food_items ORDER BY name");
$suppliers  = mysqli_query($conn, "SELECT * FROM food_suppliers WHERE status='active' ORDER BY name");

if (isset($_POST['save'])) {
    $supplier_id   = !empty($_POST['supplier_id'])  ? (int)$_POST['supplier_id']  : null;
    $food_item_id  = !empty($_POST['food_item_id']) ? (int)$_POST['food_item_id'] : null;
    $quantity      = (float)$_POST['quantity'];
    $unit_price    = (float)$_POST['unit_price'];
    $total_price   = $quantity * $unit_price;
    $purchase_date = $_POST['purchase_date'];
    $invoice_no    = trim($_POST['invoice_no']);
    $status        = $_POST['status'];
    $notes         = trim($_POST['notes']);
    $created_by    = (int)$_SESSION['food_user_id'];
    $po_no         = 'PO-' . date('Ymd') . '-' . rand(100, 999);

    if ($quantity <= 0 || $unit_price < 0) {
        $error = "Please enter a valid quantity and unit price.";
    } else {
        // s=po_no, i=supplier_id, i=food_item_id, d=quantity, d=unit_price, d=total_price, s=purchase_date, s=invoice_no, s=status, s=notes, i=created_by
        $stmt = mysqli_prepare($conn,
            "INSERT INTO food_purchases
             (purchase_order_no, supplier_id, food_item_id, quantity, unit_price, total_price, purchase_date, invoice_no, status, notes, created_by)
             VALUES (?,?,?,?,?,?,?,?,?,?,?)");
        mysqli_stmt_bind_param($stmt, 'siidddssssi',
            $po_no, $supplier_id, $food_item_id,
            $quantity, $unit_price, $total_price,
            $purchase_date, $invoice_no, $status, $notes,
            $created_by);

        if (mysqli_stmt_execute($stmt)) {
            $success = "Purchase order <strong>$po_no</strong> created successfully.";
        } else {
            $error = "DB Error: " . mysqli_error($conn);
        }
    }
}
?>
<?php include '../includes/sidebar.php'; ?>

<div class="max-w-2xl mx-auto">
    <div class="flex items-center justify-between mb-6">
        <h1 class="text-2xl font-bold text-green-900">🛒 New Purchase Order</h1>
        <a href="view.php" class="view-btn"><i class="fa fa-list mr-1"></i> View All</a>
    </div>

    <?php if ($success): ?><div class="bg-green-100 border border-green-300 text-green-800 p-4 rounded-xl mb-4"><?= $success ?></div><?php endif; ?>
    <?php if ($error): ?><div class="bg-red-100 border border-red-300 text-red-800 p-4 rounded-xl mb-4"><?= $error ?></div><?php endif; ?>

    <div class="card">
        <form method="POST" class="space-y-4">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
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
                    <label class="block text-sm font-medium text-gray-700 mb-1">Food Item</label>
                    <select name="food_item_id">
                        <option value="">-- Select Food Item --</option>
                        <?php while ($item = mysqli_fetch_assoc($food_items)): ?>
                        <option value="<?= $item['id'] ?>"><?= htmlspecialchars($item['name']) ?></option>
                        <?php endwhile; ?>
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Quantity <span class="text-red-500">*</span></label>
                    <input type="number" name="quantity" id="qty" step="0.01" min="0.01" placeholder="0.00" oninput="calcTotal()" required>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Unit Price <span class="text-red-500">*</span></label>
                    <input type="number" name="unit_price" id="uprice" step="0.01" min="0" placeholder="0.00" oninput="calcTotal()" required>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Total Price</label>
                    <input type="text" id="total_display" placeholder="Auto-calculated" readonly
                           style="background:#f0fdf4; font-weight:bold; color:#15803d;">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Purchase Date <span class="text-red-500">*</span></label>
                    <input type="date" name="purchase_date" value="<?= date('Y-m-d') ?>" required>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Invoice No.</label>
                    <input type="text" name="invoice_no" placeholder="e.g. INV-2024-001">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Status</label>
                    <select name="status">
                        <option value="pending">Pending</option>
                        <option value="received">Received</option>
                        <option value="cancelled">Cancelled</option>
                    </select>
                </div>
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Notes</label>
                <textarea name="notes" rows="2" placeholder="Additional notes..."></textarea>
            </div>
            <button type="submit" name="save"
                class="w-full bg-green-700 hover:bg-green-800 text-white py-3 rounded-xl font-semibold">
                <i class="fa fa-shopping-cart mr-2"></i> Create Purchase Order
            </button>
        </form>
    </div>
</div>

<script>
function calcTotal() {
    const qty   = parseFloat(document.getElementById('qty').value)    || 0;
    const price = parseFloat(document.getElementById('uprice').value) || 0;
    document.getElementById('total_display').value = (qty * price).toFixed(2);
}
</script>

<?php include '../includes/footer.php'; ?>
