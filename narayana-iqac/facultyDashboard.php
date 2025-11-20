<?php
session_start();

// Check if the user is logged in as faculty
if (!isset($_SESSION['user_id']) || $_SESSION['is_admin'] !== 'faculty') {
    header("Location: login.php"); // Redirect to login if not authenticated
    exit;
}

require 'db.php'; // Include your database connection file

// Function to normalize strings (removes special characters, spaces, hyphens, etc.)
function normalizeString($str) {
    // Remove spaces, hyphens, and convert to lowercase
    return preg_replace('/[^a-zA-Z0-9]/', '', strtolower($str)); // Converts to lowercase and removes non-alphanumeric characters
}

// Get the search term from the user
$search = isset($_POST['search']) ? $_POST['search'] : '';

// Normalize the search term
$normalizedSearch = normalizeString($search);

// Fetch faculty details from the database
$user_id = $_SESSION['user_id'];
$stmt = $conn->prepare("SELECT bioid FROM faculty_registration WHERE id = ?");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();
$faculty = $result->fetch_assoc();

// Prepare the SQL query to fetch faculty activities
$activity_stmt = $conn->prepare("
    SELECT a.activity_id, a.activity_name, a.status, a.activity_code, a.decline_reason, ia.id AS institutional_id
    FROM activities a
    LEFT JOIN institutional_activity ia ON a.activity_name = ia.title
    WHERE (LOWER(REPLACE(a.activity_name, '-', '')) LIKE ? OR LOWER(REPLACE(a.activity_code, '-', '')) LIKE ?)
    AND a.faculty_id = ?
    ORDER BY a.activity_id DESC
");

// Bind normalized search term with wildcards and faculty ID
$searchTerm = "%" . $normalizedSearch . "%";
$activity_stmt->bind_param("ssi", $searchTerm, $searchTerm, $user_id);
$activity_stmt->execute();
$activities = $activity_stmt->get_result();
$counter = 1;
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Faculty Activities</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background-color: #f8f9fa;
        }
        .container {
            margin-top: 50px;
        }
        .badge {
            font-size: 0.9rem;
            padding: 5px 10px;
        }
    </style>
</head>
<body>

<header>
    <div class="container-fluid">
        <div class="row">
            <div class="col-lg-4">
                <img src="assets/img/images.png" alt="" class="img-fluid">
            </div>
            <div class="col-lg-6 pt-4">
                <img src="assets/img/logos.png" alt="" class="img-fluid">
            </div>
            <div class="col-lg-2 mt-4">
                <a href="logout.php" class="btn btn-danger">Logout</a>
            </div>
        </div>
    </div>
</header>
<hr>

<div class="container">
    <h2 class="text-center mb-4">Faculty Activities</h2>

    

    <!-- Add New Activity Button -->
    <div class="text-center mb-3">
        <a href="faculty-iqac2.php" class="btn btn-primary">Add New Activity</a>
    </div>

    <!-- Activity Table -->
    <div class="table-responsive">
        <table class="table table-bordered table-hover">
            <thead class="table-dark">
                <tr>
                    <th>Activity ID</th>
                    <th>Activity Name</th>
                    <th>Status</th>
                    <th>Activity Code</th>
                    <th>Decline Reason</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                <?php if ($activities->num_rows > 0): ?>
                    <?php while ($row = $activities->fetch_assoc()): ?>
                        <tr>
                        <td><?= $counter++ ?></td>
                            <td><?= htmlspecialchars($row['activity_name']) ?></td>
                            <td>
                                <span class="badge 
                                    <?= $row['status'] == 'Approved' ? 'bg-success' : 
                                        ($row['status'] == 'Decline with changes' ? 'bg-danger' : 'bg-warning') ?>">
                                    <?= htmlspecialchars($row['status']) ?>
                                </span>
                            </td>
                            <td><?= $row['status'] === 'Approved' ? htmlspecialchars($row['activity_code']) : '-' ?></td>
                            <td><?= $row['status'] === 'Decline with changes' ? htmlspecialchars($row['decline_reason']) : '-' ?></td>
                            <td>
                                <?php if ($row['status'] === 'Decline with changes'): ?>
                                    <form action="edit_activity.php" method="POST" style="display:inline;">
                                        <input type="hidden" name="institutional_id" value="<?= $row['institutional_id'] ?>"> <!-- Hidden institutional_id -->
                                        <button type="submit" class="btn btn-info btn-sm">Edit</button>
                                    </form>
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="6" class="text-center">No activities found.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
