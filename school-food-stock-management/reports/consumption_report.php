<?php
include '../includes/header.php';
include '../config/db.php';

$month = $_GET['month'] ?? date('Y-m');
$start = $month . '-01';
$end   = date('Y-m-t', strtotime($start));

$records = mysqli_query($conn,
    "SELECT so.*, fi.name as item_name, fi.unit, c.name as category_name
     FROM food_stock_out so
     LEFT JOIN food_items fi     ON so.food_item_id = fi.id
     LEFT JOIN food_categories c ON fi.category_id  = c.id
     WHERE so.date_used BETWEEN '$start' AND '$end'
     ORDER BY so.date_used DESC");

$summary = mysqli_query($conn,
    "SELECT fi.name, fi.unit, SUM(so.quantity) as total_used, c.name as category_name
     FROM food_stock_out so
     LEFT JOIN food_items fi     ON so.food_item_id = fi.id
     LEFT JOIN food_categories c ON fi.category_id  = c.id
     WHERE so.date_used BETWEEN '$start' AND '$end'
     GROUP BY so.food_item_id ORDER BY total_used DESC");

$chart_data = mysqli_query($conn,
    "SELECT fi.name, SUM(so.quantity) as total
     FROM food_stock_out so LEFT JOIN food_items fi ON so.food_item_id=fi.id
     WHERE so.date_used BETWEEN '$start' AND '$end'
     GROUP BY so.food_item_id ORDER BY total DESC LIMIT 8");
$chart_labels = []; $chart_values = [];
while ($cd = mysqli_fetch_assoc($chart_data)) {
    $chart_labels[] = $cd['name'];
    $chart_values[] = (float)$cd['total'];
}
?>
<?php include '../includes/sidebar.php'; ?>

<div class="flex items-center justify-between mb-6">
    <h1 class="text-2xl font-bold text-green-900">📈 Food Consumption Report</h1>
    <button onclick="window.print()" class="bg-gray-600 hover:bg-gray-700 text-white px-4 py-2 rounded-xl text-sm font-semibold"><i class="fa fa-print mr-1"></i> Print</button>
</div>

<div class="card mb-6">
    <form method="GET" class="flex items-center gap-4">
        <label class="text-sm font-medium text-gray-700">Select Month:</label>
        <input type="month" name="month" value="<?= $month ?>" style="width:auto">
        <button type="submit" class="bg-green-700 text-white px-4 py-2 rounded-xl text-sm font-semibold">Filter</button>
    </form>
</div>

<div class="grid grid-cols-1 xl:grid-cols-2 gap-6 mb-6">
    <div class="card">
        <h3 class="text-lg font-bold text-gray-800 mb-4">Top Consumed Items — <?= date('F Y', strtotime($start)) ?></h3>
        <canvas id="consumptionChart" height="220"></canvas>
    </div>
    <div class="card">
        <h3 class="text-lg font-bold text-gray-800 mb-4">Consumption Summary</h3>
        <table>
            <thead><tr><th>Item</th><th>Category</th><th>Total Used</th><th>Unit</th></tr></thead>
            <tbody>
            <?php while ($row = mysqli_fetch_assoc($summary)): ?>
            <tr>
                <td class="font-semibold"><?= htmlspecialchars($row['name']) ?></td>
                <td><span class="badge-blue"><?= htmlspecialchars($row['category_name'] ?? 'N/A') ?></span></td>
                <td class="font-bold text-orange-600"><?= number_format($row['total_used'],2) ?></td>
                <td class="text-gray-500"><?= $row['unit'] ?></td>
            </tr>
            <?php endwhile; ?>
            </tbody>
        </table>
    </div>
</div>
</div>

<div class="card">
    <div class="table-responsive">
    <h3 class="text-lg font-bold text-gray-800 mb-4">Detailed Records — <?= date('F Y', strtotime($start)) ?></h3>
    <table>
        <thead><tr><th>#</th><th>Item</th><th>Qty Used</th><th>Unit</th><th>Department</th><th>Date</th><th>Purpose</th></tr></thead>
        <tbody>
        <?php $i=1; $total=0; while ($row = mysqli_fetch_assoc($records)):
            $total += $row['quantity']; ?>
        <tr>
            <td class="text-gray-400"><?= $i++ ?></td>
            <td class="font-semibold"><?= htmlspecialchars($row['item_name']) ?></td>
            <td class="text-orange-600 font-bold"><?= number_format($row['quantity'],2) ?></td>
            <td class="text-gray-500"><?= $row['unit'] ?></td>
            <td><?= htmlspecialchars($row['department'] ?? '—') ?></td>
            <td><?= date('d M Y', strtotime($row['date_used'])) ?></td>
            <td class="text-gray-400 text-xs"><?= htmlspecialchars($row['purpose'] ?? '—') ?></td>
        </tr>
        <?php endwhile; ?>
        <?php if ($i === 1): ?>
        <tr><td colspan="7" class="text-center text-gray-400 py-6">No consumption records for this month.</td></tr>
        <?php endif; ?>
        </tbody>
        <tfoot>
            <tr class="bg-orange-50">
                <td colspan="2" class="px-4 py-3 font-bold text-right">Total Consumed:</td>
                <td class="px-4 py-3 font-bold text-orange-700"><?= number_format($total,2) ?></td>
                <td colspan="4"></td>
            </tr>
        </tfoot>
    </table>
    </div>
</div>

<script>
new Chart(document.getElementById('consumptionChart'), {
    type: 'doughnut',
    data: {
        labels: <?= json_encode($chart_labels) ?>,
        datasets: [{
            data: <?= json_encode($chart_values) ?>,
            backgroundColor: ['#16a34a','#ea580c','#2563eb','#9333ea','#ca8a04','#dc2626','#0891b2','#65a30d'],
            borderWidth: 2
        }]
    },
    options: { responsive:true, plugins:{ legend:{ position:'right' } } }
});
</script>

<?php include '../includes/footer.php'; ?>
