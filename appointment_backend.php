<?php

$servername = "localhost";
$username = "root";
$password = "";
$dbname = "pet-clinic-fronted";

// connect database
$conn = new mysqli($servername, $username, $password, $dbname);

// check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// get form data
$ownername = $_POST['ownername'];
$petname = $_POST['petname'];
$pet_type = $_POST['pet_type'];
$appointment_date = $_POST['appointment_date'];
$appointment_time = $_POST['appointment_time'];
$pet_problem = $_POST['pet_problem'];

// insert data
$sql = "INSERT INTO appointment (ownername, petname, pet_type, appointment_date, appointment_time, pet_problem)
VALUES ('$ownername','$petname','$pet_type','$appointment_date','$appointment_time','$pet_problem')";
if ($conn->query($sql) === TRUE) {
    echo "Appointment Booked Successfully!";
} else {
    echo "Error: " . $conn->error;
}

$conn->close();

?>