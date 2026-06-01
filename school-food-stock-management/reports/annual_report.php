<?php
include '../includes/header.php';
include '../config/db.php';

$year = (int)($_GET['year'] ?? date('Y'));

$monthly_in = []; $monthly_out = [];
$months = ['Jan','Feb','Mar','Apr','May','Jun','Jul','Aug','Sep','Oct','Nov','Dec'];
for ($m = 1; $m <= 12; $m++) {
    $s = sprintf('%04d-%02d-01', $year, $m);
    $e = date('Y-m-t', strtotime($s));
    $ri = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COALESCE(SUM(quantity),0) as t FROM food_stock_in  WHERE date_received BETWEEN '$s' AND '$e'"));
    $ro = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COALESCE(SUM(quantity),0) as t FROM food_stock_out WHERE date_used     BETWEEN '$s' AND '$e'"));
    $monthly_in[]  = (float)$ri['t'];
    $monthly_out[] = (float)$ro['t'];
}

$tin  = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COALESCE(SUM(quantity),0) as t, COALESCE(SUM(cost),0) as c FROM food_stock_in  WHERE YEAR(date_received)=$year"));
$tout = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COALESCE(SUM(quantity),0) as t FROM food_stock_out WHERE YEAR(date_used)=$year"));
$tpur = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COALESCE(SUM(total_price),0) as t, COUNT(*) as cnt FROM food_purchases WHERE YEAR(purchase_date)=$year"));

$top = mysqli_query($conn,
    "SELECT fi.name, fi.unit, SUM(so.quantity) as total
     FROM food_stock_out so LEFT JOIN food_items fi ON so.food_item_id=fi.id
     WHERE YEAR(so.date_used)=$year GROUP BY so.food_item_id ORDER BY total DESC LIMIT 5");
?>
<?php include '../includes/sidebar.php'; ?>

<div class="flex items-center justify-between mb-6">
    <h1 class="text-2xl font-bold text-green-900">📅 Annual Report — <?= $year ?></h1>
    <div class="flex gap-2">
        <form method="GET" class="flex gap-2 items-center">
            <select name="year" style="width:auto">
                <?php for ($y = date('Y'); $y >= date('Y')-5; $y--): ?>
                <option value="<?= $y ?>" <?= $y==$year?'selected':'' ?>><?= $y ?></option>
                <?php endfor; ?>
            </select>
            <button type="submit" class="bg-green-700 text-white px-4 py-2 rounded-xl text-sm font-semibold">Go</button>
        </form>
        <button onclick="window.print()" class="bg-gray-600 hover:bg-gray-700 text-white px-4 py-2 rounded-xl text-sm font-semibold"><i class="fa fa-print mr-1"></i> Print</button>
    </div>
</div>

<div class="grid grid-cols-2 md:grid-cols-4 gap-4 mb-6">
    <div class="bg-green-50 rounded-2xl p-5 text-center"><div class="text-3xl font-bold text-green-700"><?= number_format($tin['t'],1) ?></div><div class="text-sm text-green-600 mt-1">Total Stock In</div></div>
    <div class="bg-orange-50 rounded-2xl p-5 text-center"><div class="text-3xl font-bold text-orange-600"><?= number_format($tout['t'],1) ?></div><div class="text-sm text-orange-500 mt-1">Total Stock Out</div></div>
    <div class="bg-blue-50 rounded-2xl p-5 text-center"><div class="text-3xl font-bold text-blue-700"><?= number_format($tin['c'],2) ?></div><div class="text-sm text-blue-600 mt-1">Delivery Cost</div></div>
    <div class="bg-purple-50 rounded-2xl p-5 text-center"><div class="text-3xl font-bold text-purple-700"><?= $tpur['cnt'] ?></div><div class="text-sm text-purple-600 mt-1">Purchase Orders</div></div>
</div>

<div class="card mb-6">
    <h3 class="text-lg font-bold text-gray-800 mb-4">Monthly Stock Movement — <?= $year ?></h3>
    <canvas id="annualChart" height="120"></canvas>
</div>

<div class="grid grid-cols-1 xl:grid-cols-2 gap-6">
    <div class="card">
        <h3 class="text-lg font-bold text-gray-800 mb-4">🏆 Top 5 Consumed Items</h3>
        <table>
            <thead><tr><th>Item</th><th>Total Used</th><th>Unit</th></tr></thead>
            <tbody>
            <?php while ($row = mysqli_fetch_assoc($top)): ?>
            <tr><td class="font-semibold"><?= htmlspecialchars($row['name']) ?></td><td class="font-bold text-orange-600"><?= number_format($row['total'],2) ?></td><td class="text-gray-500"><?= $row['unit'] ?></td></tr>
            <?php endwhile; ?>
            </tbody>
        </table>
    </div>
    <div class="card">
        <h3 class="text-lg font-bold text-gray-800 mb-4">📋 Monthly Breakdown</h3>
        <table>
            <thead><tr><th>Month</th><th>Stock In</th><th>Stock Out</th></tr></thead>
            <tbody>
            <?php foreach ($months as $idx => $mn): ?>
            <tr><td class="font-medium"><?= $mn ?> <?= $year ?></td><td class="text-green-700 font-semibold"><?= number_format($monthly_in[$idx],2) ?></td><td class="text-orange-600 font-semibold"><?= number_format($monthly_out[$idx],2) ?></td></tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<script>
new Chart(document.getElementById('annualChart'), {
    type: 'line',
    data: {
        labels: <?= json_encode($months) ?>,
        datasets: [
            { label:'Stock In',  data:<?= json_encode($monthly_in) ?>,  borderColor:'#16a34a', backgroundColor:'rgba(22,163,74,0.1)',  tension:0.4, fill:true },
            { label:'Stock Out', data:<?= json_encode($monthly_out) ?>, borderColor:'#ea580c', backgroundColor:'rgba(234,88,12,0.1)',   tension:0.4, fill:true }
        ]
    },
    options:{ responsive:true, plugins:{ legend:{ position:'top' } }, scales:{ y:{ beginAtZero:true } } }
});
</script>

<?php include '../includes/footer.php'; ?>
