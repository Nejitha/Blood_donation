<?php
$servername = "localhost";
$username = "root";
$password = "";
$database = "blood_db";

// Connect to MySQL
$conn = mysqli_connect($servername, $username, $password, $database);

if(!$conn){
  die("Connection failed: " . mysqli_connect_error());
}
?>