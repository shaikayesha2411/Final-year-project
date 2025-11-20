<?php
// Database connection
session_start();
require 'db.php';

// Function to fetch data for each type
function fetchPtoReferences($type) {
    global $conn;
    $sql = "SELECT pto_reference FROM necn_pto_reference WHERE pto_type = '$type'";
    $result = $conn->query($sql);
    if ($result === false) {
        die("Query failed: " . $conn->error);
    }

    $pto_references = [];
    if ($result->num_rows > 0) {
        while ($row = $result->fetch_assoc()) {
            $pto_references[] = $row['pto_reference'];
        }
    } else {
        echo "No data found for type: $type";
    }
    return $pto_references;
}

function fetchDepartments() {
    global $conn;
    $sql = "SELECT dept_id, dept_name FROM necn_dept";
    $result = $conn->query($sql);
    
    if ($result === false) {
        die("Query failed: " . $conn->error);
    }

    $departments = [];
    if ($result->num_rows > 0) {
        while ($row = $result->fetch_assoc()) {
            $departments[] = $row;
        }
    }

    return $departments;
}

function fetchCells() {
    global $conn;
    $sql = "SELECT cell_id, cell_name FROM necn_cell";
    $result = $conn->query($sql);
    
    if ($result === false) {
        die("Query failed: " . $conn->error);
    }

    $cells = [];
    if ($result->num_rows > 0) {
        while ($row = $result->fetch_assoc()) {
            $cells[] = $row;
        }
    }

    return $cells;
}

// Fetch references for each type
$type_1_references = fetchPtoReferences('type-1');
$type_2_references = fetchPtoReferences('type-2');
$type_3_references = fetchPtoReferences('type-3');
$type_4_references = fetchPtoReferences('level');
$departments = fetchDepartments();
$cells = fetchCells();

// Insert data into the database when form is submitted
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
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
    $username = $_POST['username'];

    $sql = "INSERT INTO institutional_activity (org_option, org_type, coordinator, title, type_1, type_2, type_3, level, from_date, to_date, resource_name, resource_affiliation, target_audience, estimated_audience, faculty_coordinators, certificate_required, details, username) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param('ssssssssssssssssss', $org_option, $org_type, $coordinator, $title, $type_1, $type_2, $type_3, $level, $from_date, $to_date, $resource_name, $resource_affiliation, $target_audience, $estimated_audience, $faculty_coordinators, $certificate_required, $details, $username);

    if ($stmt->execute()) {
        echo "Data inserted successfully.";
    } else {
        echo "Error: " . $stmt->error;
    }
}

// Fetch the most recent submission for display in the table
$fetchSql = "SELECT * FROM institutional_activity ORDER BY id DESC LIMIT 1";  // Adjust according to your primary key
$fetchResult = $conn->query($fetchSql);
$submittedData = $fetchResult->fetch_assoc();
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <link rel="stylesheet" href="assets/css/login.css">
</head>

<body>
<header>
        <div class="container-fluid">
            <div class="row">
                <div class="col-lg-4">
                    <div class="image">
                        <img src="assets/img/images.png" alt="">
                    </div>
                </div>
                <div class="col-lg-6">
                    <div class="image pt-4">
                        <img src="assets/img/logos.png" alt="" class="img-fluid">
                    </div>

                </div>
                <div class="col-lg-2">
                    <div class="button mt-4 ">
                        <a href="logout.php" class="btn btn-danger">Logout</a>
                    </div>

                </div>
            </div>
        </div>
    </header>
    <hr>
    <section class="myform">
        <div class="container">
            <h1>Institutional Activity Management Form</h1>
            <form action="" method="POST">
                <!-- Existing form fields go here -->
                
                <!-- After the form, add a table to show the submitted data -->
                <?php if (isset($submittedData)): ?>
                    <h3>Data is send to admin for approval</h3>
                    <table class="table table-bordered">
                        <thead>
                            <tr>
                                <th>Organization Option</th>
                                <th>Organization Type</th>
                                <th>Coordinator</th>
                                <th>Title</th>
                                <th>Type-1</th>
                                <th>Type-2</th>
                                <th>Type-3</th>
                                <th>Level</th>
                                <th>From Date</th>
                                <th>To Date</th>
                                <th>Resource Name</th>
                                <th>Resource Affiliation</th>
                                <th>Target Audience</th>
                                <th>Estimated Audience</th>
                                <th>Faculty Coordinators</th>
                                <th>Certificate Required</th>
                                <th>Details</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td><?= htmlspecialchars($submittedData['org_option']) ?></td>
                                <td><?= htmlspecialchars($submittedData['org_type']) ?></td>
                                <td><?= htmlspecialchars($submittedData['coordinator']) ?></td>
                                <td><?= htmlspecialchars($submittedData['title']) ?></td>
                                <td><?= htmlspecialchars($submittedData['type_1']) ?></td>
                                <td><?= htmlspecialchars($submittedData['type_2']) ?></td>
                                <td><?= htmlspecialchars($submittedData['type_3']) ?></td>
                                <td><?= htmlspecialchars($submittedData['level']) ?></td>
                                <td><?= htmlspecialchars($submittedData['from_date']) ?></td>
                                <td><?= htmlspecialchars($submittedData['to_date']) ?></td>
                                <td><?= htmlspecialchars($submittedData['resource_name']) ?></td>
                                <td><?= htmlspecialchars($submittedData['resource_affiliation']) ?></td>
                                <td><?= htmlspecialchars($submittedData['target_audience']) ?></td>
                                <td><?= htmlspecialchars($submittedData['estimated_audience']) ?></td>
                                <td><?= htmlspecialchars($submittedData['faculty_coordinators']) ?></td>
                                <td><?= htmlspecialchars($submittedData['certificate_required']) ?></td>
                                <td><?= htmlspecialchars($submittedData['details']) ?></td>
                            </tr>
                        </tbody>
                    </table>
                <?php endif; ?>
            </form>
        </div>
    </section>
    <footer class="fixed-bottom">
        <div class="container">
            <div class="footer-text">
                &copy; 2024 Narayana Engineering College. All Rights Reserved
            </div>
        </div>
    </footer>
</body>

</html>
