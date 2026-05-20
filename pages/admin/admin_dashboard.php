<?php
session_start();

// Valid session structure validation trigger check
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header("Location: ../login.php"); // Subfolder nunchi venakki login page ki pampalii
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f7fa;
            margin: 0;
            padding: 20px;
        }
        .dashboard-container {
            max-width: 1000px;
            margin: 50px auto;
            background: white;
            padding: 30px;
            border-radius: 8px;
            box-shadow: 0 4px 8px rgba(0,0,0,0.1);
        }
        .welcome-box {
            background: #28a745;
            color: white;
            padding: 20px;
            border-radius: 5px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        .logout-btn {
            background: #e74c3c;
            color: white;
            padding: 10px 15px;
            text-decoration: none;
            border-radius: 4px;
            font-weight: bold;
        }
        .logout-btn:hover {
            background: #c0392b;
        }
        .menu-section {
            margin-top: 30px;
        }
        .button-group {
            display: flex;
            gap: 15px;
            margin-top: 15px;
        }
        .admin-btn {
            display: inline-block;
            background: #007bff;
            color: white;
            padding: 12px 20px;
            text-decoration: none;
            border-radius: 5px;
            font-weight: bold;
            transition: background 0.3s;
        }
        .admin-btn:hover {
            background: #0056b3;
        }
        .admin-btn.secondary {
            background: #17a2b8;
        }
        .admin-btn.secondary:hover {
            background: #117a8b;
        }
    </style>
</head>
<body>

    <div class="dashboard-container">
        <div class="welcome-box">
            <h2>Welcome to Admin Dashboard, <?= htmlspecialchars($_SESSION['admin_username'] ?? 'Admin'); ?>! 🎉</h2>
            <a href="../logout.php" class="logout-btn">Logout</a>
        </div>
        
        <div class="menu-section">
            <h3>Store Control Panel</h3>
            <p>Welcome! Ikkada nunchi nuvvu products updates and store modules ni easily handle cheskovachu.</p>
            
            <div class="button-group">
                <a href="admin_manageproduct.php" class="admin-btn">📋 Manage Products</a>
                
                <a href="admin_addproduct.php" class="admin-btn secondary">➕ Add New Product</a>
            </div>
        </div>
    </div>

</body>
</html>