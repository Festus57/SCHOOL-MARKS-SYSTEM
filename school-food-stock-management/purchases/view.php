<?php
include '../includes/header.php';
include '../config/db.php';

$records = mysqli_query($conn,
    "SELECT p.*, s.name as supplier_name, fi.name as item_name, u.fullname as created_by_name
     FROM food_purchases p
     LEFT JOIN food_suppliers s ON p.supplier_id   = s.id
     LEFT JOIN food_items fi    ON p.food_item_id  = fi.id
     LEFT JOIN food_users u     ON p.created_by    = u.id
     ORDER BY p.purchase_date DESC, p.id DESC");
?>
<?php include '../includes/sidebar.php'; ?>

<div class="flex items-center justify-between mb-6">
    <h1 class="text-2xl font-bold text-green-900">🛒 Purchase Orders</h1>
    <a href="add.php" class="bg-green-700 hover:bg-green-800 text-white px-5 py-2 rounded-xl text-sm font-semibold">
        <i class="fa fa-plus mr-1"></i> New Purchase
    </a>
</div>

<div class="card">
    <div class="table-responsive">
    <table>
        <thead>
            <tr><th>#</th><th>PO Number</th><th>Food Item</th><th>Supplier</th><th>Qty</th><th>Unit Price</th><th>Total</th><th>Date</th><th>Invoice</th><th>Status</th><th>Actions</th></tr>
        </thead>
        <tbody>
        <?php $i=1; $grand_total=0; while ($row = mysqli_fetch_assoc($records)):
            $grand_total += $row['total_price'];
            $status_badge = match($row['status']) {
                'received'  => '<span class="badge-green">Received</span>',
                'cancelled' => '<span class="badge-red">Cancelled</span>',
                default     => '<span class="badge-yellow">Pending</span>',
            };
        ?>
        <tr>
            <td class="text-gray-400"><?= $i++ ?></td>
            <td class="font-mono text-xs text-blue-700 font-semibold"><?= htmlspecialchars($row['purchase_order_no']) ?></td>
            <td class="font-semibold text-gray-800"><?= htmlspecialchars($row['item_name'] ?? '—') ?></td>
            <td class="text-gray-600"><?= htmlspecialchars($row['supplier_name'] ?? '—') ?></td>
            <td><?= number_format($row['quantity'],2) ?></td>
            <td><?= number_format($row['unit_price'],2) ?></td>
            <td class="font-bold text-green-700"><?= number_format($row['total_price'],2) ?></td>
            <td class="text-gray-500"><?= date('d M Y', strtotime($row['purchase_date'])) ?></td>
            <td class="text-gray-400 text-xs"><?= htmlspecialchars($row['invoice_no'] ?? '—') ?></td>
            <td><?= $status_badge ?></td>
            <td class="flex gap-2">
                <a href="invoice.php?id=<?= $row['id'] ?>" target="_blank" class="action-btn view-btn"><i class="fa fa-file-invoice"></i></a>
                <a href="delete.php?id=<?= $row['id'] ?>" class="action-btn delete-btn" onclick="return confirm('Delete this purchase order?')"><i class="fa fa-trash"></i></a>
            </td>
        </tr>
        <?php endwhile; ?>
        <?php if (mysqli_num_rows($records) === 0): ?>
        <tr><td colspan="11" class="text-center text-gray-400 py-8">No purchase orders found.</td></tr>
        <?php endif; ?>
        </tbody>
        <tfoot>
            <tr class="bg-green-50">
                <td colspan="6" class="px-4 py-3 font-bold text-green-900 text-right">Grand Total:</td>
                <td class="px-4 py-3 font-bold text-green-900"><?= number_format($grand_total,2) ?></td>
                <td colspan="4"></td>
            </tr>
        </tfoot>
    </table>
    </div>
</div>

<?php include '../includes/footer.php'; ?>
