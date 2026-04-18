<?php
$host = "localhost";
$user = "root";
$pass = "";
$db = "campus_bookhub";

$conn = new mysqli($host, $user, $pass);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Select DB if it exists, otherwise setup.php will handle creation
try {
    $conn->select_db($db);
} catch (mysqli_sql_exception $e) {
    // Database does not exist yet, ignore the error and let setup.php handle it
}
?>
