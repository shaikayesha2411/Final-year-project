<?php
session_start();
require 'db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username']);
    $new_password = trim($_POST['new_password']);
    $confirm_password = trim($_POST['confirm_password']);
    $user_role = trim($_POST['user_role']);

    if ($new_password !== $confirm_password) {
        $error = "Passwords do not match!";
    } else {
        if ($user_role === 'faculty') {
            $stmt = $conn->prepare("SELECT password, status FROM faculty_registration WHERE bioid = ?");
            $stmt->bind_param("s", $username);
        } elseif ($user_role === 'admin' || $user_role === 'principal') {
            $stmt = $conn->prepare("SELECT user_pass FROM necn_user WHERE user_name = ? AND user_role = ?");
            $stmt->bind_param("ss", $username, $user_role);
        } else {
            $error = "Invalid role selected!";
        }

        if (!isset($error)) {
            $stmt->execute();
            $result = $stmt->get_result();
            $user = $result->fetch_assoc();

            if (!$user) {
                $error = "User not found!";
            } elseif ($user_role === 'faculty' && $user['status'] !== 'active') {
                $error = "Your account is not active. Please contact the administrator.";
            } else {
                $hashed_password = password_hash($new_password, PASSWORD_BCRYPT);
                
                if ($user_role === 'faculty') {
                    $update_stmt = $conn->prepare("UPDATE faculty_registration SET password = ? WHERE bioid = ?");
                    $update_stmt->bind_param("ss", $hashed_password, $username);
                } else {
                    $update_stmt = $conn->prepare("UPDATE necn_user SET user_pass = ? WHERE user_name = ? AND user_role = ?");
                    $update_stmt->bind_param("sss", $hashed_password, $username, $user_role);
                }

                if ($update_stmt->execute()) {
                    session_destroy();
                    header("Location: login.php?");
                    exit;
                } else {
                    $error = "Failed to reset password.";
                }
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Forgot Password</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background-color: #f8f9fa;
        }
        .reset-container {
            background: #fff;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
            max-width: 500px;
            margin: 50px auto;
        }
        .reset-container h2 {
            text-align: center;
            margin-bottom: 20px;
        }
        .form-group {
            margin-bottom: 15px;
        }
        .form-group label {
            display: block;
            font-weight: bold;
            margin-bottom: 5px;
        }
        .form-group input, .form-group select {
            width: 100%;
            padding: 8px 10px;
            border: 1px solid #ddd;
            border-radius: 5px;
        }
        .btn-submit {
            width: 100%;
            padding: 10px;
            background-color: #5a67d8;
            color: #fff;
            border: none;
            border-radius: 5px;
            cursor: pointer;
        }
        .btn-submit:hover {
            background-color: #434190;
        }
        .error {
            color: red;
            font-size: 14px;
            text-align: center;
            margin-top: 10px;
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

<div class="reset-container">
    <h2>Reset Your Password</h2>
    <form method="POST">
    <div class="form-group">
            <label>Select Role</label>
            <select name="user_role" class="form-control" required>
            <option value="admin">Admin</option>
            <option value="principal">Principal</option>
                <option value="faculty">Faculty</option>
              
            </select>
        </div>




        <div class="form-group">
            <label>Username</label>
            <input type="text" name="username" class="form-control" required>
        </div>

       

        <div class="form-group">
            <label>New Password</label>
            <input type="password" name="new_password" class="form-control" required>
        </div>

        <div class="form-group">
            <label>Confirm Password</label>
            <input type="password" name="confirm_password" class="form-control" required>
        </div>

        <button type="submit" class="btn-submit">Reset Password</button>
    </form>

    <?php if (isset($error)): ?>
        <div class="error"><?php echo $error; ?></div>
    <?php endif; ?>
</div>

</body>
</html>
