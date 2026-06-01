<?php
session_start();
include '../config/db.php';
if (!isset($_SESSION['food_user_id'])) { header("Location: ../auth/login.php"); exit(); }

$id  = (int)($_GET['id'] ?? 0);
$row = mysqli_fetch_assoc(mysqli_query($conn,
    "SELECT p.*, s.name as supplier_name, s.phone as supplier_phone, s.email as supplier_email, s.address as supplier_address,
            fi.name as item_name, fi.unit, u.fullname as created_by_name
     FROM food_purchases p
     LEFT JOIN food_suppliers s ON p.supplier_id  = s.id
     LEFT JOIN food_items fi    ON p.food_item_id = fi.id
     LEFT JOIN food_users u     ON p.created_by   = u.id
     WHERE p.id = $id"));

if (!$row) { echo "Purchase not found."; exit(); }
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Invoice – <?= htmlspecialchars($row['purchase_order_no']) ?></title>
<style>
* { font-family: Arial, sans-serif; }
body { padding: 30px; max-width: 700px; margin: auto; color: #1a1a1a; }
.header { display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: 30px; }
.logo { font-size: 22px; font-weight: bold; color: #14532d; }
.logo span { display: block; font-size: 12px; color: #555; font-weight: normal; }
.invoice-title { text-align: right; }
.invoice-title h2 { font-size: 28px; color: #14532d; margin: 0; }
.invoice-title p { margin: 2px 0; font-size: 12px; color: #555; }
.section h4 { font-size: 11px; text-transform: uppercase; color: #888; margin-bottom: 6px; }
.section p { margin: 3px 0; font-size: 13px; }
table { width: 100%; border-collapse: collapse; margin-top: 20px; }
th { background: #14532d; color: white; padding: 10px; text-align: left; font-size: 13px; }
td { padding: 10px; border-bottom: 1px solid #e5e7eb; font-size: 13px; }
.total-row { background: #f0fdf4; font-weight: bold; }
.status { display: inline-block; padding: 4px 12px; border-radius: 20px; font-size: 12px; font-weight: bold; }
.status.received  { background: #dcfce7; color: #16a34a; }
.status.pending   { background: #fef9c3; color: #ca8a04; }
.status.cancelled { background: #fee2e2; color: #dc2626; }
.print-btn { display: block; text-align: center; margin: 20px auto; padding: 10px 30px;
             background: #16a34a; color: white; border: none; border-radius: 8px; cursor: pointer; font-size: 14px; }
.footer-note { text-align: center; margin-top: 40px; font-size: 11px; color: #aaa; border-top: 1px solid #e5e7eb; padding-top: 15px; }
@media print { .print-btn { display: none; } }
</style>
</head>
<body>
<div class="header">
    <div class="logo">🍽️ School Food Stock<span>Management System</span></div>
    <div class="invoice-title">
        <h2>INVOICE</h2>
        <p><strong><?= htmlspecialchars($row['purchase_order_no']) ?></strong></p>
        <p>Date: <?= date('d M Y', strtotime($row['purchase_date'])) ?></p>
        <p>Status: <span class="status <?= $row['status'] ?>"><?= ucfirst($row['status']) ?></span></p>
    </div>
</div>

<div style="display:flex; gap:40px; margin-bottom:20px;">
    <div class="section" style="flex:1">
        <h4>Supplier</h4>
        <p><strong><?= htmlspecialchars($row['supplier_name'] ?? 'N/A') ?></strong></p>
        <p><?= htmlspecialchars($row['supplier_phone'] ?? '') ?></p>
        <p><?= htmlspecialchars($row['supplier_email'] ?? '') ?></p>
        <p><?= htmlspecialchars($row['supplier_address'] ?? '') ?></p>
    </div>
    <div class="section" style="flex:1">
        <h4>Invoice Details</h4>
        <p>Invoice No: <strong><?= htmlspecialchars($row['invoice_no'] ?? 'N/A') ?></strong></p>
        <p>Created By: <?= htmlspecialchars($row['created_by_name'] ?? 'N/A') ?></p>
        <p>Created At: <?= date('d M Y', strtotime($row['created_at'])) ?></p>
    </div>
</div>

<table>
    <thead><tr><th>Item</th><th>Unit</th><th>Quantity</th><th>Unit Price</th><th>Total</th></tr></thead>
    <tbody>
        <tr>
            <td><?= htmlspecialchars($row['item_name'] ?? 'N/A') ?></td>
            <td><?= htmlspecialchars($row['unit'] ?? '') ?></td>
            <td><?= number_format($row['quantity'],2) ?></td>
            <td><?= number_format($row['unit_price'],2) ?></td>
            <td><?= number_format($row['total_price'],2) ?></td>
        </tr>
    </tbody>
    <tfoot>
        <tr class="total-row">
            <td colspan="4" style="text-align:right">TOTAL AMOUNT:</td>
            <td><?= number_format($row['total_price'],2) ?></td>
        </tr>
    </tfoot>
</table>

<?php if ($row['notes']): ?>
<div class="section" style="margin-top:20px">
    <h4>Notes</h4>
    <p><?= htmlspecialchars($row['notes']) ?></p>
</div>
<?php endif; ?>

<button class="print-btn" onclick="window.print()">🖨️ Print Invoice</button>
<div class="footer-note">This is a computer-generated invoice from the School Food Stock Management System.<br>Generated on <?= date('d M Y H:i') ?></div>
</body>
</html>
