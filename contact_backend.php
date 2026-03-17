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
$name = $_POST['name'];
$email = $_POST['email'];
$message = $_POST['message'];

// Insert data
$sql = "INSERT INTO contact (name, email, message)
VALUES ('$name', '$email', '$message')";

if ($conn->query($sql) === TRUE) {

echo "<script>
alert('Message Sent Successfully!');
window.location.href='contact.html';
</script>";

}
else{
echo "Error: " . $conn->error;
}

$conn->close();

?>