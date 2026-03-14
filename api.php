<?php 
$servername = "localhost";
$username = "root";
$password = "";
$db = "mydb";

$conn = new mysqli($servername, $username, $password, $db);

if($conn->connect_error){
    die("Connection failed: " . $conn->connect_error);
}else{
    echo("Hello from API!");
    echo "<br>";
    echo("Connection was successful.");
}