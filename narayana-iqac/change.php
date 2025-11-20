<?php
require 'db.php'; // Database connection

$activity = null;

// Fetch data securely using POST
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['institutional_id'])) {
    $institutionalId = intval($_POST['institutional_id']);

    // Fetch the institutional activity details
    $sql = "SELECT * FROM institutional_activity WHERE id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $institutionalId);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        $activity = $result->fetch_assoc();
    } else {
        echo "<script>alert('Institutional activity not found.'); window.location.href='activities.php';</script>";
        exit;
    }
}

// Handle form submission for updates
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update'])) {
    $activityId = intval($_POST['id']);
    $org_option = $_POST['org-option'];
    $org_type = $_POST['org-type'];
    $coordinator = $_POST['coordinator'];
    $title = $_POST['title'];
    $type_1 = $_POST['type-1'];
    $type_2 = $_POST['type-2'];
    $type_3 = $_POST['type-3'];
    $level = $_POST['level'];
    $from_date = $_POST['from'];
    $to_date = $_POST['to'];
    $resource_name = $_POST['resource_name'];
    $resource_affiliation = $_POST['resource_affiliation'];
    $target_audience = $_POST['year'];
    $estimated_audience = $_POST['audience'];
    $faculty_coordinators = $_POST['coordinators'];
    $certificate_required = $_POST['certificate'];
    $details = $_POST['details'];

    // Begin transaction
    $conn->begin_transaction();

    try {
        // Update both institutional_activity and activities tables in one query
        $updateSql = "UPDATE institutional_activity AS ia
                      JOIN activities AS a ON ia.id = a.institutional_id
                      SET 
                        ia.org_option = ?, 
                        ia.org_type = ?, 
                        ia.coordinator = ?, 
                        ia.title = ?, 
                        ia.type_1 = ?, 
                        ia.type_2 = ?, 
                        ia.type_3 = ?, 
                        ia.level = ?, 
                        ia.from_date = ?, 
                        ia.to_date = ?, 
                        ia.resource_name = ?, 
                        ia.resource_affiliation = ?, 
                        ia.target_audience = ?, 
                        ia.estimated_audience = ?, 
                        ia.faculty_coordinators = ?, 
                        ia.certificate_required = ?, 
                        ia.details = ?, 
                        a.status = 'Pending' 
                      WHERE ia.id = ?";

        $stmt = $conn->prepare($updateSql);
        
        // Correct bind_param with 18 variables and types
        $stmt->bind_param("sssssssssssssssssi", 
        $org_option, $org_type, $coordinator, $title, $type_1, $type_2, $type_3, $level, 
        $from_date, $to_date, $resource_name, $resource_affiliation, $target_audience, 
        $estimated_audience, $faculty_coordinators, $certificate_required, $details, $activityId);

        // Execute the update query
        if (!$stmt->execute()) {
            throw new Exception("Error updating institutional_activity and activities: " . $stmt->error);
        }

        // Commit the transaction
        $conn->commit();

        echo "<script>alert('Activity updated successfully! Status set to Pending.'); window.location.href='facultyDashboard.php';</script>";
    } catch (Exception $e) {
        // If any error occurs, rollback the transaction
        $conn->rollback();
        echo "Error: " . $e->getMessage();
    }
}
?>

<head>
    <!-- Bootstrap CSS -->
    <link href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css" rel="stylesheet">
</head>

<main class="container d-flex justify-content-center align-items-center mt-5 ">
    <div class="col-lg-12 col-md-12 col-sm-12">
        <h3 class="text-center mb-4"> Activity</h3>

        <?php if ($activity): ?>
            <form method="POST">
                <input type="hidden" name="id" value="<?= $activity['id'] ?>">
                <h5>Submitted By <?= htmlspecialchars($activity['username'] ?? 'Unknown') ?>!</h5>

                <div class="row">
                    <div class="col-md-6 form-group">
                        <label for="org-option">Org Option</label>
                        <input type="text" id="org-option" name="org-option" class="form-control" 
                               value="<?= htmlspecialchars($activity['org_option']) ?>" readonly required>
                    </div>
                    <div class="col-md-6 form-group">
                        <label for="org-type">Org Type</label>
                        <input type="text" id="org-type" name="org-type" class="form-control" 
                               value="<?= htmlspecialchars($activity['org_type']) ?>" readonly required>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-6 form-group">
                        <label for="coordinator">Coordinator</label>
                        <input type="text" id="coordinator" name="coordinator" class="form-control" 
                               value="<?= htmlspecialchars($activity['coordinator']) ?>" readonly required>
                    </div>
                    <div class="col-md-6 form-group">
                        <label for="title">Title</label>
                        <input type="text" id="title" name="title" class="form-control" 
                               value="<?= htmlspecialchars($activity['title']) ?>" readonly required>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-4 form-group">
                        <label for="type-1">Type 1</label>
                        <input type="text" id="type-1" name="type-1" class="form-control" 
                               value="<?= htmlspecialchars($activity['type_1']) ?>" readonly required>
                    </div>
                    <div class="col-md-4 form-group">
                        <label for="type-2">Type 2</label>
                        <input type="text" id="type-2" name="type-2" class="form-control" 
                               value="<?= htmlspecialchars($activity['type_2']) ?>" readonly required>
                    </div>
                    <div class="col-md-4 form-group">
                        <label for="type-3">Type 3</label>
                        <input type="text" id="type-3" name="type-3" class="form-control" 
                               value="<?= htmlspecialchars($activity['type_3']) ?>" readonly required>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-6 form-group">
                        <label for="level">Level</label>
                        <input type="text" id="level" name="level" class="form-control" 
                               value="<?= htmlspecialchars($activity['level']) ?>" readonly required>
                    </div>
                    <div class="col-md-6 form-group">
                        <label for="from">From Date</label>
                        <input type="date" id="from" name="from" class="form-control" 
                               value="<?= htmlspecialchars($activity['from_date']) ?>" readonly required>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-6 form-group">
                        <label for="to">To Date</label>
                        <input type="date" id="to" name="to" class="form-control" 
                               value="<?= htmlspecialchars($activity['to_date']) ?>" readonly required>
                    </div>
                    <div class="col-md-6 form-group">
                        <label for="resource_name">Resource Name</label>
                        <input type="text" id="resource_name" name="resource_name" class="form-control" 
                               value="<?= htmlspecialchars($activity['resource_name']) ?>" readonly required>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-6 form-group">
                        <label for="resource_affiliation">Resource Affiliation</label>
                        <input type="text" id="resource_affiliation" name="resource_affiliation" class="form-control" 
                               value="<?= htmlspecialchars($activity['resource_affiliation']) ?>" readonly required>
                    </div>
                    <div class="col-md-6 form-group">
                        <label for="year">Target Audience</label>
                        <input type="text" id="year" name="year" class="form-control" 
                               value="<?= htmlspecialchars($activity['target_audience']) ?>" readonly required>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-6 form-group">
                        <label for="audience">Estimated Audience</label>
                        <input type="text" id="audience" name="audience" class="form-control" 
                               value="<?= htmlspecialchars($activity['estimated_audience']) ?>" readonly required>
                    </div>
                    <div class="col-md-6 form-group">
                        <label for="coordinators">Faculty Coordinators</label>
                        <input type="text" id="coordinators" name="coordinators" class="form-control" 
                               value="<?= htmlspecialchars($activity['faculty_coordinators']) ?>" readonly required>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-6 form-group">
                        <label for="certificate">Certificate Required</label>
                        <input type="text" id="certificate" name="certificate" class="form-control" 
                               value="<?= htmlspecialchars($activity['certificate_required']) ?>" readonly required>
                    </div>
                    <div class="col-md-6 form-group">
                        <label for="details">Details</label>
                        <textarea id="details" name="details" class="form-control" readonly><?= htmlspecialchars($activity['details']) ?></textarea>
                    </div>
                </div>

                <div class="text-center mt-3">
                    <button type="button" id="edit-btn" class="btn btn-warning">Edit</button>
                    <button type="submit" name="update" id="update-btn" class="btn btn-success" disabled>Update</button>
                </div>
            </form>
        <?php else: ?>
            <p class="text-center text-danger">No activity selected.</p>
        <?php endif; ?>
    </div>
</main>

<script>
document.addEventListener("DOMContentLoaded", function () {
    const editBtn = document.getElementById("edit-btn");
    const updateBtn = document.getElementById("update-btn");
    const inputs = document.querySelectorAll("input[readonly], textarea[readonly]");

    editBtn.addEventListener("click", function () {
        inputs.forEach(input => input.removeAttribute("readonly"));
        updateBtn.removeAttribute("disabled");
    });
});
</script>

<style>
.btn-warning {
    margin-right: 10px;
}

/* Center the form while shifting it slightly to the right */
.container {
    display: flex;
    justify-content: center;
    align-items: center;
    min-height: 90vh;
    padding-left: 5%; /* Adjust left margin */
}

/* Add some spacing to the form */
.col-lg-10 {
    margin-left: 5%; /* Increased left margin */
    background: white;
    padding: 20px;
    border-radius: 10px;
    box-shadow: 0px 4px 8px rgba(0, 0, 0, 0.2);
}
</style>
