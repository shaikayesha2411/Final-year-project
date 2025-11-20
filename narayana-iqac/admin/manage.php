<?php
// Include the database connection
require '../db.php'; // Ensure 'db.php' contains your database connection details

// Handle form submission for adding new references
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['add_reference'])) {
    // Retrieve form inputs
    $pto_type = $_POST['pto_type']; // Get the PTO type as a string
    $pto_reference = $_POST['pto_reference']; // Reference input
    $timestamp = date('Y-m-d H:i:s'); // Current timestamp

    // Check if all required fields are filled
    if (!empty($pto_reference) && !empty($pto_type)) {
        // Insert into the database using a prepared statement
        $sql = "INSERT INTO necn_pto_reference (pto_reference, pto_type, pto_ref_update) 
                VALUES (?, ?, ?)";
        $stmt = $conn->prepare($sql);

        // Bind the parameters (string, string, timestamp)
        $stmt->bind_param("sss", $pto_reference, $pto_type, $timestamp);

        if ($stmt->execute()) {
            $message = "New  reference added successfully.";
        } else {
            $message = "Error: " . $stmt->error;
        }

        // Close the prepared statement
        $stmt->close();
    } else {
        $message = "Please fill in all fields.";
    }
}

// Handle the deletion of a reference
if (isset($_GET['delete'])) {
    $id = $_GET['delete'];

    // Prepare and execute the DELETE query
    $sql = "DELETE FROM necn_pto_reference WHERE pto_reference = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("s", $id);

    if ($stmt->execute()) {
        $message = "Reference deleted successfully.";
    } else {
        $message = "Error deleting reference: " . $stmt->error;
    }

    $stmt->close();
}

// Handle the update of a reference
if (isset($_POST['update_reference'])) {
    $new_pto_type = $_POST['pto_type'];
    $new_pto_reference = $_POST['pto_reference'];
    $old_pto_reference = $_POST['old_pto_reference'];

    // Prepare and execute the UPDATE query
    $sql = "UPDATE necn_pto_reference SET pto_type = ?, pto_reference = ? WHERE pto_reference = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("sss", $new_pto_type, $new_pto_reference, $old_pto_reference);

    if ($stmt->execute()) {
        $message = "Reference updated successfully.";
    } else {
        $message = "Error updating reference: " . $stmt->error;
    }

    $stmt->close();
}

// Fetch options from `necn_pto_type` table
$pto_types = [];
$sql = "SELECT pto_type FROM necn_pto_type"; // Only fetch `pto_type` since it's a string
$result = $conn->query($sql);
if ($result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $pto_types[] = $row['pto_type']; // Push each `pto_type` into the array
    }
}

// Pagination settings
$limit = 7; // Rows per page
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1; // Get current page or default to 1
$offset = ($page - 1) * $limit; // Calculate offset for SQL query

// Fetch data with pagination
$pto_references = [];
$sql = "SELECT pto_type, pto_reference FROM necn_pto_reference LIMIT $limit OFFSET $offset";
$result = $conn->query($sql);
if ($result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $pto_references[] = $row; // Store each row in the array
    }
}

// Count total records for pagination
$sql = "SELECT COUNT(*) as total FROM necn_pto_reference";
$result = $conn->query($sql);
$total_rows = $result->fetch_assoc()['total'];
$total_pages = ceil($total_rows / $limit); // Calculate total pages
?>

<?php include('include/dashboard-layout.php'); ?>
    <hr>
    <main>
        <section class="d-flex mt-3 mb-5" style="padding:100px">
            <div class="container-fluid">
                <div class="row justify-content-center">
                    <div class="col-lg-8">
                        <div>
                            <h4 class="text-center fw-bold">MANAGE</h4>
                        </div>
                        <div class="admin-content">
                            <!-- Form to add new reference -->
                            <form action="" method="POST">
                                <h5 class="pb-3 pt-3 fw-bold">Select Category</h5>
                                <select class="form-select" name="pto_type" id="selectOption" required>
                                    <option value="">-- Select Type --</option>
                                    <?php foreach ($pto_types as $type): ?>
                                        <option value="<?= htmlspecialchars($type) ?>"><?= htmlspecialchars($type) ?></option>
                                    <?php endforeach; ?>
                                </select>
                                <h5 class="pb-3 pt-3 fw-bold">ADD Reference</h5>
                                <input type="text" name="pto_reference" class="form-control"
                                    placeholder="Enter the type of reference" aria-label="Reference" required>
                                <button type="submit" name="add_reference" class="btn btn-primary mt-3">Save</button>
                            </form>
                            <!-- Display message -->
                            <?php if (!empty($message)): ?>
                                <div class="alert alert-info mt-3"><?= $message ?></div>
                            <?php endif; ?>

                            <!-- Table to display data -->
                            <h5 class="pb-3 pt-5 fw-bold">Existing References</h5>
                            <table class="table table-bordered">
                                <thead>
                                    <tr>
                                        <th scope="col">Type</th>
                                        <th scope="col">Reference</th>
                                        <th scope="col">Actions</th> <!-- Action buttons -->
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php if (!empty($pto_references)): ?>
                                        <?php foreach ($pto_references as $reference): ?>
                                            <tr>
                                                <td><?= htmlspecialchars($reference['pto_type']) ?></td>
                                                <td><?= htmlspecialchars($reference['pto_reference']) ?></td>
                                                <td>
                                                    <!-- Update button -->
                                                    <button type="button" class="btn btn-sm btn-warning" data-bs-toggle="modal" data-bs-target="#updateModal" data-id="<?= htmlspecialchars($reference['pto_reference']) ?>" data-type="<?= htmlspecialchars($reference['pto_type']) ?>" data-reference="<?= htmlspecialchars($reference['pto_reference']) ?>">Update</button>

                                                    <!-- Delete button -->
                                                    <a href="?delete=<?= urlencode($reference['pto_reference']) ?>" class="btn btn-sm btn-danger" onclick="return confirm('Are you sure you want to delete this reference?');">Delete</a>
                                                </td>
                                            </tr>
                                        <?php endforeach; ?>
                                    <?php else: ?>
                                        <tr>
                                            <td colspan="3" class="text-center">No data available.</td>
                                        </tr>
                                    <?php endif; ?>
                                </tbody>
                            </table>

                            <!-- Pagination Links -->
                            <nav>
                                <ul class="pagination justify-content-center">
                                    <?php for ($i = 1; $i <= $total_pages; $i++): ?>
                                        <li class="page-item <?= $i == $page ? 'active' : '' ?>">
                                            <a class="page-link" href="?page=<?= $i ?>"><?= $i ?></a>
                                        </li>
                                    <?php endfor; ?>
                                </ul>
                            </nav>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </main>

    <!-- Update Modal -->
    <div class="modal fade" id="updateModal" tabindex="-1" aria-labelledby="updateModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <form action="" method="POST">
                    <div class="modal-header">
                        <h5 class="modal-title" id="updateModalLabel">Update Reference</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <input type="hidden" name="old_pto_reference" id="old_pto_reference">
                        <div class="mb-3">
                            <label for="pto_type" class="form-label">Type</label>
                            <input type="text" name="pto_type" id="pto_type" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label for="pto_reference" class="form-label">Reference</label>
                            <input type="text" name="pto_reference" id="pto_reference" class="form-control" required>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                        <button type="submit" name="update_reference" class="btn btn-primary">Update</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <footer class="position-fixed bottom-0 start-0 end-0">  
        <div class="container">
            <div class="footer-text">
                &copy; 2025 Narayana Engineering College. All Rights Reserved
            </div>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous">
    </script>

    <script>
        // Populate the update modal with current data
        const updateButtons = document.querySelectorAll('[data-bs-target="#updateModal"]');
        updateButtons.forEach(button => {
            button.addEventListener('click', () => {
                document.getElementById('old_pto_reference').value = button.getAttribute('data-id');
                document.getElementById('pto_type').value = button.getAttribute('data-type');
                document.getElementById('pto_reference').value = button.getAttribute('data-reference');
            });
        });
    </script>
</body>

</html>

<?php
// Close the database connection
$conn->close();
?>
