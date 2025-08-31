<?php
session_start();
$servername = "localhost";
$username = "root";
$password = "";
$database = "dwyy_core";
$conn = new mysqli($servername, $username, $password, $database);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
function getDataText($conn) {
    $id = $_SESSION['id'];
    $stmt = $conn->prepare("SELECT * FROM gadget_price WHERE pictures_id = ?");
    $stmt->bind_param("s", $id);
    $stmt->execute();
    $result = $stmt->get_result();
    if ($result->num_rows > 0) {
        $row = $result->fetch_assoc();
        echo $row["title_name"];
    }
    else {
        echo "False";
    }
}
function getDataImg($conn) {
    $id = $_SESSION['id'];
    $stmt = $conn->prepare("SELECT * FROM gadget_price WHERE pictures_id = ?");
    $stmt->bind_param("s", $id);
    $stmt->execute();
    $result = $stmt->get_result();
    if ($result->num_rows > 0) {
        $row = $result->fetch_assoc();
        echo '<img src="pics-data/'. $row["pictures_id"] .'.webp" class="img-fluid">';
    }
    else {
        echo "False";
    }
}
function getDataPrice($conn) {
    $id = $_SESSION['id'];
    $stmt = $conn->prepare("SELECT * FROM gadget_price WHERE pictures_id = ?");
    $stmt->bind_param("s", $id);
    $stmt->execute();
    $result = $stmt->get_result();
    if ($result->num_rows > 0) {
        $row = $result->fetch_assoc();
        echo $row["price"];
    }
    else {
        echo "False";
    }
}
?>