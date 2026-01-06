<?php
require 'db.php';  // This loads $pdo

$message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $student_id = trim($_POST['student_id']);
    $name       = trim($_POST['name']);
    $password   = $_POST['password'];

    if (empty($student_id) || empty($name) || empty($password)) {
        $message = "All fields are required!";
    } else {
        $hashed_password = password_hash($password, PASSWORD_BCRYPT);

        try {
            $stmt = $pdo->prepare("INSERT INTO StudentData(student_id, full_name, password_hash) VALUES (?, ?, ?)");
            $stmt->execute([$student_id, $name, $hashed_password]);
            $message = "Registration successful! Redirecting to login...";
            header("Refresh: 2; url=login.php");
        } catch (PDOException $e) {
            if ($e->getCode() == 23000) {
                $message = "Error: Student ID already exists!";
            } else {
                $message = "Database error: " . $e->getMessage();
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Register</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f0f4f8;
            margin: 40px auto;
            max-width: 500px;
            padding: 20px;
        }
        h2 {
            text-align: center;
            color: #333;
        }
        form {
            background: #ffffff;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
        }
        input[type="text"],
        input[type="password"] {
            width: 100%;
            padding: 12px;
            margin: 10px 0 20px 0;
            border: 1px solid #ccc;
            border-radius: 5px;
            box-sizing: border-box;
            font-size: 16px;
        }
        button[type="submit"] {
            width: 100%;
            padding: 12px;
            background-color: #007bff;
            color: white;
            border: none;
            border-radius: 5px;
            font-size: 16px;
            cursor: pointer;
        }
        button[type="submit"]:hover {
            background-color: #0056b3;
        }
        .message {
            text-align: center;
            margin: 20px 0;
            font-weight: bold;
            font-size: 16px;
        }
        p {
            text-align: center;
        }
        a {
            color: #007bff;
            text-decoration: none;
        }
        a:hover {
            text-decoration: underline;
        }
    </style>
</head>
<body>
    <h2>Student Registration</h2>
    <form method="POST">
        Student ID: <input type="text" name="student_id" required><br><br>
        Full Name:  <input type="text" name="name" required><br><br>
        Password:   <input type="password" name="password" required><br><br>
        <button type="submit">Register</button>
    </form>

    <p class="message" style="color: <?php echo strpos($message, 'successful') ? 'green' : 'red'; ?>">
        <?php echo $message; ?>
    </p>
    <p>Already registered? <a href="login.php">Login here</a></p>
</body>
</html>