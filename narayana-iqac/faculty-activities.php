<?php
require './db.php'; // Database connection

// Fetch Data for Display
$sql = "SELECT activity_id, activity_name, status, activity_code FROM activities ORDER BY activity_id DESC"; // Added iac_code to the query
$result = $conn->query($sql);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Activities</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background-color: #f8f9fa;
        }
        .card {
            border: none;
            border-radius: 10px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
        }
        .card-title {
            font-size: 1.25rem;
            font-weight: bold;
        }
        .container {
            margin-top: 50px;
        }
        .badge {
            font-size: 0.9rem;
        }
        .add-activity-btn {
            margin-bottom: 20px;
        }
    </style>
</head>
<body>
<header>
    <div class="container-fluid">
        <div class="row">
            <div class="col-lg-4">
                <div class="image">
                    <img src="assets/img/images.png" alt="">
                </div>
            </div>
            <div class="col-lg-6">
                <div class="image pt-4">
                    <img src="assets/img/logos.png" alt="" class="img-fluid">
                </div>
            </div>
            <div class="col-lg-2">
                <div class="button mt-4">
                    <a href="logout.php" class="btn btn-danger">Logout</a>
                </div>
            </div>
        </div>
    </div>
</header>
<hr>
<div class="container">
    <h2 class="text-center mb-5">Activities</h2>
    <!-- Add New Activity Button -->
    <div class="text-center add-activity-btn">
        <a href="faculty-iqac2.php" class="btn btn-primary">Add New Activity</a>
    </div>
    <div class="row g-4">
        <?php while ($row = $result->fetch_assoc()): ?>
            <div class="col-md-4">
                <!-- Check if the status is Pending -->
                <?php if ($row['status'] === 'Pending'): ?>
                    <a href="faculty-iqac.php?activity_id=<?= $row['activity_id'] ?>" class="text-decoration-none">
                <?php endif; ?>
                        <div class="card">
                            <div class="card-body">
                                <h5 class="card-title"><?= htmlspecialchars($row['activity_name']) ?></h5>
                                <p class="text-muted">Activity ID: <?= $row['activity_id'] ?></p>
                                <p>
                                    Status: 
                                    <span class="badge 
                                        <?= $row['status'] == 'Approved' ? 'bg-success' : ($row['status'] == 'Rejected' ? 'bg-danger' : 'bg-warning') ?>">
                                        <?= htmlspecialchars($row['status']) ?>
                                    </span>
                                </p>
                                <!-- Display IAC Code if status is Approved -->
                                <?php if ($row['status'] === 'Approved'): ?>
                                    <p class="text-muted">IAC Code: <?= htmlspecialchars($row['activity_code']) ?></p>
                                <?php endif; ?>
                            </div>
                        </div>
                <?php if ($row['status'] === 'Pending'): ?>
                    </a>
                <?php endif; ?>
            </div>
        <?php endwhile; ?>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>