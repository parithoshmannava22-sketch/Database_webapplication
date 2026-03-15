<?php
// admin/view_image.php
session_start();
if (!isset($_SESSION['admin_id'])) {
    header('Location: login.php');
    exit();
}
if (!isset($_GET['img'])) {
    echo 'No image specified.';
    exit();
}
$image = basename($_GET['img']);
$img_path = '../uploads/' . $image;
if (!file_exists($img_path)) {
    echo 'Image not found.';
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>View Complaint Image</title>
    <link rel="stylesheet" href="../css/style.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
</head>
<body>
    <div class="container py-5">
        <div class="row justify-content-center">
            <div class="col-md-8">
                <div class="material-card text-center">
                    <h2 class="mb-4">Complaint Image</h2>
                    <img src="<?= htmlspecialchars($img_path) ?>" alt="Complaint Image" style="max-width:100%;max-height:500px;border-radius:10px;border:2px solid #2563EB;box-shadow:0 4px 24px rgba(37,99,235,0.10);margin-bottom:20px;" />
                    <div>
                        <a href="complaints.php" class="material-btn mt-3">Back to Complaints List</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
