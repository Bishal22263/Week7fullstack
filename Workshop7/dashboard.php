<?php
session_start();

// Check if logged in
if (!isset($_SESSION['logged_in']) || $_SESSION['logged_in'] !== true) {
    header("Location: login.php");
    exit();
}

// Get theme from cookie, default to 'light'
$theme = isset($_COOKIE['theme']) ? $_COOKIE['theme'] : 'light';
$bg_color = $theme === 'dark' ? '#121212' : '#ffffff';
$text_color = $theme === 'dark' ? '#ffffff' : '#000000';
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Dashboard</title>
    <style>
        body {
            background-color: <?php echo $bg_color; ?>;
            color: <?php echo $text_color; ?>;
            font-family: Arial, sans-serif;
            margin: 40px auto;
            max-width: 800px;
            padding: 20px;
            min-height: 100vh;
        }
        h1 {
            text-align: center;
            margin-bottom: 10px;
        }
        .welcome-info {
            text-align: center;
            background-color: <?php echo $theme === 'dark' ? '#1e1e1e' : '#f8f9fa'; ?>;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, <?php echo $theme === 'dark' ? '0.4' : '0.1'; ?>);
            margin-bottom: 30px;
        }
        nav {
            text-align: center;
            margin: 30px 0;
            font-size: 18px;
        }
        nav a {
            color: <?php echo $theme === 'dark' ? '#bb86fc' : '#007bff'; ?>;
            text-decoration: none;
            padding: 10px 20px;
            margin: 0 10px;
            border-radius: 5px;
            transition: background-color 0.3s;
        }
        nav a:hover {
            background-color: <?php echo $theme === 'dark' ? '#333333' : '#e9ecef'; ?>;
        }
        hr {
            border: 1px solid <?php echo $theme === 'dark' ? '#444' : '#ddd'; ?>;
            margin: 40px 0;
        }
        p {
            font-size: 16px;
            line-height: 1.6;
            text-align: center;
        }
        strong {
            color: <?php echo $theme === 'dark' ? '#bb86fc' : '#007bff'; ?>;
        }
    </style>
</head>
<body>
    <div class="welcome-info">
        <h1>Welcome, <?php echo htmlspecialchars($_SESSION['name']); ?>!</h1>
        <p>Student ID: <?php echo htmlspecialchars($_SESSION['student_id']); ?></p>
        <p>Current Theme: <strong><?php echo ucfirst($theme); ?> Mode</strong></p>
    </div>

    <nav>
        <!-- <a href="dashboard.php">Dashboard</a> | -->
        <a href="preference.php">Change Theme</a> |
        <a href="logout.php">Logout</a>
    </nav>

    <hr>
    <p>This is your student grade portal dashboard. (You can add grades later!)</p>
</body>
</html>