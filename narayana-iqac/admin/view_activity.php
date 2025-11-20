<?php
// Database connection
require '../db.php';

// Check if ID is provided
if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    die("Invalid request. No activity ID provided.");
}

// Get the activity ID
$activityId = intval($_GET['id']);

// Fetch the activity details from the database
$sql = "SELECT * FROM activities WHERE activity_id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $activityId);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows > 0) {
    $activity = $result->fetch_assoc();
} else {
    die("Activity not found.");
}
?>

<?php include('include/dashboard-layout.php'); ?>
<main class="container mt-5">
    <h3 class="text-center mb-4">Activity Details</h3>
    <table class="table table-bordered">
        <tr>
            <th>ID</th>
            <td><?= htmlspecialchars($activity['activity_id']) ?></td>
        </tr>
        <tr>
            <th>Activity Name</th>
            <td><?= htmlspecialchars($activity['activity_name']) ?></td>
        </tr>
        <tr>
            <th>Status</th>
            <td><?= htmlspecialchars($activity['status']) ?></td>
        </tr>
        <tr>
            <th>Event Code</th>
            <td><?= htmlspecialchars($activity['activity_code'] ?? '-') ?></td>
        </tr>
    </table>
    <a href="index.php" class="btn btn-primary">Back</a>
</main>
<footer class="fixed-bottom">
    <div class="container">
        <div class="footer-text">&copy; 2024 Narayana Engineering College. All Rights Reserved</div>
    </div>
</footer>
</body>
</html>
