<?php
require_once dirname(__DIR__, 2) . '/config.php';
require_once dirname(__DIR__, 2) . '/classes/DBConnection.php';
$db = new DBConnection();
$conn = $db->conn;
if (!isset($_GET['id'])) {
    echo "<h3>No inventory item selected.</h3>";
    exit;
}
$id = intval($_GET['id']);
$qry = $conn->query("SELECT * FROM inventory_sales WHERE id = $id");
if ($qry->num_rows == 0) {
    echo "<h3>Inventory item not found.</h3>";
    exit;
}
$row = $qry->fetch_assoc();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Print Inventory Item</title>
    <link rel="stylesheet" href="/sms/plugins/bootstrap/css/bootstrap.min.css">
    <style>
        body { padding: 30px; }
        .print-header { text-align: center; margin-bottom: 30px; }
        .table { width: 60%; margin: 0 auto; }
        @media print {
            .no-print { display: none; }
        }
    </style>
</head>
<body>
    <div class="print-header">
        <h2>Sales Inventory Item Details for Recapitulation</h2>
    </div>
    <table class="table table-bordered">
        <tr><th>Section Name</th><td><?php echo htmlspecialchars($row['section_name'] ?? '') ?></td></tr>
        <tr><th>QTY</th><td><?php echo $row['qty']; ?></td></tr>
        <tr><th>OPNL</th><td><?php echo $row['opnl']; ?></td></tr>
        <tr><th>NON-OPNL</th><td><?php echo $row['non_opnl']; ?></td></tr>
        <tr><th>TOTAL</th><td><?php echo ($row['opnl'] + $row['non_opnl']); ?></td></tr>
    </table>
    <div class="text-center no-print" style="margin-top:30px;">
        <button class="btn btn-primary" onclick="window.print()"><i class="fa fa-print"></i> Print</button>
        <button class="btn btn-secondary" onclick="window.close()">Close</button>
    </div>
</body>
</html>
