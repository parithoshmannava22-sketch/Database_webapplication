<?php
// Super Admin: View Complaints (sector-wise, date filter)
session_start();
require_once '../includes/database.php';
if (!isset($_SESSION['admin_id'])) {
    header('Location: login.php');
    exit();
}
$sector_id = isset($_GET['sector_id']) ? intval($_GET['sector_id']) : 0;
$where = '';
if ($sector_id) {
    $where = "WHERE c.sector_id = $sector_id";
}
if (isset($_GET['from']) && isset($_GET['to'])) {
    $from = $_GET['from'];
    $to = $_GET['to'];
    $where .= ($where ? ' AND' : 'WHERE') . " c.complaint_date BETWEEN '$from' AND '$to'";
}
$sql = "SELECT c.*, s.name as sector, u.name as uname, u.mobile FROM complaints c JOIN sectors s ON c.sector_id = s.id JOIN users u ON c.user_id = u.id $where ORDER BY c.complaint_date DESC";
$result = $conn->query($sql);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Complaints List</title>
    <link rel="stylesheet" href="../css/style.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
</head>
<body>
    <div class="container py-4">
        <h2 class="mb-4">Complaints List</h2>
        <form class="row g-3 mb-3" method="GET">
            <div class="col-md-3">
                <label>From Date</label>
                <input type="date" name="from" class="form-control" value="<?= isset($_GET['from']) ? $_GET['from'] : '' ?>">
            </div>
            <div class="col-md-3">
                <label>To Date</label>
                <input type="date" name="to" class="form-control" value="<?= isset($_GET['to']) ? $_GET['to'] : '' ?>">
            </div>
            <div class="col-md-3">
                <label>Sector</label>
                <select name="sector_id" class="form-select">
                    <option value="">All</option>
                    <?php $sectors = $conn->query("SELECT * FROM sectors"); while ($row = $sectors->fetch_assoc()): ?>
                    <option value="<?= $row['id'] ?>" <?= ($sector_id == $row['id']) ? 'selected' : '' ?>><?= htmlspecialchars($row['name']) ?></option>
                    <?php endwhile; ?>
                </select>
            </div>
            <div class="col-md-3 align-self-end">
                <button class="material-btn" type="submit">Filter</button>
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
                    <th>Image</th>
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
                    <td>
                        <?php if ($row['image']): ?>
                            <a href="view_image.php?img=<?= urlencode($row['image']) ?>" target="_blank">
                                <img src="../uploads/<?= htmlspecialchars($row['image']) ?>" alt="Complaint Image" style="max-width:60px;max-height:60px;border-radius:6px;border:1px solid #ccc;object-fit:cover;vertical-align:middle;" />
                            </a>
                        <?php endif; ?>
                    </td>
                </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
        <a href="dashboard.php" class="btn btn-secondary mt-3">Back to Dashboard</a>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
