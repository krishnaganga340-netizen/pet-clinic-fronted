<?php

$conn = new mysqli("localhost","root","","pet-clinic-fronted");

if($conn->connect_error){
die("Connection failed");
}

?>