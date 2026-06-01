<?php
session_start();
include '../config/db.php';
if (!isset($_SESSION['food_user_id'])) { header("Location: ../auth/login.php"); exit(); }

$records = mysqli_query($conn,
    "SELECT si.*, fi.name as item_name, fi.unit, s.name as supplier_name
     FROM food_stock_in si
     LEFT JOIN food_items fi    ON si.food_item_id = fi.id
     LEFT JOIN food_suppliers s ON si.supplier_id  = s.id
     ORDER BY si.date_received DESC");
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Stock In Report – Print</title>
<style>
* { font-family: Arial, sans-serif; font-size: 13px; }
body { padding: 20px; }
h2 { text-align: center; color: #14532d; }
p.sub { text-align: center; color: #555; margin-top: -10px; }
table { width: 100%; border-collapse: collapse; margin-top: 20px; }
th { background: #14532d; color: white; padding: 10px; text-align: left; }
td { padding: 8px 10px; border-bottom: 1px solid #e5e7eb; }
tr:nth-child(even) { background: #f0fdf4; }
tfoot td { font-weight: bold; background: #dcfce7; }
.print-btn { display: block; text-align: center; margin: 20px auto; padding: 10px 30px;
             background: #16a34a; color: white; border: none; border-radius: 8px; cursor: pointer; font-size: 14px; }
@media print { .print-btn { display: none; } }
</style>
</head>
<body>
<h2>🍽️ School Food Stock Management</h2>
<p class="sub">Stock In Report — Generated: <?= date('d M Y H:i') ?></p>
<button class="print-btn" onclick="window.print()">🖨️ Print This Report</button>
<table>
    <thead>
        <tr><th>#</th><th>Food Item</th><th>Qty</th><th>Unit</th><th>Supplier</th><th>Date Received</th><th>Cost</th></tr>
    </thead>
    <tbody>
    <?php $i=1; $total=0; while ($row = mysqli_fetch_assoc($records)):
        $total += $row['cost']; ?>
    <tr>
        <td><?= $i++ ?></td>
        <td><?= htmlspecialchars($row['item_name']) ?></td>
        <td><?= number_format($row['quantity'],2) ?></td>
        <td><?= $row['unit'] ?></td>
        <td><?= htmlspecialchars($row['supplier_name'] ?? '—') ?></td>
        <td><?= date('d M Y', strtotime($row['date_received'])) ?></td>
        <td><?= number_format($row['cost'],2) ?></td>
    </tr>
    <?php endwhile; ?>
    </tbody>
    <tfoot>
        <tr><td colspan="6" style="text-align:right">Total Cost:</td><td><?= number_format($total,2) ?></td></tr>
    </tfoot>
</table>
</body>
</html>
