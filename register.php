<?php
require 'db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
    $course = trim($_POST['course']);

    if (empty($name) || empty($email) || empty($_POST['password']) || empty($course)) {
        echo "All fields are required!";
    } else {
        $stmt = $conn->prepare("INSERT INTO users (name, email, password, course) VALUES (?, ?, ?, ?)");
        $stmt->bind_param("ssss", $name, $email, $password, $course);

        if ($stmt->execute()) {
            echo "Registration successful! <a href='login.php'>Login</a>";
        } else {
            echo "Error: " . $stmt->error;
        }
        $stmt->close();
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Register</title>
</head>
<body>
    <h2>Student Registration</h2>
    <form method="POST">
        Name: <input type="text" name="name"><br><br>
        Email: <input type="email" name="email"><br><br>
        Password: <input type="password" name="password"><br><br>
        Course: <input type="text" name="course"><br><br>
        <button type="submit">Register</button>
    </form>
    <p><a href="login.php">Already have an account? Login</a></p>
</body>
</html>
