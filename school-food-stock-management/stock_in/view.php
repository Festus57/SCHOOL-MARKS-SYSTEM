<?php
include '../includes/header.php';
include '../config/db.php';

$records = mysqli_query($conn,
    "SELECT si.*, fi.name as item_name, fi.unit, s.name as supplier_name, u.fullname as received_by_name
     FROM food_stock_in si
     LEFT JOIN food_items fi     ON si.food_item_id = fi.id
     LEFT JOIN food_suppliers s  ON si.supplier_id  = s.id
     LEFT JOIN food_users u      ON si.received_by  = u.id
     ORDER BY si.date_received DESC, si.id DESC");
?>
<?php include '../includes/sidebar.php'; ?>

<div class="flex items-center justify-between mb-6">
    <h1 class="text-2xl font-bold text-green-900">⬇️ Stock In Records</h1>
    <div class="flex gap-2">
        <a href="print.php" target="_blank" class="bg-gray-600 hover:bg-gray-700 text-white px-4 py-2 rounded-xl text-sm font-semibold">
            <i class="fa fa-print mr-1"></i> Print
        </a>
        <a href="add.php" class="bg-green-700 hover:bg-green-800 text-white px-5 py-2 rounded-xl text-sm font-semibold">
            <i class="fa fa-plus mr-1"></i> Add Record
        </a>
    </div>
</div>

<div class="card">
    <div class="table-responsive">
    <table>
        <thead>
            <tr><th>#</th><th>Food Item</th><th>Qty Received</th><th>Unit</th><th>Supplier</th><th>Date Received</th><th>Cost</th><th>Received By</th><th>Notes</th></tr>
        </thead>
        <tbody>
        <?php $i=1; $total_cost=0; while ($row = mysqli_fetch_assoc($records)):
            $total_cost += $row['cost']; ?>
        <tr>
            <td class="text-gray-400"><?= $i++ ?></td>
            <td class="font-semibold text-gray-800"><?= htmlspecialchars($row['item_name']) ?></td>
            <td class="font-bold text-green-700"><?= number_format($row['quantity'],2) ?></td>
            <td class="text-gray-500"><?= $row['unit'] ?></td>
            <td class="text-gray-600"><?= htmlspecialchars($row['supplier_name'] ?? '—') ?></td>
            <td class="text-gray-600"><?= date('d M Y', strtotime($row['date_received'])) ?></td>
            <td class="text-gray-700"><?= number_format($row['cost'],2) ?></td>
            <td class="text-gray-500"><?= htmlspecialchars($row['received_by_name'] ?? '—') ?></td>
            <td class="text-gray-400 text-xs"><?= htmlspecialchars($row['notes'] ?? '—') ?></td>
        </tr>
        <?php endwhile; ?>
        <?php if (mysqli_num_rows($records) === 0): ?>
        <tr><td colspan="9" class="text-center text-gray-400 py-8">No stock in records found.</td></tr>
        <?php endif; ?>
        </tbody>
        <tfoot>
            <tr class="bg-green-50">
                <td colspan="6" class="px-4 py-3 font-bold text-green-900 text-right">Total Cost:</td>
                <td class="px-4 py-3 font-bold text-green-900"><?= number_format($total_cost,2) ?></td>
                <td colspan="2"></td>
            </tr>
        </tfoot>
    </table>
    </div>
</div>

<?php include '../includes/footer.php'; ?>
