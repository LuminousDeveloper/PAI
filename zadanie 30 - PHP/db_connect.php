<?php
$host = "localhost";
$user = "root";
$password = "";
$database = "schronisko";

$conn = new mysqli($host, $user, $password, $database);

if(!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}
?>
