<?php
include '../includes/header.php';
include '../config/db.php';

$records = mysqli_query($conn,
    "SELECT so.*, fi.name as item_name, fi.unit, u.fullname as issued_by_name
     FROM food_stock_out so
     LEFT JOIN food_items fi ON so.food_item_id = fi.id
     LEFT JOIN food_users u  ON so.issued_by    = u.id
     ORDER BY so.date_used DESC, so.id DESC");
?>
<?php include '../includes/sidebar.php'; ?>

<div class="flex items-center justify-between mb-6">
    <h1 class="text-2xl font-bold text-green-900">⬆️ Stock Out Records</h1>
    <div class="flex gap-2">
        <a href="print.php" target="_blank" class="bg-gray-600 hover:bg-gray-700 text-white px-4 py-2 rounded-xl text-sm font-semibold">
            <i class="fa fa-print mr-1"></i> Print
        </a>
        <a href="add.php" class="bg-orange-600 hover:bg-orange-700 text-white px-5 py-2 rounded-xl text-sm font-semibold">
            <i class="fa fa-plus mr-1"></i> Issue Stock
        </a>
    </div>
</div>

<div class="card">
    <div class="table-responsive">
    <table>
        <thead>
            <tr><th>#</th><th>Food Item</th><th>Qty Used</th><th>Unit</th><th>Department</th><th>Date Used</th><th>Purpose</th><th>Issued By</th></tr>
        </thead>
        <tbody>
        <?php $i=1; $total_qty=0; while ($row = mysqli_fetch_assoc($records)):
            $total_qty += $row['quantity']; ?>
        <tr>
            <td class="text-gray-400"><?= $i++ ?></td>
            <td class="font-semibold text-gray-800"><?= htmlspecialchars($row['item_name']) ?></td>
            <td class="font-bold text-orange-600"><?= number_format($row['quantity'],2) ?></td>
            <td class="text-gray-500"><?= $row['unit'] ?></td>
            <td class="text-gray-600"><?= htmlspecialchars($row['department'] ?? '—') ?></td>
            <td class="text-gray-600"><?= date('d M Y', strtotime($row['date_used'])) ?></td>
            <td class="text-gray-400 text-xs max-w-xs truncate"><?= htmlspecialchars($row['purpose'] ?? '—') ?></td>
            <td class="text-gray-500"><?= htmlspecialchars($row['issued_by_name'] ?? '—') ?></td>
        </tr>
        <?php endwhile; ?>
        <?php if (mysqli_num_rows($records) === 0): ?>
        <tr><td colspan="8" class="text-center text-gray-400 py-8">No stock out records found.</td></tr>
        <?php endif; ?>
        </tbody>
        <tfoot>
            <tr class="bg-orange-50">
                <td colspan="2" class="px-4 py-3 font-bold text-orange-900 text-right">Total Issued:</td>
                <td class="px-4 py-3 font-bold text-orange-900"><?= number_format($total_qty,2) ?></td>
                <td colspan="5"></td>
            </tr>
        </tfoot>
    </table>
    </div>
</div>

<?php include '../includes/footer.php'; ?>
