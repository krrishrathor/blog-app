<?php
$conn = new mysqli(
    "localhost",
    "root",
    "",
    "blog"
);

if($conn->connect_error){
    die("Connnection failed: ". $conn->connect_error);
}

?>