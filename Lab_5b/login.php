<?php
// Start session to store user state if needed
session_start();

// 1. Database Connection
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "lab_5b";

$conn = new mysqli($servername, $username, $password, $dbname);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Initialize error flag
$show_error = false;

// 2. Handle Login Submission
if (isset($_POST['login'])) {
    $matric = $_POST['matric'];
    $password = $_POST['password'];

    // Prepare statement to prevent SQL Injection
    // We select the password and role for the given matric
    $stmt = $conn->prepare("SELECT password, role FROM users WHERE matric = ?");
    $stmt->bind_param("s", $matric);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        $row = $result->fetch_assoc();
        
        // verify password (comparing plain text as per previous registration step)
        if ($password == $row['password']) {
            // SUCCESS: Set session and redirect to the display page
            $_SESSION['logged_in'] = true;
            $_SESSION['matric'] = $matric;
            $_SESSION['role'] = $row['role'];
            
            // Redirect to the page you created in the previous question
            header("Location: display.php"); 
            exit();
        } else {
            // Password incorrect
            $show_error = true;
        }
    } else {
        // Matric not found
        $show_error = true;
    }
    $stmt->close();
}
$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Page</title>
    <style>
        /* Basic styling to match Figure 5 and 6 */
        body { font-family: sans-serif; }
        .container {
            border: 1px solid black;
            padding: 20px;
            width: 300px;
            margin: 50px auto;
        }
        label {
            display: inline-block;
            width: 70px;
            margin-bottom: 10px;
        }
        input {
            padding: 5px;
            margin-bottom: 10px;
        }
        button {
            padding: 5px 10px;
            cursor: pointer;
        }
        a {
            color: purple; /* Matches the purple link color in images */
            text-decoration: underline;
            font-weight: bold;
        }
    </style>
</head>
<body>

    <?php if ($show_error === true): ?>
        
        <div class="container" style="border-color: black;">
            <p>Invalid username or password, try <a href="login.php">login</a> again.</p>
        </div>

    <?php else: ?>

        <div class="container">
            <form action="" method="POST">
                <label for="matric">Matric:</label>
                <input type="text" id="matric" name="matric" required><br>

                <label for="password">Password:</label>
                <input type="password" id="password" name="password" required><br>

                <button type="submit" name="login">Login</button>
            </form>
            
            <p><a href="registration.php">Register</a> here if you have not.</p>
        </div>

    <?php endif; ?>

</body>
</html>