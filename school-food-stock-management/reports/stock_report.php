<?php
include '../includes/header.php';
include '../config/db.php';

$today = date('Y-m-d');
$near  = date('Y-m-d', strtotime('+7 days'));

$items = mysqli_query($conn,
    "SELECT fi.*, c.name as category_name,
            COALESCE((SELECT SUM(quantity) FROM food_stock_in  WHERE food_item_id=fi.id),0) as total_in,
            COALESCE((SELECT SUM(quantity) FROM food_stock_out WHERE food_item_id=fi.id),0) as total_out
     FROM food_items fi
     LEFT JOIN food_categories c ON fi.category_id = c.id
     ORDER BY fi.name");
?>
<?php include '../includes/sidebar.php'; ?>

<div class="flex items-center justify-between mb-6">
    <h1 class="text-2xl font-bold text-green-900">📊 Stock Report</h1>
    <button onclick="window.print()" class="bg-gray-600 hover:bg-gray-700 text-white px-4 py-2 rounded-xl text-sm font-semibold">
        <i class="fa fa-print mr-1"></i> Print
    </button>
</div>

<div class="card">
    <div class="table-responsive">
    <table>
        <thead>
            <tr><th>#</th><th>Food Item</th><th>Category</th><th>Total In</th><th>Total Out</th><th>Current Stock</th><th>Unit</th><th>Expiry Date</th><th>Status</th></tr>
        </thead>
        <tbody>
        <?php $i=1; while ($row = mysqli_fetch_assoc($items)):
            $badge = '<span class="badge-green">Available</span>';
            if ($row['expiry_date'] && $row['expiry_date'] < $today)
                $badge = '<span class="badge-red">Expired</span>';
            elseif ($row['quantity'] == 0)
                $badge = '<span class="badge-red">Out of Stock</span>';
            elseif ($row['quantity'] < 10)
                $badge = '<span class="badge-yellow">Low Stock</span>';
            elseif ($row['expiry_date'] && $row['expiry_date'] <= $near)
                $badge = '<span class="badge-yellow">Near Expiry</span>';
        ?>
        <tr>
            <td class="text-gray-400"><?= $i++ ?></td>
            <td class="font-semibold text-gray-800"><?= htmlspecialchars($row['name']) ?></td>
            <td><span class="badge-blue"><?= htmlspecialchars($row['category_name'] ?? 'N/A') ?></span></td>
            <td class="text-green-700 font-semibold"><?= number_format($row['total_in'],2) ?></td>
            <td class="text-orange-600 font-semibold"><?= number_format($row['total_out'],2) ?></td>
            <td class="font-bold <?= $row['quantity']<10?'text-red-600':'text-gray-800' ?>"><?= number_format($row['quantity'],2) ?></td>
            <td class="text-gray-500"><?= $row['unit'] ?></td>
            <td class="<?= ($row['expiry_date']&&$row['expiry_date']<$today)?'text-red-600 font-semibold':'text-gray-500' ?>">
                <?= $row['expiry_date'] ? date('d M Y', strtotime($row['expiry_date'])) : '—' ?>
            </td>
            <td><?= $badge ?></td>
        </tr>
        <?php endwhile; ?>
        </tbody>
    </table>
    </div>
</div>

<style>@media print { aside, nav, button { display:none; } }</style>

<?php include '../includes/footer.php'; ?>
