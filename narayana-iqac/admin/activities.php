<?php
require '../db.php'; // Database connection

$message = "";

function fetchInstitutionalId($conn, $activity_name) {
    $inst_query = "SELECT id AS institutional_id FROM institutional_activity WHERE title = ?";
    $inst_stmt = $conn->prepare($inst_query);
    $inst_stmt->bind_param("s", $activity_name);
    $inst_stmt->execute();
    $inst_result = $inst_stmt->get_result();
    $institutional_id = null;

    if ($inst_result->num_rows > 0) {
        $row = $inst_result->fetch_assoc();
        $institutional_id = $row['institutional_id'];
    }

    $inst_stmt->close();
    return $institutional_id;
}

// Handle Update Action
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $edit_id = intval($_POST['edit_id']);
    $status = $_POST['status'];
    $decline_reason = $_POST['decline_reason'] ?? null;
    $activity_code = null;

    if ($status === "Approved") {
        $event_date = date('Ymd');
        $event_number_query = "SELECT COUNT(*) AS event_count FROM activities WHERE activity_code LIKE 'Q{$event_date}%'"; 
        $event_number_result = $conn->query($event_number_query);
        $event_number = 1;

        if ($event_number_result->num_rows > 0) {
            $row = $event_number_result->fetch_assoc();
            $event_number = $row['event_count'] + 1;
        }

        $event_number = str_pad($event_number, 2, '0', STR_PAD_LEFT);
        $activity_code = "Q" . $event_date . $event_number;
    }

    $update_sql = "UPDATE activities SET status = ?, activity_code = ?, decline_reason = ? WHERE activity_id = ?";
    $update_stmt = $conn->prepare($update_sql);
    $update_stmt->bind_param("sssi", $status, $activity_code, $decline_reason, $edit_id);

    if ($update_stmt->execute()) {
        $message = "Activity updated successfully.";
    } else {
        $message = "Error: " . $update_stmt->error;
    }

    $update_stmt->close();
    header("Location: " . $_SERVER['PHP_SELF']);
    exit();
}

// Fetch only activities that are 'pending'
$sql = "SELECT a.*, ia.id AS institutional_id 
        FROM activities a 
        LEFT JOIN institutional_activity ia 
        ON a.activity_name = ia.title
        WHERE a.status = 'pending'   -- Only fetch 'pending' activities
        ORDER BY a.activity_id DESC";
$result = $conn->query($sql);

// Initialize a counter variable
$counter = 1;
?>

<?php include('include/dashboard-layout.php'); ?>
<main class="container">
    <div class="row mt-5 pt-5 justify-content-center">
        <div class="col-lg-8">
            <h4>Pending Activities List</h4>
            <table class="table table-striped mt-3">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Activity Name</th>
                        <th>Status</th>
                        <th>Event Code</th>
                        <th>Decline Reason</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while ($row = $result->fetch_assoc()): ?>
                    <tr>
                        <td><?= $counter++ ?> <!-- Display the counter value and increment it for the next row --></td>
                        <td><?= $row['activity_name'] ?></td>
                        <td><?= $row['status'] ?></td>
                        <td><?= $row['activity_code'] ?? '-' ?></td>
                        <td><?= $row['decline_reason'] ?? '-' ?></td>
                        <td style="white-space: nowrap;">
                            <div style="display: inline-block;">
                                <!-- Approve Button -->
                                <form method="POST" action="" style="display: inline;">
                                    <input type="hidden" name="edit_id" value="<?= $row['activity_id'] ?>">
                                    <input type="hidden" name="status" value="Approved">
                                    <button type="submit" class="btn btn-success btn-sm">Approve</button>
                                </form>

                                <!-- Decline with Changes Button -->
                                <button type="button" onclick="showDeclineReason(<?= $row['activity_id'] ?>)" class="btn btn-danger btn-sm">Decline with changes</button>

                                <!-- Decline Reason Form -->
                                <form method="POST" action="" id="declineForm_<?= $row['activity_id'] ?>" style="display: none; margin-top: 5px;">
                                    <input type="hidden" name="edit_id" value="<?= $row['activity_id'] ?>">
                                    <input type="hidden" name="status" value="Decline with changes">
                                    <textarea name="decline_reason" class="form-control" placeholder="Enter reason"></textarea>
                                    <button type="submit" class="btn btn-warning btn-sm mt-2">Submit</button>
                                </form>

                                <!-- View Button -->
                                <form action="edit_activity.php" method="POST" style="display: inline;">
                                    <input type="hidden" name="institutional_id" value="<?= $row['institutional_id'] ?>">
                                    <button type="submit" class="btn btn-info btn-sm">View</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </div>
</main>

<footer class="mt-5 fixed-bottom">
    <div class="container">
        <div class="footer-text">&copy; 2025 Narayana Engineering College. All Rights Reserved</div>
    </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
function showDeclineReason(activityId) {
    document.getElementById("declineForm_" + activityId).style.display = "block";
}
</script>

</body>
</html>
