<?php
require '../db.php'; // Include database connection

// Generate a hashed password
$hashed_password = password_hash("password", PASSWORD_DEFAULT);

$user_name = 'principal';
$user_role = 'principal';

// Debugging: Check values before inserting
echo "Username: $user_name<br>";
echo "Hashed Password: $hashed_password<br>";
echo "User Role: $user_role<br>";

// Prepare the SQL query
$stmt = $conn->prepare("INSERT INTO necn_user (user_name, user_pass, user_role) VALUES (?, ?, ?)");

// Check if prepare() failed
if (!$stmt) {
    die("Prepare failed: " . $conn->error);
}

$stmt->bind_param("sss", $user_name, $hashed_password, $user_role);

// Execute the query
if ($stmt->execute()) {
    echo "Principal user inserted successfully!";
} else {
    echo "Error: " . $stmt->error;
}

// Debugging: Fetch the latest row to check the stored values
$result = $conn->query("SELECT * FROM necn_user WHERE user_name = 'principal'");
$row = $result->fetch_assoc();
echo "<pre>";
print_r($row);
echo "</pre>";

// Close the connection
$stmt->close();
$conn->close();

?>
