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
function getGadgetDataTitle() {
    if (isset($_GET["link-list-phone"])) {
        echo '<span class="fw-bold fs-custom">Phone</span>';
    }
    else if (isset($_GET["link-list-tablet"])) {
        echo '<span class="fw-bold fs-custom">Tablet</span>';
        echo '<p class="fw-bold fs-1">Comming Soon...</p>';
    }
    echo "<script>window.location.hash = 'gadgets';</script>";
}
function gadgetOutput($row, $value) {
    echo '
        <div class="card" style="width: 18rem;">
            <img src="pics-data/'. $row["pictures_id"] .'.webp" class="card-img-top" alt="...">
            <div class="card-body">
                <h5 class="card-title">'. $row["title_name"] .'</h5>
                <form method="GET"><button class="btn btn-dark" type="submit" name="id" value="'. $value . '">Check it out</button></form>
            </div>
        </div>
    ';
}
function getGadgetData($conn) {
    $search = isset($_GET['query']) ? $_GET['query'] : '';
    if (isset($_GET["link-list-phone"])) {
        $sql = "SELECT * FROM gadget_info";
        $result = $conn->query($sql);
        $i = 0;
        if ($result->num_rows > 0) {
            while ($row = $result->fetch_assoc()) {
                $i++;
                gadgetOutput($row, $row["pictures_id"]);
            }
        }
    }
    else if (isset($_GET["link-list-tablet"])) {}
    else if (!empty($search)) {
        $search = $conn->real_escape_string($search);
        $sql = "SELECT * FROM gadget_info WHERE title_name LIKE '%$search%'";
        $result = $conn->query($sql);
        if ($result->num_rows > 0) {
            $i = 0;
            while ($row = $result->fetch_assoc()) {
                $i++;
                gadgetOutput($row, $i);
            }
        }
        else {
            echo '<p class="fw-bold fs-1">No Data found "'. $search .'"...</p>';
        }
    }
    else {
        echo '<p class="fw-bold fs-1">No Data found...</p>';
    }
}
function gadgetList($conn) {
    $sql = "SELECT * FROM gadget_list";
    $result = $conn->query($sql);
    if ($result->num_rows > 0) {
        while ($row = $result->fetch_assoc()) {
            echo '
                <a class="col-auto fade-in" href="?'. $row["links"] .'=1">
                    <div class="card text-bg-dark mx-auto" style="max-width: 200px; height: 200px;">
                        <img src="images/'. $row["picture_name"] .'.jpg" class="card-img" alt="dwyy-phone-list" style="object-fit: cover; height: 100%;">
                        <div class="card-img-overlay d-flex justify-content-center">
                            <h5 class="card-title">'. $row["title_name"] .'</h5>
                        </div>
                    </div>                    
                </a>
            ';
        }
    }
}
if (isset($_GET['id'])) {
    header("Location: info.php");
    $_SESSION['id'] = $_GET['id'];
    exit();
}
?>