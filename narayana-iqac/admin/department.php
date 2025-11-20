<?php
require '../db.php'; // Database connection

$message = "";
$edit_id = "";
$edit_name = "";

// Handle Add/Update Action
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['dept_name'])) {
    $dept_name = $_POST['dept_name'];

    if (!empty($_POST['edit_id'])) {
        // Update Action
        $edit_id = intval($_POST['edit_id']);
        $update_sql = "UPDATE necn_dept SET dept_name = ? WHERE dept_id = ?";
        $update_stmt = $conn->prepare($update_sql);
        $update_stmt->bind_param("si", $dept_name, $edit_id);

        if ($update_stmt->execute()) {
            $message = "Department updated successfully.";
        } else {
            $message = "Error: " . $update_stmt->error;
        }

        $update_stmt->close();
    } else {
        // Add Action
        $insert_sql = "INSERT INTO necn_dept (dept_name) VALUES (?)";
        $insert_stmt = $conn->prepare($insert_sql);
        $insert_stmt->bind_param("s", $dept_name);

        if ($insert_stmt->execute()) {
            $message = "Department added successfully.";
        } else {
            $message = "Error: " . $insert_stmt->error;
        }

        $insert_stmt->close();
    }

    // Redirect back to prevent form resubmission
    header("Location: " . $_SERVER['PHP_SELF']);
    exit();
}

// Handle Delete Action
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['delete_id'])) {
    $delete_id = intval($_POST['delete_id']);
    $delete_sql = "DELETE FROM necn_dept WHERE dept_id = ?";
    $delete_stmt = $conn->prepare($delete_sql);
    $delete_stmt->bind_param("i", $delete_id);

    if ($delete_stmt->execute()) {
        $message = "Department deleted successfully.";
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
    $query = "SELECT * FROM necn_dept WHERE dept_id = ?";
    $stmt = $conn->prepare($query);
    $stmt->bind_param("i", $edit_id);
    $stmt->execute();
    $result = $stmt->get_result()->fetch_assoc();

    if ($result) {
        $edit_name = $result['dept_name'];
    }
}

// Fetch Data for Display
$sql = "SELECT * FROM necn_dept ORDER BY dept_id DESC";
$result = $conn->query($sql);
$counter = 1;
?>

<?php include('include/dashboard-layout.php'); ?>
<main class="right-sec">
    <div class="row mt-5">
        <!-- Form Section -->
        <div class="col-lg-12">
            <h4>Add/Edit Department</h4>
            <form action="" method="POST" class="form-container">
                <input type="hidden" name="edit_id" value="<?= $edit_id ?>">
                <div class="mb-3">
                    <label for="dept_name" class="form-label">Department Name</label>
                    <input type="text" name="dept_name" id="dept_name" class="form-control" placeholder="Enter Department Name"
                        value="<?= htmlspecialchars($edit_name) ?>" required>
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
    <div class="row mt-4">
        <!-- Table Section -->
        <div class="col-lg-8">
            <h4>Department List</h4>
            <table class="table table-striped mt-3">
                <thead class="table-bg">
                    <tr>
                        <th>ID</th>
                        <th>Department Name</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while ($row = $result->fetch_assoc()): ?>
                    <tr>
                        <td><?= $counter++ ?></td>
                        <td><?= htmlspecialchars($row['dept_name']) ?></td>
                        <td>
                            <!-- Edit Form (No URL Parameters) -->
                            <form action="" method="POST" style="display:inline;">
                                <input type="hidden" name="edit_id" value="<?= $row['dept_id'] ?>">
                                <input type="hidden" name="edit_request" value="true">
                                <button type="submit" class="btn btn-warning btn-sm">Edit</button>
                            </form>

                            <!-- Delete Form (No URL Parameters) -->
                            <form action="" method="POST" style="display:inline;">
                                <input type="hidden" name="delete_id" value="<?= $row['dept_id'] ?>">
                                <button type="submit" class="btn btn-danger btn-sm"
                                    onclick="return confirm('Are you sure you want to delete this department?')">Delete</button>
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
