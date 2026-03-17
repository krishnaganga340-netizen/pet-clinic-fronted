<?php

$servername = "localhost";
$username = "root";
$password = "";
$dbname = "pet-clinic-fronted";

$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$petname = $_POST['petname'];
$pettype = $_POST['pettype'];
$petage = $_POST['petage'];
$ownername = $_POST['ownername'];

$sql = "INSERT INTO pets (petname, pettype, petage, ownername)
VALUES ('$petname','$pettype','$petage','$ownername')";

if ($conn->query($sql) === TRUE) {
    echo "Pet Added Successfully!";
} else {
    echo "Error: " . $conn->error;
}

$conn->close();

?>