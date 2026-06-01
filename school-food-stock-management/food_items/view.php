<?php
include '../includes/header.php';
include '../config/db.php';

$today  = date('Y-m-d');
$near   = date('Y-m-d', strtotime('+7 days'));
$filter = $_GET['filter'] ?? '';

$where = '';
if ($filter === 'expired')     $where = "WHERE fi.expiry_date < '$today' AND fi.expiry_date IS NOT NULL";
if ($filter === 'low_stock')   $where = "WHERE fi.quantity < 10 AND fi.quantity > 0";
if ($filter === 'near_expiry') $where = "WHERE fi.expiry_date BETWEEN '$today' AND '$near'";

$items = mysqli_query($conn,
    "SELECT fi.*, c.name as category_name
     FROM food_items fi
     LEFT JOIN food_categories c ON fi.category_id = c.id
     $where ORDER BY fi.name");
?>
<?php include '../includes/sidebar.php'; ?>

<div class="flex items-center justify-between mb-6">
    <h1 class="text-2xl font-bold text-green-900">📦 Food Items</h1>
    <a href="add.php" class="bg-green-700 hover:bg-green-800 text-white px-5 py-2 rounded-xl text-sm font-semibold transition">
        <i class="fa fa-plus mr-1"></i> Add Food Item
    </a>
</div>

<div class="flex gap-2 mb-5 flex-wrap">
    <a href="view.php"                    class="px-4 py-2 rounded-xl text-sm font-medium <?= $filter===''           ?'bg-green-700 text-white':'bg-white text-gray-600 hover:bg-gray-50' ?>">All Items</a>
    <a href="view.php?filter=low_stock"   class="px-4 py-2 rounded-xl text-sm font-medium <?= $filter==='low_stock'  ?'bg-orange-600 text-white':'bg-white text-gray-600 hover:bg-gray-50' ?>">Low Stock</a>
    <a href="view.php?filter=expired"     class="px-4 py-2 rounded-xl text-sm font-medium <?= $filter==='expired'    ?'bg-red-600 text-white':'bg-white text-gray-600 hover:bg-gray-50' ?>">Expired</a>
    <a href="view.php?filter=near_expiry" class="px-4 py-2 rounded-xl text-sm font-medium <?= $filter==='near_expiry'?'bg-yellow-500 text-white':'bg-white text-gray-600 hover:bg-gray-50' ?>">Near Expiry</a>
</div>

<div class="card overflow-x-auto">
    <table>
        <thead>
            <tr><th>#</th><th>Item Name</th><th>Category</th><th>Quantity</th><th>Unit</th><th>Price</th><th>Expiry Date</th><th>Status</th><th>Actions</th></tr>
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
            <td class="font-bold <?= $row['quantity']<10?'text-red-600':'text-gray-800' ?>"><?= number_format($row['quantity'],2) ?></td>
            <td class="text-gray-500"><?= $row['unit'] ?></td>
            <td class="text-gray-700"><?= number_format($row['price'],2) ?></td>
            <td class="<?= ($row['expiry_date']&&$row['expiry_date']<$today)?'text-red-600 font-semibold':'text-gray-500' ?>">
                <?= $row['expiry_date'] ? date('d M Y', strtotime($row['expiry_date'])) : '—' ?>
            </td>
            <td><?= $badge ?></td>
            <td class="flex gap-2">
                <a href="edit.php?id=<?= $row['id'] ?>" class="edit-btn"><i class="fa fa-edit"></i></a>
                <a href="delete.php?id=<?= $row['id'] ?>" class="delete-btn" onclick="return confirm('Delete this food item?')"><i class="fa fa-trash"></i></a>
            </td>
        </tr>
        <?php endwhile; ?>
        <?php if (mysqli_num_rows($items) === 0): ?>
        <tr><td colspan="9" class="text-center text-gray-400 py-8">No items found.</td></tr>
        <?php endif; ?>
        </tbody>
    </table>
</div>

<?php include '../includes/footer.php'; ?>
