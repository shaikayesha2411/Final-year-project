<?php
require '../db.php'; // Database connection

$message = "";
$edit_id = "";
$edit_type = "";

// Handle Add/Update Action
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['pto_type'])) {
    $pto_type = $_POST['pto_type'];
    $timestamp = date('Y-m-d H:i:s');

    if (!empty($_POST['edit_id'])) {
        // Update Action
        $edit_id = intval($_POST['edit_id']);
        $update_sql = "UPDATE necn_pto_type SET pto_type = ?, pto_update = ? WHERE pto_id = ?";
        $update_stmt = $conn->prepare($update_sql);
        $update_stmt->bind_param("ssi", $pto_type, $timestamp, $edit_id);

        if ($update_stmt->execute()) {
            $message = "PTO type updated successfully.";
        } else {
            $message = "Error: " . $update_stmt->error;
        }

        $update_stmt->close();
    } else {
        // Add Action
        $insert_sql = "INSERT INTO necn_pto_type (pto_type, pto_update) VALUES (?, ?)";
        $insert_stmt = $conn->prepare($insert_sql);
        $insert_stmt->bind_param("ss", $pto_type, $timestamp);

        if ($insert_stmt->execute()) {
            $message = "PTO type added successfully.";
        } else {
            $message = "Error: " . $insert_stmt->error;
        }

        $insert_stmt->close();
    }

    // Redirect to prevent form resubmission
    header("Location: " . $_SERVER['PHP_SELF']);
    exit();
}

// Handle Delete Action
if (isset($_POST['delete_id'])) {
    $delete_id = intval($_POST['delete_id']);
    $delete_sql = "DELETE FROM necn_pto_type WHERE pto_id = ?";
    $delete_stmt = $conn->prepare($delete_sql);
    $delete_stmt->bind_param("i", $delete_id);

    if ($delete_stmt->execute()) {
        $message = "PTO type deleted successfully.";
    } else {
        $message = "Error: " . $delete_stmt->error;
    }

    $delete_stmt->close();
    header("Location: " . $_SERVER['PHP_SELF']);
    exit();
}

// Handle Edit Request Without URL Parameters
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['edit_request'])) {
    $edit_id = intval($_POST['edit_id']);
    $query = "SELECT * FROM necn_pto_type WHERE pto_id = ?";
    $stmt = $conn->prepare($query);
    $stmt->bind_param("i", $edit_id);
    $stmt->execute();
    $result = $stmt->get_result()->fetch_assoc();

    if ($result) {
        $edit_type = $result['pto_type'];
    }
}

// Fetch Data for Display
$sql = "SELECT * FROM necn_pto_type ORDER BY pto_id DESC";
$result = $conn->query($sql);
$counter = 1;
?>

<?php include('include/dashboard-layout.php'); ?>
<main class="container">
    <div class="row mt-4 justify-content-center">
        <!-- Form Section -->
        <div class="col-lg-4">
            <h4>Add/Edit Type</h4>
            <form action="" method="POST" class="form-container">
                <input type="hidden" name="edit_id" value="<?= $edit_id ?>">
                <div class="mb-3">
                    <label for="pto_type" class="form-label">Type</label>
                    <input type="text" name="pto_type" id="pto_type" class="form-control" placeholder="Enter type"
                        value="<?= htmlspecialchars($edit_type) ?>" required>
                </div>
                <button type="submit" class="btn btn-primary w-30">
                    <?= $edit_id ? 'Update' : 'Save' ?>
                </button>
            </form>
            <!-- Display message -->
            <?php if (!empty($message)): ?>
            <div class="alert alert-info mt-3">
                <?= $message ?>
            </div>
            <?php endif; ?>
        </div>
    </div>
    
    <div class="row mt-4 justify-content-center">
        <!-- Table Section -->
        <div class="col-lg-6">
            <h4>Types List</h4>
            <table class="table table-striped mt-3">
                <thead class="table-bg">
                    <tr>
                        <th>ID</th>
                        <th>Type</th>
                        <!-- <th>Last Updated</th> -->
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while ($row = $result->fetch_assoc()): ?>
                    <tr>
                        <td><?= $counter++ ?></td>
                        <td><?= htmlspecialchars($row['pto_type']) ?></td>
                        <!-- <td><?= $row['pto_update'] ?></td> -->
                        <td>
                            <!-- Edit Form (No URL Parameters) -->
                            <form action="" method="POST" style="display:inline;">
                                <input type="hidden" name="edit_id" value="<?= $row['pto_id'] ?>">
                                <input type="hidden" name="edit_request" value="true">
                                <button type="submit" class="btn btn-warning btn-sm">Edit</button>
                            </form>

                            <!-- Delete Form (No URL Parameters) -->
                            <form action="" method="POST" style="display:inline;">
                                <input type="hidden" name="delete_id" value="<?= $row['pto_id'] ?>">
                                <button type="submit" class="btn btn-danger btn-sm"
                                    onclick="return confirm('Are you sure you want to delete this PTO type?')">Delete</button>
                            </form>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>  
            </table>
        </div>
    </div>
</main>

<footer class="fixed-bottom">
    <div class="container">
        <div class="footer-text">
            &copy; 2025 Narayana Engineering College. All Rights Reserved
        </div>
    </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
