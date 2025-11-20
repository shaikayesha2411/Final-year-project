<?php
// Database connection
require '../db.php';

if (isset($_GET['id'])) {
    // Sanitize the ID to prevent SQL injection
    $activityId = intval($_GET['id']);

    // Prepare the SQL query
    $sql = "SELECT * FROM institutional_activity WHERE id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $activityId);
    $stmt->execute();
    $result = $stmt->get_result();

    // Check if any data was returned
    if ($result->num_rows > 0) {
        $activity = $result->fetch_assoc();
        ?>
        <div class="container-fluid mt-3">
            <!-- Single Table with all data -->
            <div class="table-responsive">
                <table class="table table-bordered table-striped">
                    
                    <tbody>
                        <!-- Event Information -->
                        <tr>
                            <td><strong>Coordinator</strong></td>
                            <td><?php echo htmlspecialchars($activity['coordinator']); ?></td>
                        </tr>
                        <tr>
                            <td><strong>Dept/Cell</strong></td>
                            <td><?php echo htmlspecialchars($activity['org_type']); ?></td>
                        </tr>
                        <tr>
                            <td><strong>Event Title</strong></td>
                            <td><?php echo htmlspecialchars($activity['title']); ?></td>
                        </tr>
                        <tr>
                            <td><strong>Event Date</strong></td>
                            <td><?php echo htmlspecialchars($activity['from_date']) . ' to ' . htmlspecialchars($activity['to_date']); ?></td>
                        </tr>
                        <tr>
                            <td><strong>Resource Person</strong></td>
                            <td><?php echo htmlspecialchars($activity['resource_name']); ?> (<?php echo htmlspecialchars($activity['resource_affiliation']); ?>)</td>
                        </tr>

                        <!-- Audience & Certificate Information -->
                        <tr>
                            <td><strong>Target Audience</strong></td>
                            <td><?php echo htmlspecialchars($activity['target_audience']); ?></td>
                        </tr>
                        <tr>
                            <td><strong>Estimated Audience</strong></td>
                            <td><?php echo htmlspecialchars($activity['estimated_audience']); ?></td>
                        </tr>
                        <tr>
                            <td><strong>Faculty Coordinators</strong></td>
                            <td><?php echo htmlspecialchars($activity['faculty_coordinators']); ?></td>
                        </tr>
                        <tr>
                            <td><strong>Certificate Required</strong></td>
                            <td><?php echo htmlspecialchars($activity['certificate_required']); ?></td>
                        </tr>
                        <tr>
                            <td><strong>Event Level</strong></td>
                            <td><?php echo htmlspecialchars($activity['level']); ?></td>
                        </tr>

                        <!-- Event Types & Comments -->
                        <tr>
                            <td><strong>Event Types</strong></td>
                            <td><?php echo htmlspecialchars($activity['type_1']) . ', ' . htmlspecialchars($activity['type_2']) . ', ' . htmlspecialchars($activity['type_3']); ?></td>
                        </tr>
                        <tr>
                            <td><strong>Comments</strong></td>
                            <td><?php echo htmlspecialchars($activity['details']); ?></td>
                        </tr>
                    </tbody>
                </table>
            </div>
            
            <!-- Edit Button -->
<!-- <a href            ="edit_activity.php?id=<?php echo $activity['id']; ?>" class="btn btn-primary mt-3">Edit</a> -->
        </div>
        <?php
    } else {
        echo "<p class='text-danger'>No details found for this activity.</p>";
    }
} else {
    echo "<p class='text-danger'>Invalid request. No activity ID provided.</p>";
}
?>
