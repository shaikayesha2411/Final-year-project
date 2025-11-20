<?php
// Database connection
session_start();
require 'db.php';

// Ensure the faculty is logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$faculty_id = $_SESSION['user_id']; // Get the logged-in faculty ID

// Function to fetch data for each type
if (isset($_GET['activity_id'])) {
    $activity_id = $_GET['activity_id'];

    // Fetch the activity name from the database
    $sql = "SELECT activity_name FROM activities WHERE activity_id = ? AND faculty_id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ii", $activity_id, $faculty_id); // Bind the activity_id and faculty_id
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        // Fetch the activity_name
        $row = $result->fetch_assoc();
        $activity_name = $row['activity_name'];
    } else {
        // Handle the case when no data is found
        $activity_name = "Unknown Activity";
    }
} else {
    $activity_name = "No Activity Selected";
}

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


   // Step 1: Insert into the 'institutional_activity' table first and get the institutional_id
$sql_institutional = "INSERT INTO institutional_activity (org_option, org_type, coordinator, title, type_1, type_2, type_3, level, from_date, to_date, resource_name, resource_affiliation, target_audience, estimated_audience, faculty_coordinators, certificate_required, details, username) 
VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";

$stmt_institutional = $conn->prepare($sql_institutional);
$stmt_institutional->bind_param('ssssssssssssssssss', $org_option, $org_type, $coordinator, $title, $type_1, $type_2, $type_3, $level, $from_date, $to_date, $resource_name, $resource_affiliation, $target_audience, $estimated_audience, $faculty_coordinators, $certificate_required, $details, $username);

// Execute the insertion into institutional_activity
if ($stmt_institutional->execute()) {
    // Get the auto-incremented institutional_id from the last insert (which is the 'id' in the institutional_activity table)
    $institutional_id = $conn->insert_id; // This is the auto-generated 'id' from institutional_activity table
} else {
    echo "Error inserting into institutional_activity: " . $stmt_institutional->error;
    exit();
}

// Step 2: Now insert into the 'activities' table, including the institutional_id (which references the 'id' from institutional_activity)
$activity_sql = "INSERT INTO activities (activity_name, status, activity_code, faculty_id, institutional_id) 
                 VALUES (?, 'pending', '', ?, ?)";

$activity_stmt = $conn->prepare($activity_sql);
$activity_stmt->bind_param("sii", $title, $faculty_id, $institutional_id); // Bind the title, faculty_id, and institutional_id

if ($activity_stmt->execute()) {
    $activity_id = $conn->insert_id; // Get the last inserted activity ID (in case you need it)
    echo "Data inserted successfully.";
} else {
    echo "Error inserting into activities: " . $activity_stmt->error;
}


   
}

// Fetch references for each type
$type_1_references = fetchPtoReferences('type-1');
$type_2_references = fetchPtoReferences('type-2');
$type_3_references = fetchPtoReferences('type-3');
$type_4_references = fetchPtoReferences('level');
$departments = fetchDepartments();
$cells = fetchCells();
?>


<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <link rel="stylesheet" href="assets/css/login.css">
    <style>
        .choose-org-options {
            display: flex;
            gap: 10px;
            justify-content: space-between;
            width: 100%;
        }

        .choose-org-options .form-check {

            width: 50%;
        }

        /* .form-group select {
            width: 100%;
            padding: 5px 10px;
            border: 1px solid #ddd;
            border-radius: 5px;
        }
        .form-group input{
            padding: 5px 10px;
            border: 1px solid #ddd;
            border-radius: 5px;
            margin-top: 7px;
        } */
    </style>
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
                        <a href="facultyDashboard.php" class="btn btn-primary">Back</a>
                    </div>
                   
                </div>
            </div>
        </div>
    </header>
    <hr>
    <section class="myform">
        <div class="container">
            <div class="row">
                <div class="col-12  text-center pt-5 pb-5">

                    <h1>Institutional Activity Management Form</h1>
                </div>
            </div>
            <form action="" method="POST">
              
                <div class="row ">
                    <div class="col-lg-6 pt-3 pb-3 pe-5 ps-5">
                        <div class="choose-org-options">
                            <input type="hidden" name="username"
                                value=" <?php echo isset($_SESSION['username']) ? $_SESSION['username'] : 'Guest'; ?>">
                            <div class="form-check">
                                <input type="radio" name="org-option" id="department" class="form-check-input"
                                    value="department" required>
                                <label class="form-check-label" for="department">Department</label>
                            </div>
                            <div class="form-check">
                                <input type="radio" name="org-option" id="cell" class="form-check-input" value="cell"
                                    required>
                                <label class="form-check-label" for="cell">Cell</label>
                            </div>
                        </div>

                        <select name="org-type" id="org-type" class="form-control">

                        </select>
                    </div>
                    <div class="col-lg-6 pt-3 pb-3 pe-5 ps-5">
                        <label for="coordinator" class="form-label">Name of the Coordinator</label>
                        <input type="text" class="form-control" id="coordinator" name="coordinator">
                    </div>


                </div>

                <div class="row">
                    <div class="col-lg-6 pt-3 pb-3 pe-5 ps-5">
                        <label for="title" class="form-label">Title of the Event</label>
                        <input type="text" class="form-control" id="title" name="title" value="" placeholder="Enter Activity Name">

                    </div>
                    <div class="col-lg-6 pt-3 pb-3 pe-5 ps-5">
                        <label for="type-1" class="form-label">Type-1</label>
                        <select name="type-1" id="type-1" class="form-select">
                            <?php foreach ($type_1_references as $pto_reference): ?>
                            <option value="<?= $pto_reference ?>">
                                <?= $pto_reference ?>
                            </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                </div>
                <div class="row  ">
                    <div class="col-lg-6 pt-3 pb-3 pe-5 ps-5">
                        <label for="type-2" class="form-label">Type-2</label>

                        <select name="type-2" id="type-2" class="form-select">
                            <?php foreach ($type_2_references as $pto_reference): ?>
                            <option value="<?= $pto_reference ?>">
                                <?= $pto_reference ?>
                            </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="col-lg-6 pt-3 pb-3 pe-5 ps-5">
                        <label for="type-3" class="form-label">Type-3</label>
                        <select name="type-3" id="type-3" class="form-select">
                            <?php foreach ($type_3_references as $pto_reference): ?>
                            <option value="<?= $pto_reference ?>">
                                <?= $pto_reference ?>
                            </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                </div>
                <div class="row ">
                    <div class="col-lg-6 pt-3 pb-3 pe-5 ps-5">
                        <label for="level" class="form-label">Level</label>
                        <select name="level" id="level" class="form-select">
                            <?php foreach ($type_4_references as $pto_reference): ?>
                            <option value="<?= $pto_reference ?>">
                                <?= $pto_reference ?>
                            </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="col-lg-6 pt-3 pb-3 pe-5 ps-5">
                        <label for="" class="form-label">Date of Event</label>
                        <div class="box">
                            <div><label for="from" class="form-label">From</label>
                                <input type="date" name="from" id="from" class="b-calender">
                            </div>
                            <div>
                                <label for="to" class="form-label">To</label>
                                <input type="date" name="to" id="to" class="b-calender">
                            </div>

                        </div>


                    </div>
                </div>
                <div class="row ">

                    <div class="col-lg-6 pt-4 pb-3 pe-5 ps-5">

                        <label for="resource" class="form-label">Resource Person</label>
                        <label for="" class="form-label"> Name</label>
                        <input type="text" class="form-control" id="resource_name" name="resource_name">
                        <label for="" class="form-label pt-5"> Affiliation</label>
                        <input type="text" class="form-control" id="resource_affiliation" name="resource_affiliation">


                    </div>
                    <div class="col-lg-6 pt-3 pb-3 pe-5 ps-5">
                        <label for="target" class="form-label">Targeted Audience</label>
                        <div class="form-check">
                            <label for="" class="form-check-label">I year</label>
                            <input type="radio" value="1st year" name="year" class="form-check-input">
                        </div>
                        <div class="form-check">
                            <label for="" class="form-check-label">II year</label>
                            <input type="radio" value="2nd year" name="year" class="form-check-input">
                        </div>
                        <div class="form-check">
                            <label for="" class="form-check-label">III year</label>
                            <input type="radio" value="3rd year" name="year" class="form-check-input">
                        </div>
                        <div class="form-check">
                            <label for="" class="form-check-label">IV year</label>
                            <input type="radio" value="4th year" name="year" class="form-check-input">
                        </div>
                        <div class="form-check">
                            <label for="" class="form-check-label">All B-tech</label>
                            <input type="radio" value="allBtech" name="year" class="form-check-input">
                        </div>
                        <div class="form-check">
                            <label for="" class="form-check-label">All Graduates</label>
                            <input type="radio" value="allGraduates" name="year" class="form-check-input">
                        </div>
                    </div>
                </div>
                <div class="row ">

                    <div class="col-lg-6 pt-3 pb-3 pe-5 ps-5">
                        <label for="title" class="form-label">Exstimated Audience</label>
                        <input type="text" class="form-control" id="audience" name="audience">

                    </div>
                    <div class="col-lg-6 pt-3 pb-3 pe-5 ps-5">
                        <label for="title" class="form-label">Faculty Cordinators</label>
                        <input type="text" class="form-control" id="coordinators" name="coordinators">

                    </div>

                </div>
                <div class="row">
                    <div class="col-lg-6 pt-3 pb-3 pe-5 ps-5">
                        <label for="" class="form-label">Is Certificate Generation Required</label>
                        <div class="form-check">
                            <label for="yes" class="form-check-label">Yes</label>
                            <input type="radio" value="yes" name="certificate" class="form-check-input" id="yes">
                        </div>
                        <div class="form-check">
                            <label for="no" class="form-check-label">No</label>
                            <input type="radio" value="no" name="certificate" class="form-check-input" id="no">
                        </div>
                    </div>
                    <div class="col-lg-6 pt-3 pb-3 pe-5 ps-5">
                        <label for="details" class="for-label">If Any Details</label>
                        <textarea name="details" id="details" class="form-control"></textarea>

                    </div>
                </div>
                <div class="row mt-4">
                    <div class="col-lg-12 text-center">
                        <button class="btn btn-custom" type="submit">Submit Iqac</button>
                    </div>
                </div>

            </form>
        </div>


    </section>
    <footer class="">
        <div class="container">
            <div class="footer-text">
                &copy; 2024 Narayana Engineering College. All Rights Reserved
            </div>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous">
        </script>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script>
        $(document).ready(function () {
            $('input[name="org-option"]').on('change', function () {
                var selectedOption = $(this).val();
                var options = '';

                if (selectedOption === 'department') {
                    <?php foreach($departments as $department): ?>
                    options += '<option value="<?= $department['dept_name'] ?>"><?= htmlspecialchars($department['dept_name']) ?></option>';
                    <?php endforeach; ?>
                } else if (selectedOption === 'cell') {
                    <?php foreach($cells as $cell): ?>
                    options += '<option value="<?= $cell['cell_name'] ?>"><?= htmlspecialchars($cell['cell_name']) ?></option>';
                    <?php endforeach; ?>
                }

                $('#org-type').html(options);
            });
        });
    </script>
</body>

</html>