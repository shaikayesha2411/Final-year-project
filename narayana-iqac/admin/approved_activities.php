<?php
require '../db.php'; // Database connection

$message = "";

// Fetch only approved activities (status = 'Approved')
$sql = "SELECT a.*, ia.id AS institutional_id 
        FROM activities a 
        LEFT JOIN institutional_activity ia 
        ON a.activity_name = ia.title
        WHERE a.status = 'Approved'
        ORDER BY a.activity_id DESC";
$result = $conn->query($sql);

// Handle Withdrawal Action
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['withdrawal_reason'])) {
    $activity_id = intval($_POST['activity_id']);
    $withdrawal_reason = $_POST['withdrawal_reason'];

    // Update the withdrawal reason in the database
    $update_sql = "UPDATE activities SET withdrawal_reason = ? WHERE activity_id = ?";
    $update_stmt = $conn->prepare($update_sql);
    $update_stmt->bind_param("si", $withdrawal_reason, $activity_id);

    if ($update_stmt->execute()) {
        $message = "Withdrawal reason updated successfully.";
    } else {
        $message = "Error: " . $update_stmt->error;
    }

    $update_stmt->close();
    header("Location: " . $_SERVER['PHP_SELF']);
    exit();
}

// Initialize a counter variable for sequential IDs
$counter = 1;
?>

<?php include('include/dashboard-layout.php'); ?>
<main class="container">
    <div class="row mt-5 pt-5 justify-content-center">
        <div class="col-lg-8">
            <h4>Approved Activities List</h4>
            <table class="table table-striped mt-3">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Activity Name</th>
                        <th>Status</th>
                        <th>Event Code</th>
                        <th>Withdrawal Reason</th> <!-- Withdrawal Reason Column -->
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while ($row = $result->fetch_assoc()): ?>
                    <tr>
                        <td><?= $counter++ ?> <!-- Display the counter value and increment it for each row --></td>
                        <td><?= $row['activity_name'] ?></td>
                        <td><?= $row['status'] == 'Approved' ? 'Approved' : 'Pending' ?></td>
                        <td><?= $row['activity_code'] ?? '-' ?></td>
                        <td><?= $row['withdrawal_reason'] ?? '-' ?></td> <!-- Display Withdrawal Reason -->
                        <td style="white-space: nowrap;">
                            <div style="display: inline-block;">
                                <!-- View Button -->
                                <form action="edit_activity.php" method="POST" style="display: inline;">
                                    <input type="hidden" name="institutional_id" value="<?= $row['institutional_id'] ?>">
                                    <button type="submit" class="btn btn-info btn-sm">View</button>
                                </form>

                                <?php if ($row['status'] == 'Approved'): // Show Withdraw button only if status is 'Approved' ?>
                                    <!-- Withdraw Button -->
                                    <button type="button" class="btn btn-danger btn-sm" onclick="showWithdrawForm(<?= $row['activity_id'] ?>)">Withdraw</button>

                                    <!-- Withdrawal Reason Form -->
                                    <form method="POST" action="" id="withdrawForm_<?= $row['activity_id'] ?>" style="display: none; margin-top: 5px;">
                                        <input type="hidden" name="activity_id" value="<?= $row['activity_id'] ?>">
                                        <div class="mb-3">
                                            <label for="withdrawal_reason" class="form-label">Withdrawal Reason</label>
                                            <textarea class="form-control" id="withdrawal_reason" name="withdrawal_reason" rows="3" required></textarea>
                                        </div>
                                        <button type="submit" class="btn btn-primary btn-sm">Submit</button>
                                    </form>
                                <?php endif; ?>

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
// Show Withdraw Form when the Withdraw button is clicked
function showWithdrawForm(activityId) {
    // Display the withdrawal reason form
    document.getElementById("withdrawForm_" + activityId).style.display = "block";
}
</script>

</body>
</html>
