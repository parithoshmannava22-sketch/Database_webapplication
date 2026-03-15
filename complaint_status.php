<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Complaint Status Tracker</title>
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
</head>
<body>
    <div class="container py-5">
        <div class="row justify-content-center">
            <div class="col-md-8">
                <div class="material-card">
                    <h2 class="mb-4">Track Your Complaint Status</h2>
                    <div class="mb-4 text-end">
                        <a href="index.php" class="material-btn">Back to Home</a>
                    </div>
                    <form method="GET" action="">
                        <div class="mb-3">
                            <label class="form-label">Mobile Number</label>
                            <input type="text" name="mobile" class="form-control" required pattern="[0-9]{10,15}">
                        </div>
                        <button type="submit" class="material-btn">Track</button>
                    </form>
                    <hr>
                    <?php
                    if (isset($_GET['mobile'])) {
                        require_once 'includes/database.php';
                        $mobile = htmlspecialchars($_GET['mobile']);
                        $sql = "SELECT c.id, c.title, c.status, c.complaint_date, s.name AS sector, c.image FROM complaints c JOIN users u ON c.user_id = u.id JOIN sectors s ON c.sector_id = s.id WHERE u.mobile = ? ORDER BY c.complaint_date DESC";
                        $stmt = $conn->prepare($sql);
                        $stmt->bind_param('s', $mobile);
                        $stmt->execute();
                        $result = $stmt->get_result();
                        if ($result->num_rows > 0) {
                            echo '<table class="table material-table mt-4"><thead><tr><th>Title</th><th>Sector</th><th>Date</th><th>Status</th><th>Image</th></tr></thead><tbody>';
                            while ($row = $result->fetch_assoc()) {
                                echo '<tr>';
                                echo '<td>' . htmlspecialchars($row['title']) . '</td>';
                                echo '<td>' . htmlspecialchars($row['sector']) . '</td>';
                                echo '<td>' . htmlspecialchars($row['complaint_date']) . '</td>';
                                echo '<td>' . htmlspecialchars($row['status']) . '</td>';
                                echo '<td>';
                                if (!empty($row['image'])) {
                                    echo '<a href="view_user_image.php?img=' . urlencode($row['image']) . '" target="_blank">View</a>';
                                } else {
                                    echo '-';
                                }
                                echo '</td>';
                                echo '</tr>';
                            }
                            echo '</tbody></table>';
                        } else {
                            echo '<div class="alert alert-warning mt-4">No complaints found for this mobile number.</div>';
                        }
                        $stmt->close();
                    }
                    ?>
                </div>
            </div>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
