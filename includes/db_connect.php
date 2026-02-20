<?php
$host = 'localhost';
$port = 3307; // your custom MySQL port
$user = 'root';
$password = '';
$dbname = 'college_cms'; // or 'college_cms' if you renamed it

$conn = new mysqli($host, $user, $password, $dbname, $port);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>