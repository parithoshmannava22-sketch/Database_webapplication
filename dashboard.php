<?php
// Super Admin Dashboard (sector cards, complaint stats, sector-wise view)
session_start();
require_once '../includes/database.php';
if (!isset($_SESSION['admin_id'])) {
    header('Location: login.php');
    exit();
}
// Get sector stats
$sectors = $conn->query("SELECT * FROM sectors");
$sector_cards = [];
while ($sector = $sectors->fetch_assoc()) {
    $sid = $sector['id'];
    $count = $conn->query("SELECT COUNT(*) as cnt FROM complaints WHERE sector_id = $sid")->fetch_assoc()['cnt'];
    $sector_cards[] = [
        'name' => $sector['name'],
        'count' => $count,
        'id' => $sid
    ];
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Super Admin Dashboard</title>
    <link rel="stylesheet" href="../css/style.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
</head>
<body>
    <div class="container py-4">
        <h2 class="mb-4">Super Admin Dashboard</h2>
        <div class="row">
            <?php foreach ($sector_cards as $card): ?>
            <div class="col-md-4 mb-3">
                <div class="material-card d-flex justify-content-between align-items-center">
                    <div>
                        <h5><?= htmlspecialchars($card['name']) ?></h5>
                        <span class="material-badge"><?= $card['count'] ?> complaints</span>
                    </div>
                    <a href="complaints.php?sector_id=<?= $card['id'] ?>" class="btn btn-outline-primary">View</a>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
        <div class="mt-4">
            <a href="create_employee.php" class="material-btn">Create Employee</a>
            <a href="reports.php" class="material-btn">Reports</a>
            <a href="logout.php" class="btn btn-danger float-end">Logout</a>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
