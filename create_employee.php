<?php
// Super Admin: Create Employee
session_start();
require_once '../includes/database.php';
if (!isset($_SESSION['admin_id'])) {
    header('Location: login.php');
    exit();
}
$msg = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = $_POST['name'];
    $username = $_POST['username'];
    $password = $_POST['password'];
    $sector_id = intval($_POST['sector_id']);
    $sql = "INSERT INTO employees (name, username, password, sector_id) VALUES (?, ?, MD5(?), ?)";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param('sssi', $name, $username, $password, $sector_id);
    if ($stmt->execute()) {
        $msg = 'Employee created successfully!';
    } else {
        $msg = 'Error: ' . $conn->error;
    }
    $stmt->close();
}
$sectors = $conn->query("SELECT * FROM sectors");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Create Employee</title>
    <link rel="stylesheet" href="../css/style.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
</head>
<body>
    <div class="container py-4">
        <div class="material-card">
            <h2 class="mb-4">Create Government Employee</h2>
            <?php if ($msg) echo '<div class="alert alert-info">'.$msg.'</div>'; ?>
            <form method="POST">
                <div class="mb-3">
                    <label class="form-label">Name</label>
                    <input type="text" name="name" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Username</label>
                    <input type="text" name="username" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Password</label>
                    <input type="password" name="password" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Assign Sector</label>
                    <select name="sector_id" class="form-select" required>
                        <option value="">Select Sector</option>
                        <?php while ($row = $sectors->fetch_assoc()): ?>
                        <option value="<?= $row['id'] ?>"><?= htmlspecialchars($row['name']) ?></option>
                        <?php endwhile; ?>
                    </select>
                </div>
                <button type="submit" class="material-btn">Create Employee</button>
            </form>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
