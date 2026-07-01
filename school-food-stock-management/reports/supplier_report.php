<?php
include '../includes/header.php';
include '../config/db.php';

$suppliers = mysqli_query($conn,
    "SELECT s.*,
        COUNT(DISTINCT si.id) as total_deliveries,
        COALESCE(SUM(si.quantity),0) as total_qty,
        COALESCE(SUM(si.cost),0) as total_cost,
        (SELECT COUNT(*) FROM food_purchases p WHERE p.supplier_id=s.id) as total_orders
     FROM food_suppliers s
     LEFT JOIN food_stock_in si ON si.supplier_id = s.id
     GROUP BY s.id ORDER BY total_cost DESC");
?>
<?php include '../includes/sidebar.php'; ?>

<div class="flex items-center justify-between mb-6">
    <h1 class="text-2xl font-bold text-green-900">🚚 Supplier Report</h1>
    <button onclick="window.print()" class="bg-gray-600 hover:bg-gray-700 text-white px-4 py-2 rounded-xl text-sm font-semibold"><i class="fa fa-print mr-1"></i> Print</button>
</div>

<div class="card">
    <div class="table-responsive">
    <table>
        <thead>
            <tr><th>#</th><th>Supplier</th><th>Phone</th><th>Email</th><th>Deliveries</th><th>Total Qty</th><th>Total Cost</th><th>Orders</th><th>Status</th></tr>
        </thead>
        <tbody>
        <?php $i=1; $grand=0; while ($row = mysqli_fetch_assoc($suppliers)): $grand += $row['total_cost']; ?>
        <tr>
            <td class="text-gray-400"><?= $i++ ?></td>
            <td class="font-semibold"><?= htmlspecialchars($row['name']) ?></td>
            <td><?= htmlspecialchars($row['phone'] ?? '—') ?></td>
            <td><?= htmlspecialchars($row['email'] ?? '—') ?></td>
            <td><span class="badge-blue"><?= $row['total_deliveries'] ?></span></td>
            <td class="text-green-700 font-semibold"><?= number_format($row['total_qty'],2) ?></td>
            <td class="font-bold"><?= number_format($row['total_cost'],2) ?></td>
            <td><span class="badge-blue"><?= $row['total_orders'] ?></span></td>
            <td><?= $row['status']==='active' ? '<span class="badge-green">Active</span>' : '<span class="badge-red">Inactive</span>' ?></td>
        </tr>
        <?php endwhile; ?>
        <?php if (mysqli_num_rows($suppliers) === 0): ?>
        <tr><td colspan="9" class="text-center text-gray-400 py-8">No suppliers found.</td></tr>
        <?php endif; ?>
        </tbody>
        <tfoot>
            <tr class="bg-green-50">
                <td colspan="6" class="px-4 py-3 font-bold text-right">Grand Total Cost:</td>
                <td class="px-4 py-3 font-bold text-green-900"><?= number_format($grand,2) ?></td>
                <td colspan="2"></td>
            </tr>
        </tfoot>
    </table>
    </div>
</div>

<?php include '../includes/footer.php'; ?>
