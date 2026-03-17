<?php

$conn = new mysqli("localhost","root","","pet-clinic-fronted");

$email = $_POST['email'];
$password = $_POST['password'];

$sql = "SELECT * FROM register WHERE email='$email'";

$result = $conn->query($sql);

if ($result->num_rows > 0) {

    $row = $result->fetch_assoc();

    if ($row['password'] == $password) {
        echo "Login Successful!";
    } else {
        echo "Wrong Password!";
    }

} else {
    echo "Email Not Found!";
}

$conn->close();

?>