<?php
session_start();
include '../config/db.php';
if (!isset($_SESSION['food_user_id'])) { header("Location: ../auth/login.php"); exit(); }

$records = mysqli_query($conn,
    "SELECT so.*, fi.name as item_name, fi.unit, u.fullname as issued_by_name
     FROM food_stock_out so
     LEFT JOIN food_items fi ON so.food_item_id = fi.id
     LEFT JOIN food_users u  ON so.issued_by    = u.id
     ORDER BY so.date_used DESC");
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Stock Out Report – Print</title>
<style>
* { font-family: Arial, sans-serif; font-size: 13px; }
body { padding: 20px; }
h2 { text-align: center; color: #14532d; }
p.sub { text-align: center; color: #555; margin-top: -10px; }
table { width: 100%; border-collapse: collapse; margin-top: 20px; }
th { background: #ea580c; color: white; padding: 10px; text-align: left; }
td { padding: 8px 10px; border-bottom: 1px solid #e5e7eb; }
tr:nth-child(even) { background: #fff7ed; }
tfoot td { font-weight: bold; background: #fed7aa; }
.print-btn { display: block; text-align: center; margin: 20px auto; padding: 10px 30px;
             background: #ea580c; color: white; border: none; border-radius: 8px; cursor: pointer; font-size: 14px; }
@media print { .print-btn { display: none; } }
</style>
</head>
<body>
<h2>🍽️ School Food Stock Management</h2>
<p class="sub">Stock Out Report — Generated: <?= date('d M Y H:i') ?></p>
<button class="print-btn" onclick="window.print()">🖨️ Print This Report</button>
<table>
    <thead>
        <tr><th>#</th><th>Food Item</th><th>Qty Used</th><th>Unit</th><th>Department</th><th>Date Used</th><th>Issued By</th></tr>
    </thead>
    <tbody>
    <?php $i=1; $total=0; while ($row = mysqli_fetch_assoc($records)):
        $total += $row['quantity']; ?>
    <tr>
        <td><?= $i++ ?></td>
        <td><?= htmlspecialchars($row['item_name']) ?></td>
        <td><?= number_format($row['quantity'],2) ?></td>
        <td><?= $row['unit'] ?></td>
        <td><?= htmlspecialchars($row['department'] ?? '—') ?></td>
        <td><?= date('d M Y', strtotime($row['date_used'])) ?></td>
        <td><?= htmlspecialchars($row['issued_by_name'] ?? '—') ?></td>
    </tr>
    <?php endwhile; ?>
    </tbody>
    <tfoot>
        <tr><td colspan="2" style="text-align:right">Total Issued:</td><td><?= number_format($total,2) ?></td><td colspan="4"></td></tr>
    </tfoot>
</table>
</body>
</html>
