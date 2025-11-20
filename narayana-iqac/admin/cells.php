<?php
require '../db.php'; // Database connection

$message = "";
$edit_id = "";
$edit_name = "";

// Handle Edit Request (When clicking Edit button)
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['load_edit'])) {
    $edit_id = intval($_POST['edit_id']);
    $edit_name = htmlspecialchars($_POST['cell_name']);
}

// Handle Add/Update Action
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['save_cell'])) {
    $dept_name = $_POST['cell_name'];

    if (!empty($_POST['edit_id'])) {
        // Update Action
        $edit_id = intval($_POST['edit_id']);
        $update_sql = "UPDATE necn_cell SET cell_name = ? WHERE cell_id = ?";
        $update_stmt = $conn->prepare($update_sql);
        $update_stmt->bind_param("si", $dept_name, $edit_id);

        if ($update_stmt->execute()) {
            $message = "Cell updated successfully.";
        } else {
            $message = "Error: " . $update_stmt->error;
        }

        $update_stmt->close();
    } else {
        // Add Action
        $insert_sql = "INSERT INTO necn_cell (cell_name) VALUES (?)";
        $insert_stmt = $conn->prepare($insert_sql);
        $insert_stmt->bind_param("s", $dept_name);

        if ($insert_stmt->execute()) {
            $message = "Cell added successfully.";
        } else {
            $message = "Error: " . $insert_stmt->error;
        }

        $insert_stmt->close();
    }

    // Redirect back to the same page to prevent resubmission
    header("Location: " . $_SERVER['PHP_SELF']);
    exit();
}

// Handle Delete Action
if (isset($_GET['delete_id'])) {
    $delete_id = intval($_GET['delete_id']);
    $delete_sql = "DELETE FROM necn_cell WHERE cell_id = ?";
    $delete_stmt = $conn->prepare($delete_sql);
    $delete_stmt->bind_param("i", $delete_id);

    if ($delete_stmt->execute()) {
        $message = "Cell deleted successfully.";
    } else {
        $message = "Error: " . $delete_stmt->error;
    }

    $delete_stmt->close();

    // Redirect back to the same page to prevent issues with GET requests
    header("Location: " . $_SERVER['PHP_SELF']);
    exit();
}

// Fetch Data for Display
$sql = "SELECT * FROM necn_cell ORDER BY cell_id DESC";
$result = $conn->query($sql);
$counter = 1;
?>

<?php include('include/dashboard-layout.php'); ?>
<main class="right-sec">
    <div class="row mt-5">
        <!-- Form Section -->
        <div class="col-lg-12">
            <h4>Add/Edit Cell</h4>
            <form action="" method="POST" class="form-container">
                <input type="hidden" name="edit_id" value="<?= $edit_id ?>">
                <div class="mb-3">
                    <label for="cell_name" class="form-label">Cell Name</label>
                    <input type="text" name="cell_name" id="cell_name" class="form-control" placeholder="Enter Cell Name"
                        value="<?= $edit_name ?>" required>
                </div>
                <button type="submit" name="save_cell" class="btn btn-primary w-30">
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
            <h4>Cell List</h4>
            <table class="table table-striped mt-3">
                <thead class="table-bg">
                    <tr>
                        <th>ID</th>
                        <th>Cell Name</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while ($row = $result->fetch_assoc()): ?>
                    <tr>
                        <td><?= $counter++?></td>
                        <td><?= htmlspecialchars($row['cell_name']) ?></td>
                        <td>
                            <form action="" method="POST" style="display:inline;">
                                <input type="hidden" name="edit_id" value="<?= $row['cell_id'] ?>">
                                <input type="hidden" name="cell_name" value="<?= htmlspecialchars($row['cell_name']) ?>">
                                <button type="submit" name="load_edit" class="btn btn-warning btn-sm">Edit</button>
                            </form>
                            <a href="?delete_id=<?= $row['cell_id'] ?>" class="btn btn-danger btn-sm"
                                onclick="return confirm('Are you sure you want to delete this cell?')">Delete</a>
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
