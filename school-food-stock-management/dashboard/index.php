<?php
include '../includes/header.php';
include '../config/db.php';

$total_items      = mysqli_num_rows(mysqli_query($conn, "SELECT id FROM food_items"));
$total_suppliers  = mysqli_num_rows(mysqli_query($conn, "SELECT id FROM food_suppliers WHERE status='active'"));
$total_categories = mysqli_num_rows(mysqli_query($conn, "SELECT id FROM food_categories"));

$today = date('Y-m-d');
$near  = date('Y-m-d', strtotime('+7 days'));

$low_stock   = mysqli_num_rows(mysqli_query($conn, "SELECT id FROM food_items WHERE quantity < 10 AND quantity > 0"));
$expired     = mysqli_num_rows(mysqli_query($conn, "SELECT id FROM food_items WHERE expiry_date < '$today' AND expiry_date IS NOT NULL"));
$near_expiry = mysqli_num_rows(mysqli_query($conn, "SELECT id FROM food_items WHERE expiry_date BETWEEN '$today' AND '$near'"));

$month_start = date('Y-m-01');
$month_end   = date('Y-m-t');
$monthly_row = mysqli_fetch_assoc(mysqli_query($conn,
    "SELECT COALESCE(SUM(quantity),0) as total FROM food_stock_out WHERE date_used BETWEEN '$month_start' AND '$month_end'"));
$monthly_consumption = $monthly_row['total'];

$recent_in = mysqli_query($conn,
    "SELECT si.*, fi.name as item_name, s.name as supplier_name
     FROM food_stock_in si
     LEFT JOIN food_items fi    ON si.food_item_id = fi.id
     LEFT JOIN food_suppliers s ON si.supplier_id  = s.id
     ORDER BY si.created_at DESC LIMIT 5");

$recent_out = mysqli_query($conn,
    "SELECT so.*, fi.name as item_name
     FROM food_stock_out so
     LEFT JOIN food_items fi ON so.food_item_id = fi.id
     ORDER BY so.created_at DESC LIMIT 5");

// Chart — last 6 months
$chart_labels = []; $chart_in = []; $chart_out = [];
for ($i = 5; $i >= 0; $i--) {
    $m_start = date('Y-m-01', strtotime("-$i months"));
    $m_end   = date('Y-m-t',  strtotime("-$i months"));
    $chart_labels[] = date('M Y', strtotime("-$i months"));
    $in_r  = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COALESCE(SUM(quantity),0) as t FROM food_stock_in  WHERE date_received BETWEEN '$m_start' AND '$m_end'"));
    $out_r = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COALESCE(SUM(quantity),0) as t FROM food_stock_out WHERE date_used     BETWEEN '$m_start' AND '$m_end'"));
    $chart_in[]  = (float)$in_r['t'];
    $chart_out[] = (float)$out_r['t'];
}
?>
<?php include '../includes/sidebar.php'; ?>

<div class="space-y-6">

    <!-- HERO -->
    <div class="bg-gradient-to-r from-green-900 via-green-700 to-emerald-600 rounded-3xl p-8 text-white relative overflow-hidden shadow-xl">
        <div class="absolute top-0 right-0 w-64 h-64 bg-white/10 rounded-full -mt-16 -mr-16"></div>
        <div class="absolute bottom-0 left-0 w-48 h-48 bg-white/10 rounded-full -mb-16 -ml-16"></div>
        <div class="relative z-10">
            <h1 class="text-3xl font-bold mb-2">Welcome, <?= htmlspecialchars($_SESSION['food_fullname']) ?> 👋</h1>
            <p class="text-green-100">School Food Stock Management Dashboard</p>
            <div class="mt-5 flex flex-wrap gap-3">
                <a href="../stock_in/add.php"  class="bg-white text-green-800 hover:bg-green-50 px-5 py-2 rounded-xl font-semibold text-sm transition">+ Stock In</a>
                <a href="../stock_out/add.php" class="bg-green-800/40 hover:bg-green-800/60 border border-white/20 px-5 py-2 rounded-xl font-semibold text-sm transition">+ Stock Out</a>
                <a href="../reports/stock_report.php" class="bg-green-800/40 hover:bg-green-800/60 border border-white/20 px-5 py-2 rounded-xl font-semibold text-sm transition">📊 Reports</a>
                <?php if (($_SESSION['food_role'] ?? '') === 'admin'): ?>
                <a href="../users/profile.php" class="bg-green-800/40 hover:bg-green-800/60 border border-white/20 px-5 py-2 rounded-xl font-semibold text-sm transition">👤 Edit Profile</a>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <!-- ALERTS -->
    <?php if ($expired > 0): ?>
    <div class="bg-red-50 border border-red-200 rounded-2xl p-4 flex items-center gap-3">
        <span class="text-2xl">⚠️</span>
        <div><p class="font-semibold text-red-700"><?= $expired ?> Expired Item(s) Found</p>
        <p class="text-red-500 text-xs">Please review and remove expired food items immediately.</p></div>
        <a href="../food_items/view.php?filter=expired" class="ml-auto text-red-600 hover:underline text-sm font-medium">View →</a>
    </div>
    <?php endif; ?>
    <?php if ($near_expiry > 0): ?>
    <div class="bg-yellow-50 border border-yellow-200 rounded-2xl p-4 flex items-center gap-3">
        <span class="text-2xl">🕐</span>
        <div><p class="font-semibold text-yellow-700"><?= $near_expiry ?> Item(s) Expiring Within 7 Days</p>
        <p class="text-yellow-500 text-xs">Take action before these items expire.</p></div>
        <a href="../food_items/view.php?filter=near_expiry" class="ml-auto text-yellow-600 hover:underline text-sm font-medium">View →</a>
    </div>
    <?php endif; ?>
    <?php if ($low_stock > 0): ?>
    <div class="bg-orange-50 border border-orange-200 rounded-2xl p-4 flex items-center gap-3">
        <span class="text-2xl">📉</span>
        <div><p class="font-semibold text-orange-700"><?= $low_stock ?> Item(s) Running Low on Stock</p>
        <p class="text-orange-500 text-xs">Restock these items soon.</p></div>
        <a href="../food_items/view.php?filter=low_stock" class="ml-auto text-orange-600 hover:underline text-sm font-medium">View →</a>
    </div>
    <?php endif; ?>

    <!-- STAT CARDS -->
    <div class="grid grid-cols-2 md:grid-cols-3 xl:grid-cols-6 gap-4">
    <?php
    $cards = [
        ['Total Food Items',    $total_items,                        '📦','blue',   '../food_items/view.php'],
        ['Total Suppliers',     $total_suppliers,                    '🚚','purple', '../suppliers/view.php'],
        ['Categories',          $total_categories,                   '🏷️','indigo', '../categories/view.php'],
        ['Low Stock',           $low_stock,                          '📉','orange', '../food_items/view.php?filter=low_stock'],
        ['Expired Items',       $expired,                            '⚠️','red',    '../food_items/view.php?filter=expired'],
        ['Monthly Consumption', number_format($monthly_consumption,1),'📊','green', '../reports/consumption_report.php'],
    ];
    $colors = [
        'blue'   => ['bg-blue-50',   'text-blue-700',   'text-blue-800'],
        'purple' => ['bg-purple-50', 'text-purple-700', 'text-purple-800'],
        'indigo' => ['bg-indigo-50', 'text-indigo-700', 'text-indigo-800'],
        'orange' => ['bg-orange-50', 'text-orange-700', 'text-orange-800'],
        'red'    => ['bg-red-50',    'text-red-700',    'text-red-800'],
        'green'  => ['bg-green-50',  'text-green-700',  'text-green-800'],
    ];
    foreach ($cards as $c):
        [$label,$val,$icon,$color,$link] = $c;
        [$bg,$text,$num] = $colors[$color];
    ?>
    <a href="<?= $link ?>" class="<?= $bg ?> rounded-2xl p-5 shadow-sm hover:shadow-md transition hover:-translate-y-1 block">
        <div class="text-3xl mb-2"><?= $icon ?></div>
        <div class="text-2xl font-bold <?= $num ?>"><?= $val ?></div>
        <div class="text-xs <?= $text ?> mt-1 font-medium"><?= $label ?></div>
    </a>
    <?php endforeach; ?>
    </div>

    <!-- CHART + QUICK ACTIONS -->
    <div class="grid grid-cols-1 xl:grid-cols-2 gap-6">
        <div class="card">
            <h3 class="text-lg font-bold text-gray-800 mb-4">📈 Stock Movement (Last 6 Months)</h3>
            <canvas id="stockChart" height="200"></canvas>
        </div>
        <div class="card">
            <h3 class="text-lg font-bold text-gray-800 mb-4">⚡ Quick Actions</h3>
            <div class="grid grid-cols-2 gap-3">
                <a href="../food_items/add.php"           class="bg-blue-50 hover:bg-blue-100 text-blue-700 p-4 rounded-xl text-center font-semibold text-sm transition">📦 Add Food Item</a>
                <a href="../categories/add.php"           class="bg-purple-50 hover:bg-purple-100 text-purple-700 p-4 rounded-xl text-center font-semibold text-sm transition">🏷️ Add Category</a>
                <a href="../suppliers/add.php"            class="bg-indigo-50 hover:bg-indigo-100 text-indigo-700 p-4 rounded-xl text-center font-semibold text-sm transition">🚚 Add Supplier</a>
                <a href="../stock_in/add.php"             class="bg-green-50 hover:bg-green-100 text-green-700 p-4 rounded-xl text-center font-semibold text-sm transition">⬇️ Stock In</a>
                <a href="../stock_out/add.php"            class="bg-orange-50 hover:bg-orange-100 text-orange-700 p-4 rounded-xl text-center font-semibold text-sm transition">⬆️ Stock Out</a>
                <a href="../purchases/add.php"            class="bg-pink-50 hover:bg-pink-100 text-pink-700 p-4 rounded-xl text-center font-semibold text-sm transition">🛒 New Purchase</a>
                <a href="../reports/stock_report.php"     class="bg-teal-50 hover:bg-teal-100 text-teal-700 p-4 rounded-xl text-center font-semibold text-sm transition">📊 Stock Report</a>
                <a href="../reports/annual_report.php"    class="bg-gray-50 hover:bg-gray-100 text-gray-700 p-4 rounded-xl text-center font-semibold text-sm transition">📅 Annual Report</a>
            </div>
        </div>
    </div>

    <!-- RECENT ACTIVITY -->
    <div class="grid grid-cols-1 xl:grid-cols-2 gap-6">
        <div class="card">
            <div class="flex justify-between items-center mb-4">
                <h3 class="text-lg font-bold text-gray-800">⬇️ Recent Stock In</h3>
                <a href="../stock_in/view.php" class="text-green-600 hover:underline text-sm">View All</a>
            </div>
            <div class="table-responsive">
            <table>
                <thead><tr><th>Item</th><th>Qty</th><th>Supplier</th><th>Date</th></tr></thead>
                <tbody>
                <?php while ($row = mysqli_fetch_assoc($recent_in)): ?>
                <tr>
                    <td class="font-medium"><?= htmlspecialchars($row['item_name']) ?></td>
                    <td><?= $row['quantity'] ?></td>
                    <td class="text-gray-500"><?= htmlspecialchars($row['supplier_name'] ?? 'N/A') ?></td>
                    <td class="text-gray-400"><?= date('d M', strtotime($row['date_received'])) ?></td>
                </tr>
                <?php endwhile; ?>
                <?php if (mysqli_num_rows($recent_in) === 0): ?>
                <tr><td colspan="4" class="text-center text-gray-400 py-4">No records yet</td></tr>
                <?php endif; ?>
                </tbody>
            </table>
            </div>
        </div>
        <div class="card">
            <div class="flex justify-between items-center mb-4">
                <h3 class="text-lg font-bold text-gray-800">⬆️ Recent Stock Out</h3>
                <a href="../stock_out/view.php" class="text-green-600 hover:underline text-sm">View All</a>
            </div>
            <div class="table-responsive">
            <table>
                <thead><tr><th>Item</th><th>Qty</th><th>Department</th><th>Date</th></tr></thead>
                <tbody>
                <?php while ($row = mysqli_fetch_assoc($recent_out)): ?>
                <tr>
                    <td class="font-medium"><?= htmlspecialchars($row['item_name']) ?></td>
                    <td><?= $row['quantity'] ?></td>
                    <td class="text-gray-500"><?= htmlspecialchars($row['department'] ?? 'N/A') ?></td>
                    <td class="text-gray-400"><?= date('d M', strtotime($row['date_used'])) ?></td>
                </tr>
                <?php endwhile; ?>
                <?php if (mysqli_num_rows($recent_out) === 0): ?>
                <tr><td colspan="4" class="text-center text-gray-400 py-4">No records yet</td></tr>
                <?php endif; ?>
                </tbody>
            </table>
            </div>
        </div>
    </div>

</div>

<script>
new Chart(document.getElementById('stockChart'), {
    type: 'bar',
    data: {
        labels: <?= json_encode($chart_labels) ?>,
        datasets: [
            { label:'Stock In',  data: <?= json_encode($chart_in) ?>,  backgroundColor:'rgba(22,163,74,0.7)',  borderRadius:6 },
            { label:'Stock Out', data: <?= json_encode($chart_out) ?>, backgroundColor:'rgba(220,38,38,0.7)',  borderRadius:6 }
        ]
    },
    options: { responsive:true, plugins:{ legend:{ position:'top' } }, scales:{ y:{ beginAtZero:true } } }
});
</script>

<?php include '../includes/footer.php'; ?>
