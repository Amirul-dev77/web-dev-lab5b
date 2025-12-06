<?php

session_start();
if (!isset($_SESSION['logged_in'])) {
    header("Location: login.php");
    exit;
}

$servername = "localhost";
$username = "root";
$password = "";
$dbname = "lab_5b";

$conn = new mysqli($servername, $username, $password, $dbname);

if (isset($_GET['matric'])) {
    $matric = $_GET['matric'];
    
    // Prepare statement to delete the user
    $sql = "DELETE FROM users WHERE matric='$matric'";

    if ($conn->query($sql) === TRUE) {
        // Success: Redirect back to the list
        header("Location: display.php");
        exit;
    } else {
        echo "Error deleting record: " . $conn->error;
    }
}
$conn->close();
?>