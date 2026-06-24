<?php

session_start();

if(!isset($_SESSION['user'])){
    header("Location: ../auth/login.php");
    exit();
}

require_once "../config/db.php";

$id = $_GET['id'];

$stmt = $conn->prepare("DELETE FROM posts WHERE id=?");

$stmt->bind_param(
    "i",
    $id
);

$stmt->execute();

header("Location: view.php");

exit();