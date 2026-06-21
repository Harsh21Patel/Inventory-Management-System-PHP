<?php
$host = "localhost";
$user = "root";
$db_password = '';
$db_name = "inventorymanagement";

$con = mysqli_connect($host, $user, $db_password, $db_name);
if (mysqli_connect_errno()) {
    die("Failed to connect with MySQL: " . mysqli_connect_error());
}

$email = $_POST['email'] ?? '';
$password = $_POST['password'] ?? '';

// Security fix (CWE-89): use a parameterized query instead of concatenating
// user input into the SQL string, which allowed SQL injection / auth bypass.
$stmt = $con->prepare("SELECT id FROM user WHERE email = ? AND password = ?");
$stmt->bind_param("ss", $email, $password);
$stmt->execute();
$stmt->store_result();
$count = $stmt->num_rows;

if ($count === 1) {
    require("./table.php");
} else {
    echo "<h1> Login Failed.</h1>";
}
?>
