<?php
require '../db.php'; // Database connection

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['bioid']) && isset($_POST['action'])) {
    $bioid = $_POST['bioid'];
    $action = $_POST['action'];
    
    // Set status based on action
    $newStatus = ($action === 'activate') ? 1 : 0;
    
    // Update status
    $updateSql = "UPDATE faculty_registration SET status = ? WHERE bioid = ?";
    $updateStmt = $conn->prepare($updateSql);
    $updateStmt->bind_param('is', $newStatus, $bioid);
    
    if ($updateStmt->execute()) {
        echo 'success';
    } else {
        echo 'error';
    }
    exit;
}

function fetchFaculty() {
    global $conn;
    $sql = "SELECT *, CASE WHEN status = 1 THEN 'Active' ELSE 'Inactive' END AS status_text FROM faculty_registration";
    $result = $conn->query($sql);
    
    if ($result === false) {
        die("Query failed: " . $conn->error);
    }

    $faculty = [];
    if ($result->num_rows > 0) {
        while ($row = $result->fetch_assoc()) {
            $faculty[] = $row;
        }
    }
    
    return $faculty;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Faculty Members</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
</head>
<body>
    <?php include('include/dashboard-layout.php'); ?>
    <main>
    <?php
    $faculty = fetchFaculty();
    $search = isset($_GET['search']) ? $_GET['search'] : '';
    $page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
    $perPage = 10;
    $start = ($page - 1) * $perPage;

    $filteredFaculty = array_filter($faculty, function($member) use ($search) {
        return stripos($member['bioid'], $search) !== false;
    });

    $total = count($filteredFaculty);
    $facultyPage = array_slice($filteredFaculty, $start, $perPage);
    $totalPages = ceil($total / $perPage);
    ?>

    <div class="container mt-5 pt-5">
        <h3 class="d-flex justify-content-center mt-3 mb-5">Faculty Members</h3>
        <table class="table table-bordered">
    <thead>
        <tr>
            <th>Bio ID</th>
            <th>Faculty Name</th>
            <th>Department</th>
            <th>Designation</th>
            <th>Email</th>
            <th>Phone</th>
            <th>Incharge</th>
            <th>Status</th>
            <th>Actions</th>
        </tr>
    </thead>
    <tbody>
        <?php if (empty($facultyPage)): ?>
            <tr>
                <td colspan="9" class="text-center">No faculty found</td>
            </tr>
        <?php else: ?>
            <?php foreach ($facultyPage as $member): ?>
                <tr>
                    <td><?php echo htmlspecialchars($member['bioid']); ?></td>
                    <td><?php echo htmlspecialchars($member['faculty_name']); ?></td>
                    <td><?php echo htmlspecialchars($member['department_id']); ?></td>
                    <td><?php echo htmlspecialchars($member['designation']); ?></td>
                    <td><?php echo htmlspecialchars($member['email']); ?></td>
                    <td><?php echo htmlspecialchars($member['phone']); ?></td>
                    <td><?php echo htmlspecialchars($member['incharge']); ?></td>
                    <td><?php echo htmlspecialchars($member['status_text']); ?></td>
                    <td>
                        <button class="btn btn-sm btn-success status-change" data-id="<?php echo htmlspecialchars($member['bioid']); ?>" data-action="activate">Activate</button>
                        <button class="btn btn-sm btn-danger status-change" data-id="<?php echo htmlspecialchars($member['bioid']); ?>" data-action="deactivate">Deactivate</button>
                    </td>
                </tr>
            <?php endforeach; ?>
        <?php endif; ?>
    </tbody>
</table>
        <nav>
            <ul class="pagination">
                <?php for ($i = 1; $i <= $totalPages; $i++): ?>
                    <li class="page-item <?php if ($i == $page) echo 'active'; ?>">
                        <a class="page-link" href="?search=<?php echo urlencode($search); ?>&page=<?php echo $i; ?>"><?php echo $i; ?></a>
                    </li>
                <?php endfor; ?>
            </ul>
        </nav>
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
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script>
        $(document).ready(function() {
    $('.status-change').click(function() {
        var button = $(this);
        var bioid = button.data('id');
        var action = button.data('action');
        $.ajax({
            url: 'faculty-details.php',
            type: 'POST',
            data: { bioid: bioid, action: action },
            success: function(response) {
                if (response === 'success') {
                    alert('Status updated successfully');
                    location.reload(); // Reload the page to reflect changes
                } else {
                    alert('Failed to update status');
                }
            }
        });
    });
});
    </script>
</body>
</html>
