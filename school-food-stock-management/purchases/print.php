<?php
session_start();
include '../config/db.php';
if (!isset($_SESSION['food_user_id'])) { header("Location: ../auth/login.php"); exit(); }

$records = mysqli_query($conn,
    "SELECT p.*, s.name as supplier_name, fi.name as item_name
     FROM food_purchases p
     LEFT JOIN food_suppliers s ON p.supplier_id  = s.id
     LEFT JOIN food_items fi    ON p.food_item_id = fi.id
     ORDER BY p.purchase_date DESC");
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Purchases Report – Print</title>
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
<p class="sub">Purchases Report — Generated: <?= date('d M Y H:i') ?></p>
<button class="print-btn" onclick="window.print()">🖨️ Print</button>
<table>
    <thead>
        <tr><th>#</th><th>PO No.</th><th>Item</th><th>Supplier</th><th>Qty</th><th>Unit Price</th><th>Total</th><th>Date</th><th>Status</th></tr>
    </thead>
    <tbody>
    <?php $i=1; $grand=0; while ($row = mysqli_fetch_assoc($records)):
        $grand += $row['total_price']; ?>
    <tr>
        <td><?= $i++ ?></td>
        <td><?= htmlspecialchars($row['purchase_order_no']) ?></td>
        <td><?= htmlspecialchars($row['item_name'] ?? '—') ?></td>
        <td><?= htmlspecialchars($row['supplier_name'] ?? '—') ?></td>
        <td><?= number_format($row['quantity'],2) ?></td>
        <td><?= number_format($row['unit_price'],2) ?></td>
        <td><?= number_format($row['total_price'],2) ?></td>
        <td><?= date('d M Y', strtotime($row['purchase_date'])) ?></td>
        <td><?= ucfirst($row['status']) ?></td>
    </tr>
    <?php endwhile; ?>
    </tbody>
    <tfoot>
        <tr><td colspan="6" style="text-align:right">Grand Total:</td><td><?= number_format($grand,2) ?></td><td colspan="2"></td></tr>
    </tfoot>
</table>
</body>
</html>
