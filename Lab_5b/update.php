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

// Check if the form has been submitted (POST request)
if (isset($_POST['update'])) {
    $matric = $_POST['matric'];
    $name = $_POST['name'];
    $role = $_POST['role'];

    $sql = "UPDATE users SET name='$name', role='$role' WHERE matric='$matric'";

    if ($conn->query($sql) === TRUE) {
        // Redirect back to display page after success
        header("Location: display.php"); 
        exit;
    } else {
        echo "Error updating record: " . $conn->error;
    }
}

// Check if a matric was passed via the URL (GET request)
if (isset($_GET['matric'])) {
    $matric = $_GET['matric'];
    $sql = "SELECT * FROM users WHERE matric='$matric'";
    $result = $conn->query($sql);
    
    if ($result->num_rows > 0) {
        $row = $result->fetch_assoc();
        $name = $row['name'];
        $role = $row['role'];
    } else {
        echo "User not found.";
    }
}
$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Update User</title>
    <style>
        body { font-family: sans-serif; padding: 20px; }
        .container { border: 1px solid black; padding: 20px; width: 300px; }
        label { display: inline-block; width: 100px; margin-bottom: 10px; }
        input { padding: 5px; }
    </style>
</head>
<body>

    <div class="container">
        <h2>Update User</h2>
        <form action="" method="POST">
            <label>Matric</label>
            <input type="text" name="matric" value="<?php echo $matric; ?>" readonly><br>

            <label>Name</label>
            <input type="text" name="name" value="<?php echo $name; ?>" required><br>

            <label>Access Level</label>
            <input type="text" name="role" value="<?php echo $role; ?>" required><br>

            <br>
            <button type="submit" name="update">Update</button>
            <a href="display.php" style="margin-left:10px; color:purple; font-weight:bold;">Cancel</a>
        </form>
    </div>

</body>
</html>