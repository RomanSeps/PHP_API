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

$data = json_decode(file_get_contents("php://input"), true);

$name = $data["fname"];
$lname = $data["lname"];
$email = $data["email"];

$password_hash = password_hash($data["password"], PASSWORD_DEFAULT);

$stmt = $conn->prepare("INSERT INTO user (FirstName, LastName, email, Password_hash) VALUES (?, ?, ?, ?)");
$stmt->bind_param("ssss", $name, $lname, $email, $password_hash);

if ($stmt->execute()) {
    echo "User created!";
} else {
    echo "Error creating user";
}

?>