<?php

// Database connection
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "pet-clinic-fronted";

$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Get form data
$fullname = $_POST['full_name'];
$email = $_POST['email'];
$phone = $_POST['phone'];
$password = $_POST['password'];
$confirm_password = $_POST['confirm_password'];

// Check if passwords match
if ($password != $confirm_password) {

    echo "<script>
    alert('Passwords do not match!');
    window.history.back();
    </script>";

} else {

    // Insert into database
    $sql = "INSERT INTO register (full_name, email, phone, password, confirm_password)
    VALUES ('$fullname', '$email', '$phone', '$password', '$confirm_password')";

    if ($conn->query($sql) === TRUE) {

        echo "<script>
        alert('Registration Successful!');
        window.location.href='login.html';
        </script>";

    } else {
        echo "Error: " . $conn->error;
    }

}

$conn->close();

?>