<?php
// 1. Database Connection Configuration
$servername = "localhost";
$username = "root"; // Default XAMPP username
$password = "";     // Default XAMPP password
$dbname = "lab_5b"; // Your specific database name

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// 2. Handle Form Submission
$message = "";
if (isset($_POST['submit'])) {
    // Capture data from the form
    $matric = $_POST['matric'];
    $name = $_POST['name'];
    $pwd = $_POST['password'];
    $role = $_POST['role'];

    // Basic validation
    if (!empty($matric) && !empty($name) && !empty($pwd) && !empty($role)) {
        
        // Prepare SQL Statement (Prevents SQL Injection)
        $stmt = $conn->prepare("INSERT INTO users (matric, name, password, role) VALUES (?, ?, ?, ?)");
        
        // Bind parameters (s = string)
        $stmt->bind_param("ssss", $matric, $name, $pwd, $role);

        // Execute query
        if ($stmt->execute()) {
            $message = "<p style='color:green;'>New record created successfully!</p>";
        } else {
            $message = "<p style='color:red;'>Error: " . $stmt->error . "</p>";
        }
        $stmt->close();
    } else {
        $message = "<p style='color:red;'>Please fill in all fields.</p>";
    }
}
$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registration Page</title>
    <style>
        /* Basic styling to match Figure 3 */
        body { font-family: sans-serif; }
        .container {
            border: 1px solid black;
            padding: 20px;
            width: 300px;
            margin: 20px;
        }
        label {
            display: inline-block;
            width: 80px;
            margin-bottom: 10px;
            font-weight: bold;
        }
        input[type="text"], input[type="password"], select {
            padding: 5px;
            width: 180px;
        }
        button {
            margin-top: 10px;
            padding: 5px 10px;
            cursor: pointer;
        }
    </style>
</head>
<body>

    <?php echo $message; ?>

    <div class="container">
        <form action="" method="POST">
            
            <label for="matric">Matric:</label>
            <input type="text" id="matric" name="matric" required><br>

            <label for="name">Name:</label>
            <input type="text" id="name" name="name" required><br>

            <label for="password">Password:</label>
            <input type="password" id="password" name="password" required><br>

            <label for="role">Role:</label>
            <select id="role" name="role" required>
                <option value="" disabled selected>Please select</option>
                <option value="student">Student</option>
                <option value="lecturer">Lecturer</option>
            </select><br>

            <button type="submit" name="submit">Submit</button>

        </form>
    </div>

</body>
</html>