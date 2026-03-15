<?php
// Super Admin: Reports Export (Excel, CSV, PDF)
session_start();
require_once '../includes/database.php';
if (!isset($_SESSION['admin_id'])) {
    header('Location: login.php');
    exit();
}
// Filters
$sector_id = isset($_GET['sector_id']) ? intval($_GET['sector_id']) : 0;
$status = isset($_GET['status']) ? $_GET['status'] : '';
$where = [];
if ($sector_id) $where[] = "c.sector_id = $sector_id";
if ($status) $where[] = "c.status = '$status'";
if (isset($_GET['from']) && isset($_GET['to'])) {
    $from = $_GET['from'];
    $to = $_GET['to'];
    $where[] = "c.complaint_date BETWEEN '$from' AND '$to'";
}
$where_sql = $where ? 'WHERE ' . implode(' AND ', $where) : '';
$sql = "SELECT c.*, s.name as sector, u.name as uname, u.mobile FROM complaints c JOIN sectors s ON c.sector_id = s.id JOIN users u ON c.user_id = u.id $where_sql ORDER BY c.complaint_date DESC";
$result = $conn->query($sql);
// Export logic
if (isset($_GET['export'])) {
    $type = $_GET['export'];
    $filename = 'complaints_' . date('Ymd_His');
    if ($type == 'csv' || $type == 'excel') {
        header('Content-Type: text/csv');
        header('Content-Disposition: attachment; filename="'.$filename.'.csv"');
        $out = fopen('php://output', 'w');
        fputcsv($out, ['Title','Sector','User','Mobile','Date','Status']);
        while ($row = $result->fetch_assoc()) {
            fputcsv($out, [$row['title'],$row['sector'],$row['uname'],$row['mobile'],$row['complaint_date'],$row['status']]);
        }
        fclose($out);
        exit();
    } elseif ($type == 'pdf') {
        require '../includes/fpdf.php';
        $pdf = new FPDF();
        $pdf->AddPage();
        $pdf->SetFont('Arial','B',12);
        $pdf->Cell(0,10,'Complaints Report',0,1,'C');
        $pdf->SetFont('Arial','',10);
        $pdf->Cell(40,8,'Title',1);$pdf->Cell(30,8,'Sector',1);$pdf->Cell(30,8,'User',1);$pdf->Cell(25,8,'Mobile',1);$pdf->Cell(25,8,'Date',1);$pdf->Cell(30,8,'Status',1);$pdf->Ln();
        $result = $conn->query($sql); // re-run for PDF
        while ($row = $result->fetch_assoc()) {
            $pdf->Cell(40,8,$row['title'],1);$pdf->Cell(30,8,$row['sector'],1);$pdf->Cell(30,8,$row['uname'],1);$pdf->Cell(25,8,$row['mobile'],1);$pdf->Cell(25,8,$row['complaint_date'],1);$pdf->Cell(30,8,$row['status'],1);$pdf->Ln();
        }
        $pdf->Output();
        exit();
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reports</title>
    <link rel="stylesheet" href="../css/style.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
</head>
<body>
    <div class="container py-4">
        <h2 class="mb-4">Complaints Reports</h2>
        <form class="row g-3 mb-3" method="GET">
            <div class="col-md-2">
                <label>From Date</label>
                <input type="date" name="from" class="form-control" value="<?= isset($_GET['from']) ? $_GET['from'] : '' ?>">
            </div>
            <div class="col-md-2">
                <label>To Date</label>
                <input type="date" name="to" class="form-control" value="<?= isset($_GET['to']) ? $_GET['to'] : '' ?>">
            </div>
            <div class="col-md-2">
                <label>Sector</label>
                <select name="sector_id" class="form-select">
                    <option value="">All</option>
                    <?php $sectors = $conn->query("SELECT * FROM sectors"); while ($row = $sectors->fetch_assoc()): ?>
                    <option value="<?= $row['id'] ?>" <?= ($sector_id == $row['id']) ? 'selected' : '' ?>><?= htmlspecialchars($row['name']) ?></option>
                    <?php endwhile; ?>
                </select>
            </div>
            <div class="col-md-2">
                <label>Status</label>
                <select name="status" class="form-select">
                    <option value="">All</option>
                    <option <?= $status=='Pending'?'selected':'' ?>>Pending</option>
                    <option <?= $status=='In Progress'?'selected':'' ?>>In Progress</option>
                    <option <?= $status=='Resolved'?'selected':'' ?>>Resolved</option>
                </select>
            </div>
            <div class="col-md-4 align-self-end">
                <button class="material-btn" type="submit">Filter</button>
                <a href="?<?= http_build_query(array_merge($_GET,['export'=>'csv'])) ?>" class="btn btn-outline-primary">Export CSV</a>
                <a href="?<?= http_build_query(array_merge($_GET,['export'=>'excel'])) ?>" class="btn btn-outline-success">Export Excel</a>
                <a href="?<?= http_build_query(array_merge($_GET,['export'=>'pdf'])) ?>" class="btn btn-outline-danger">Export PDF</a>
            </div>
        </form>
        <table class="table material-table">
            <thead>
                <tr>
                    <th>Title</th>
                    <th>Sector</th>
                    <th>User</th>
                    <th>Mobile</th>
                    <th>Date</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($row = $result->fetch_assoc()): ?>
                <tr>
                    <td><?= htmlspecialchars($row['title']) ?></td>
                    <td><?= htmlspecialchars($row['sector']) ?></td>
                    <td><?= htmlspecialchars($row['uname']) ?></td>
                    <td><?= htmlspecialchars($row['mobile']) ?></td>
                    <td><?= htmlspecialchars($row['complaint_date']) ?></td>
                    <td><?= htmlspecialchars($row['status']) ?></td>
                </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
        <a href="dashboard.php" class="btn btn-secondary mt-3">Back to Dashboard</a>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
