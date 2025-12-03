<?php
// src/connection.php
$servername = "25RP20388-db";
$username = "root";
$password = "root";
$dbname = "25RP20388_shareride_db";

$conn = new mysqli($servername, $username, $password, $dbname);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>
