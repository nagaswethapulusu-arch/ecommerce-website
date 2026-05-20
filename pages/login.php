<?php
include('../includes/db.php');  // Include the database connection
session_start();

$error_message = ""; 

if (isset($_POST['login'])) {
    $email = trim($_POST['email']);
    $password = trim($_POST['password']);

    // SQL statement execution block
    $stmt = $conn->prepare("SELECT * FROM users WHERE email = ?");
    $stmt->execute([$email]);
    $user = $stmt->fetch(PDO::FETCH_ASSOC);

    // Dynamic Bcrypt hash validation logic checks block verify structure algorithms
    if ($user && password_verify($password, $user['password'])) { 
        
        if ($user['role'] === 'admin') {
            $_SESSION['admin_logged_in'] = true;
            $_SESSION['admin_username'] = $user['username']; 
            
            header("Location: admin/admin_dashboard.php");
            exit();
        } else {
            $error_message = "Access denied. You are not an admin.";
        }
    } else {
        $error_message = "Invalid email or password.";
    }
} 
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
    <style>
        body {
            font-family: 'Arial', sans-serif;
            background-color: #f4f4f9;
            margin: 0;
            padding: 0;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
        }
        .login-container {
            background-color: #fff;
            padding: 30px;
            border-radius: 8px;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
            width: 100%;
            max-width: 400px;
            box-sizing: border-box;
        }
        h2 { text-align: center; color: #333; margin-bottom: 20px; }
        label { font-size: 1.1em; margin-bottom: 5px; display: block; }
        input[type="email"], input[type="password"] {
            width: 100%; padding: 10px; margin-bottom: 15px;
            border: 1px solid #ccc; border-radius: 5px; font-size: 1em;
            box-sizing: border-box;
        }
        button {
            width: 100%; padding: 12px; background-color: #28a745;
            color: white; font-size: 1.1em; border: none;
            border-radius: 5px; cursor: pointer; transition: background-color 0.3s;
        }
        button:hover { background-color: #218838; }
        .error-message {
            color: #e74c3c; background-color: #fde8e7; padding: 10px;
            font-size: 1em; text-align: center; border-radius: 5px; margin-top: 15px;
        }
    </style>
</head>
<body>
    <div class="login-container">
        <h2>Login</h2>
        
        <?php if (!empty($error_message)): ?>
            <div class="error-message"><?= htmlspecialchars($error_message); ?></div>
        <?php endif; ?>

        <form method="POST" action="">
            <label>Email:</label>
            <input type="email" name="email" required>
            <label>Password:</label>
            <input type="password" name="password" required>
            <button type="submit" name="login">Login</button>
        </form>
    </div>
</body>
</html>