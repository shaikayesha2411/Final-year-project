<?php
require '../db.php'; // Database connection

$message = "";

// Fetch only declined activities with changes (status = 'Declined with changes')
$sql = "SELECT a.*, ia.id AS institutional_id 
        FROM activities a 
        LEFT JOIN institutional_activity ia 
        ON a.activity_name = ia.title
        WHERE a.status = 'Decline with changes'  -- Assuming this is the status
        ORDER BY a.activity_id DESC";
$result = $conn->query($sql);

// Initialize a counter variable for sequential IDs
$counter = 1;
?>

<?php include('include/dashboard-layout.php'); ?>
<main class="container">
    <div class="row mt-5 pt-5 justify-content-center">
        <div class="col-lg-8">
            <h4>Declined with Changes Activities List</h4>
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
                        <td><?= $counter++ ?> <!-- Display the counter value and increment it for each row --></td>
                        <td><?= $row['activity_name'] ?></td>
                        <td><?= $row['status'] ?></td>

                        <td><?= $row['activity_code'] ?? '-' ?></td>
                        <td><?= $row['decline_reason'] ?? '-' ?></td>
                        <td style="white-space: nowrap;">
                            <div style="display: inline-block;">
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

</body>
</html>
