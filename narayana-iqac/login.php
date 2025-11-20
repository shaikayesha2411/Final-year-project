<?php
session_start();
require 'db.php';

function getUserIP() {
    if (!empty($_SERVER['HTTP_CLIENT_IP'])) {
        return $_SERVER['HTTP_CLIENT_IP'];
    } elseif (!empty($_SERVER['HTTP_X_FORWARDED_FOR'])) {
        return $_SERVER['HTTP_X_FORWARDED_FOR'];
    } else {
        return $_SERVER['REMOTE_ADDR'];
    }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username']);
    $password = trim($_POST['password']);
    $loginOption = trim($_POST['login-option']); // Get the selected radio button value
    $ip_address = getUserIP();

    // Choose correct table based on role
    if ($loginOption === 'faculty') {
        $stmt = $conn->prepare("SELECT id AS user_id, bioid AS user_name, password AS user_pass, status FROM faculty_registration WHERE bioid = ?");
    } elseif ($loginOption === 'principal') {
        $stmt = $conn->prepare("SELECT user_id, user_name, user_pass, user_role FROM necn_user WHERE user_name = ? AND user_role = 'principal'");
    } elseif ($loginOption === 'admin') {
        $stmt = $conn->prepare("SELECT user_id, user_name, user_pass, user_role FROM necn_user WHERE user_name = ? AND user_role = 'admin'");
    } else {
        $error = "Invalid login option selected.";
        header("Location: login.php");
        exit;
    }

    $stmt->bind_param("s", $username);
    $stmt->execute();
    $result = $stmt->get_result();
    $user = $result->fetch_assoc();

    if ($user && password_verify($password, $user['user_pass'])) {
        // Check for faculty status
        if ($loginOption === 'faculty' && $user['status'] !== 'active') {
            $error = "You are not authorized.";
        } else {
            // Set session variables based on role
            $_SESSION['user_id'] = $user['user_id'];
            $_SESSION['username'] = $user['user_name'];
            $_SESSION['is_admin'] = $loginOption;

            if ($loginOption === 'faculty') {
                header("Location: facultyDashboard.php");
            } elseif ($loginOption === 'principal') {
                header("Location: principalDashboard.php");
            } elseif ($loginOption === 'admin') {
                header("Location: admin/admindashboard.php");
            }
            exit;
        }
    } else {
        $error = "Invalid username or password.";
    }
}
?>



<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/login.css">
    <style>
        .login-options {
    display: flex; 
    gap: 20px; 
    align-items: center; 
    padding:10px 0px 30px 0px;
}

.form-check {
    display: flex; 
    align-items: center;
}

.form-check-label {
    margin-left: 8px; 
}
    </style>
</head>

<body>
    <div class="container-fluid">
        <div class="row">
            <div class="col-md-6 login-left">
                <div class="login-bg">
                    <p>Connect Anytime, Anywhere - The World at Your Fingertips</p>
                </div>
            </div>
            <div class="col-md-6">
                <div class="login-right">
                    <div class="logo">
                        <img src="assets/img/images.png" class="img-fluid">
                    </div>
                    <div class="login-header">
                        <h6>Sign In</h6>
                        <p>Login to access your account.</p>
                    </div>
                    <div class="login-form">
                        <form class="needs-validation" method="POST">
                            <!-- Login Option -->
                            <div class="login-options">
                                <div class="form-check">
                                    <input type="radio" name="login-option" id="faculty" class="form-check-input"
                                        value="faculty" required>
                                    <label class="form-check-label" for="faculty">Faculty</label>
                                </div>
                                <div class="form-check">
                                    <input type="radio" name="login-option" id="admin" class="form-check-input"
                                        value="admin" required>
                                    <label class="form-check-label" for="admin">Admin</label>
                                </div>
                                <div class="form-check">
                                    <input type="radio" name="login-option" id="principal" class="form-check-input" value="principal" required>
                                    <label class="form-check-label" for="principal">Principal</label>
                                </div>
                             
                               
                            </div>

                            <!-- Username -->
                            <div class="mb-3">
                                <input type="text" placeholder="Username" id="username" name="username"
                                    class="form-control" required>
                                <div class="invalid-feedback">Please enter a valid username.</div>
                            </div>
                            <!-- Password -->
                            <div class="mb-3">
                                <input type="password" placeholder="Password" id="password" name="password"
                                    class="form-control" required>
                                <div class="invalid-feedback">Please enter a valid password.</div>
                            </div>
                            <!-- Submit Button -->
                            <div class="mb-3">
                                <button class="btn btn-black" type="submit">Sign In</button>
                            </div>
                            <div class="mb-3">
                            <div class="mb-3">
                            <a href="forgot_password.php" class="text-primary">Forgot Password?</a>
                            </div>


                               If not a member, Please <a href="register.php" class="">Register here</a>.
                            </div>
                            <!-- Error Message -->
                            <?php if (isset($error)): ?>
                            <div class="alert alert-danger">
                                <?php echo $error; ?>
                            </div>
                            <?php endif; ?>
                        </form>
                    </div>
                    <div class="login-footer">
                        <p>© 2025. All Rights Reserved. Narayana Engineering College</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        (function () {
            'use strict';
            var forms = document.querySelectorAll('.needs-validation');
            Array.prototype.slice.call(forms).forEach(function (form) {
                form.addEventListener('submit', function (event) {
                    if (!form.checkValidity()) {
                        event.preventDefault();
                        event.stopPropagation();
                    }
                    form.classList.add('was-validated');
                }, false);
            });
        })();
    </script>
</body>

</html>