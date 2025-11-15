<?php
$servername = "sql100.infinityfree.com"; // <-- Replace with your real host
$username   = "if0_40424795";           // <-- Replace
$password   = "poFcJSsNEh";
$database   = "if0_40424795_usersace";

$conn = new mysqli($servername, $username, $password, $database);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>