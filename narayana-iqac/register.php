<?php
// Database connection
require 'db.php';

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
$departments = fetchDepartments();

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
$cells = fetchCells();
?>



<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Faculty Registration</title>
    <style>
       .choose-org-options {
            display: flex;
            gap: 10px;
            justify-content: space-between;
            width:100%;
       }
        
        .choose-org-options .form-check {
            display: flex !important;
            width:50%;
        }
        .register-container {
            background: #fff;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
            width: 700px;
            margin:0 auto;
        }
        .register-container h2 {
            margin-bottom: 20px;
            text-align: center;
        }
        .form-group {
            margin-bottom: 15px;
        }
        .form-group label {
            display: block;
            margin-bottom: 5px;
        }
         .form-group select {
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
        }
        .btn {
            width: 100%;
            padding: 10px;
            background-color: #5a67d8;
            color: #fff;
            border: none;
            border-radius: 5px;
            cursor: pointer;
        }
        .btn:hover {
            background-color: #434190;
        }
        .error {
            color: red;
            font-size: 14px;
        }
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
                
            </div>
        </div>
</header>
    <hr>
<div class="register-container">
        <h2>Faculty Registration</h2>
        
        <link href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css" rel="stylesheet">
        <?php
        // Add status field to the table if it doesn't exist
        $sql = "SHOW COLUMNS FROM faculty_registration LIKE 'status'";
        $result = $conn->query($sql);

        if ($result->num_rows == 0) {
            $sql = "ALTER TABLE faculty_registration ADD status ENUM('active', 'inactive') NOT NULL DEFAULT 'active'";
            if ($conn->query($sql) === FALSE) {
                die("Error adding status field: " . $conn->error);
            }
        }
    $errors = [];

    // Validation
    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        $bioid = $_POST["bioid"];
        $faculty_name = $_POST["faculty_name"];
        $designation = $_POST["designation"];
        $email = $_POST["email"];
        $phone = $_POST["phone"];
        $incharge = $_POST["incharge"];
        $password = $_POST["password"];
        $confirm_password = $_POST["confirm_password"];

        if (empty($bioid)) {
            $errors[] = "Bio ID is required.";
        }
        if (empty($faculty_name)) {
            $errors[] = "Faculty name is required.";
        }
        if (empty($designation)) {
            $errors[] = "Designation is required.";
        }
        if (empty($email) || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $errors[] = "Valid email is required.";
        }
        if (empty($phone) || !preg_match('/^[0-9]{10}$/', $phone)) {
            $errors[] = "Valid phone number is required (10 digits).";
        }
        if (empty($incharge)) {
            $errors[] = "Please specify the cell/committee.";
        }
        if (empty($password) || strlen($password) < 6) {
            $errors[] = "Password must be at least 6 characters.";
        }
        if ($password !== $confirm_password) {
            $errors[] = "Passwords do not match.";
        }

        // Check if bioid already exists
        $stmt = $conn->prepare("SELECT bioid FROM faculty_registration WHERE bioid = ?");
        $stmt->bind_param("s", $bioid);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows > 0) {
            $errors[] = "BioID already exists. Please use a different BioID.";
        } else {
            if (empty($errors)) {
                $bioid = $conn->real_escape_string($bioid);
                $faculty_name = $conn->real_escape_string($faculty_name);
                $department_id = $conn->real_escape_string($_POST["org-type"]);
                $designation = $conn->real_escape_string($designation);
                $email = $conn->real_escape_string($email);
                $phone = $conn->real_escape_string($phone);
                $incharge = $conn->real_escape_string($incharge);
                $hashed_password = password_hash($password, PASSWORD_DEFAULT);

                $sql = "INSERT INTO faculty_registration (bioid, faculty_name, department_id, designation, email, phone, incharge, password)
                        VALUES ('$bioid', '$faculty_name', '$department_id', '$designation', '$email', '$phone', '$incharge', '$hashed_password')";

if ($conn->query($sql) === TRUE) {
    echo "<p style='color: green;'>Registration successfully sent for approval!</p>";
    echo "<script>setTimeout(function(){ window.location.href = 'login.php'; }, 2000);</script>"; 
    exit();  
}
 else {
                    echo "<p class='error'>Error: " . $sql . "<br>" . $conn->error . "</p>";
                }
            }
        }

        foreach ($errors as $error) {
            echo "<p class='error'>$error</p>";
        }
    }
        
        
       
        ?>
        <form action="" method="POST" id="registrationForm">
            <div class="form-row">
                <div class="form-group col-md-6">
                    <label for="bioid">Bio ID</label>
                    <input type="text" class="form-control" id="bioid" name="bioid" value="<?= isset($bioid) ? $bioid : '' ?>">
                </div>
                <div class="form-group col-md-6">
                    <label for="faculty_name">Name of the Faculty</label>
                    <input type="text" class="form-control" id="faculty_name" name="faculty_name" value="<?= isset($faculty_name) ? $faculty_name : '' ?>">
                </div>
            </div>
            <div class="form-row">
                <div class="form-group col-md-6">
                    <div class="choose-org-options">
                                <div class="form-check">
                                    <input type="radio" name="org-option" id="department" class="form-check-input"
                                        value="department" required>
                                    <label class="form-check-label" for="department">Department</label>
                                </div>
                                <div class="form-check">
                                    <input type="radio" name="org-option" id="cell" class="form-check-input"
                                        value="cell" required>
                                    <label class="form-check-label" for="cell">Cell</label>
                                </div>
                    </div>
                    
                    <select name="org-type" id="org-type" class="form-control">
                       
                    </select>
                </div>
                <div class="form-group col-md-6">
                    <label for="designation">Designation</label>
                    <input type="text" class="form-control" id="designation" name="designation" value="<?= isset($designation) ? $designation : '' ?>">
                </div>
            </div>
            <div class="form-row">
                <div class="form-group col-md-6">
                    <label for="email">Email</label>
                    <input type="email" class="form-control" id="email" name="email" value="<?= isset($email) ? $email : '' ?>">
                </div>
                <div class="form-group col-md-6">
                    <label for="phone">Phone Number</label>
                    <input type="text" class="form-control" id="phone" name="phone" value="<?= isset($phone) ? $phone : '' ?>">
                </div>
            </div>
            <div class="form-row">
                <div class="form-group col-md-6">
                    <label for="incharge">Incharge for Cell/Committee</label>
                    <input type="text" class="form-control" id="incharge" name="incharge" value="<?= isset($incharge) ? $incharge : '' ?>">
                </div>
                <div class="form-group col-md-6">
                    <label for="password">Password</label>
                    <input type="password" class="form-control" id="password" name="password">
                </div>
            </div>
            <div class="form-row">
                <div class="form-group col-md-6">
                    <label for="confirm_password">Confirm Password</label>
                    <input type="password" class="form-control" id="confirm_password" name="confirm_password">
                </div>
            </div>
            <button type="submit" class="btn btn-primary btn-block">Register</button>
        </form>
        
    </div>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script>
    $(document).ready(function() {
        $('input[name="org-option"]').on('change', function() {
            var selectedOption = $(this).val();
            var options = '';

            if (selectedOption === 'department') {
                <?php foreach ($departments as $department): ?>
                options += '<option value="<?= $department['dept_id'] ?>"><?= htmlspecialchars($department['dept_name']) ?></option>';
                <?php endforeach; ?>
            } else if (selectedOption === 'cell') {
                <?php foreach ($cells as $cell): ?>
                options += '<option value="<?= $cell['cell_id'] ?>"><?= htmlspecialchars($cell['cell_name']) ?></option>';
                <?php endforeach; ?>
            }

            $('#org-type').html(options);
        });

        $('#bioid').on('input', function() {
            var bioid = $(this).val();
            var bioidPattern = /^406[0-9]{5,}$/;

            if (!bioidPattern.test(bioid)) {
                $('#bioid-error').remove();
                $('#bioid').after('<span id="bioid-error" style="color: red;">BioID must start with 406 and be at least 8 characters long.</span>');
                $('#org-option').prop('disabled', true);
            } else {
                $('#bioid-error').remove();
                $('#org-option').prop('disabled', false);
            }
        });

        $('#registrationForm').on('submit', function(event) {
            var email = $('#email').val();
            var bioid = $('#bioid').val();
            var emailPattern = /^[a-zA-Z0-9._-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,6}$/;
            var bioidPattern = /^406[0-9]{5,}$/;

            if (!emailPattern.test(email)) {
                alert('Please enter a valid email address.');
                event.preventDefault();
            }

            if (!bioidPattern.test(bioid)) {
                $('#bioid-error').remove();  // Remove any existing error message
                $('#bioid').after('<span id="bioid-error" style="color: red;">BioID must start with 406 and be at least 8 characters long.</span>');
                $('#org-option').prop('disabled', true);
                event.preventDefault();
            } else {
                $('#bioid-error').remove();
                $('#org-option').prop('disabled', false);
            }
        });
    });
</script>

</body>
</html>
