
<?php
$host = "localhost";
$username = "root";
$password = "";
$database = "lab14_db";

$conn = new mysqli(
    $host,
    $username,
    $password,
    $database
);

if ($conn->connect_error) {
    die("Database connection failed.");
}

echo "Database connected successfully!";
?>
