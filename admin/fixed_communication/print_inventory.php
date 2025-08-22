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
$qry = $conn->query("SELECT * FROM inventory_receiving WHERE id = $id");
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
        <h2>Inventory Item Details for FIXED COMMUNICATION</h2>
    </div>
    <table class="table table-bordered">
        <tr><th>QTY</th><td><?php echo $row['qty']; ?></td></tr>
        <tr><th>EQMT</th><td><?php echo $row['equipment']; ?></td></tr>
        <tr><th>MODEL</th><td><?php echo $row['model']; ?></td></tr>
        <tr><th>SERIAL NR</th><td><?php echo $row['serial_number']; ?></td></tr>
        <tr><th>STATUS</th><td><?php echo $row['status']; ?></td></tr>
        <tr><th>REMARKS</th><td><?php echo $row['remarks']; ?></td></tr>
        <tr><th>OPERATOR/MAINTAINER</th><td><?php echo $row['operator']; ?></td></tr>
        <tr><th>CEIS RATING</th><td><?php echo $row['ceis_rating'] ?? 'None'; ?></td></tr>
    </table>
    <div class="text-center no-print" style="margin-top:30px;">
        <button class="btn btn-primary" onclick="window.print()"><i class="fa fa-print"></i> Print</button>
        <button class="btn btn-secondary" onclick="window.close()">Close</button>
    </div>
</body>
</html>
