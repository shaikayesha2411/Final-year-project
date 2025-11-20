<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
$(document).ready(function(){
  // Live search functionality
  $("#myInput").on("keyup", function() {
    var value = $(this).val().toLowerCase();
    $("#myTable tr").filter(function() {
      $(this).toggle($(this).text().toLowerCase().indexOf(value) > -1)
    });
  });
});
</script>

<?php
session_start();

// Check if the user is logged in as principal
if (!isset($_SESSION['user_id']) || $_SESSION['is_admin'] !== 'principal') {
    header("Location: login.php"); // Redirect to login if not authenticated
    exit;
}

require 'db.php'; // Include your database connection file

// Function to normalize strings (removes special characters, spaces, hyphens, etc.)
function normalizeString($str) {
    // Remove spaces, hyphens, and convert to lowercase
    return preg_replace('/[^a-zA-Z0-9]/', '', strtolower($str)); // Converts to lowercase and removes non-alphanumeric characters
}

// Get the search term from the user
$search = isset($_POST['search']) ? $_POST['search'] : '';

// Normalize the search term
$normalizedSearch = normalizeString($search);

// Prepare the SQL query to fetch approved activities
$activity_stmt = $conn->prepare("SELECT a.activity_id, a.activity_name, a.activity_code, ia.id AS institutional_id 
                                FROM activities a 
                                LEFT JOIN institutional_activity ia ON a.activity_name = ia.title 
                                WHERE (LOWER(REPLACE(a.activity_name, '-', '')) LIKE ? 
                                       OR LOWER(REPLACE(a.activity_code, '-', '')) LIKE ?) 
                                  AND a.status = 'Approved' 
                                ORDER BY a.activity_id DESC");

// Bind normalized search term with wildcards
$searchTerm = "%" . $normalizedSearch . "%";
$activity_stmt->bind_param("ss", $searchTerm, $searchTerm);
$activity_stmt->execute();
$activities = $activity_stmt->get_result();

// Initialize counter for sequential IDs
$counter = 1;
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Principal Dashboard</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background-color: #f8f9fa;
        }
        .container {
            margin-top: 50px;
        }
    </style>
</head>
<body>

<header>
    <div class="container-fluid">
        <div class="row">
            <div class="col-lg-4">
                <img src="assets/img/images.png" alt="" class="img-fluid">
            </div>
            <div class="col-lg-6 pt-4">
                <img src="assets/img/logos.png" alt="" class="img-fluid">
            </div>
            <div class="col-lg-2 mt-4">
                <a href="logout.php" class="btn btn-danger">Logout</a>
            </div>
        </div>
    </div>
</header>
<hr>

<div class="container">
    <h2 class="text-center mb-4">Approved Activities</h2>

    <!-- Search Form (visible to search initially) -->
    <form method="POST" class="mb-4">
        <div class="input-group">
            <input type="text" name="search" id="myInput" class="form-control" placeholder="Search by Activity Name or Code" value="<?= htmlspecialchars($search) ?>">
            <button type="submit" class="btn btn-primary">Search</button>
        </div>
    </form>

    <!-- Activity Table -->
    <div class="table-responsive">
        <table class="table table-bordered table-hover" id="myTable">
            <thead class="table-dark">
                <tr>
                    <th>Activity ID</th>
                    <th>Activity Name</th>
                    <th>Activity Code</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                <?php if ($activities->num_rows > 0): ?>
                    <?php while ($row = $activities->fetch_assoc()): ?>
                        <tr>
                            <!-- Display the counter value and increment it for each row -->
                            <td><?= $counter++ ?></td>
                            <td><?= htmlspecialchars($row['activity_name']) ?></td>
                            <td><?= htmlspecialchars($row['activity_code']) ?></td>
                            <td>
                                <!-- View Button -->
                                <form action="view-activity.php" method="POST" style="display:inline;">
                                    <input type="hidden" name="activity_id" value="<?= $row['activity_id'] ?>">
                                    <input type="hidden" name="institutional_id" value="<?= $row['institutional_id'] ?>"> <!-- Hidden institutional_id -->
                                    <button type="submit" class="btn btn-info btn-sm">View</button>
                                </form>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="4" class="text-center">No activities found.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
