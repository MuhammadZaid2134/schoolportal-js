<?php
session_start();
if (!isset($_SESSION['user'])) {
    header("Location: login.php");
    exit();
}
?>
<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Student Dashboard - Bright Future School</title>
<link rel="stylesheet" href="style.css">
</head>
<body>
<header>
    <h1>🎓 Bright Future School</h1>
    <p>Excellence in Education, Growth in Character</p>
    <nav>
        <a href="dashboard.php">Dashboard</a>
        <a href="home.php">Home</a>
        <a href="logout.php">Logout</a>
    </nav>
</header>

<div class="container">
    <div class="dashboard-header">
        <h2>📚 Student Dashboard</h2>
        <div class="user-name">Welcome, <?php echo $_SESSION['user']; ?>!</div>
        <p style="margin-top: 10px; color: #999;">Here's your academic hub. Keep learning and growing!</p>
    </div>

    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 20px; margin: 30px 0;">
        <div style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); padding: 25px; border-radius: 12px; color: white; text-align: center; box-shadow: 0 4px 15px rgba(102, 126, 234, 0.3);">
            <h3 style="font-size: 2.5em; margin: 10px 0;">📖</h3>
            <h4>Academic Progress</h4>
            <p style="font-size: 0.9em; opacity: 0.9;">Track your grades and performance</p>
        </div>
        
        <div style="background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%); padding: 25px; border-radius: 12px; color: white; text-align: center; box-shadow: 0 4px 15px rgba(245, 87, 108, 0.3);">
            <h3 style="font-size: 2.5em; margin: 10px 0;">📅</h3>
            <h4>Schedule & Events</h4>
            <p style="font-size: 0.9em; opacity: 0.9;">View class timetable and events</p>
        </div>
        
        <div style="background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%); padding: 25px; border-radius: 12px; color: white; text-align: center; box-shadow: 0 4px 15px rgba(79, 172, 254, 0.3);">
            <h3 style="font-size: 2.5em; margin: 10px 0;">👥</h3>
            <h4>Connect with Teachers</h4>
            <p style="font-size: 0.9em; opacity: 0.9;">Message and communicate with staff</p>
        </div>
    </div>

    <div style="background: #f0f8ff; padding: 25px; border-radius: 12px; border-left: 5px solid #667eea; margin: 30px 0;">
        <h3 style="color: #667eea; margin-bottom: 15px;">📋 Quick Information</h3>
        <ul style="list-style: none; padding: 0;">
            <li style="padding: 8px 0; border-bottom: 1px solid #ddd;">✓ Check your assignments and deadlines</li>
            <li style="padding: 8px 0; border-bottom: 1px solid #ddd;">✓ View attendance records</li>
            <li style="padding: 8px 0; border-bottom: 1px solid #ddd;">✓ Download digital resources</li>
            <li style="padding: 8px 0; border-bottom: 1px solid #ddd;">✓ Participate in online classes</li>
            <li style="padding: 8px 0;">✓ Stay updated with school announcements</li>
        </ul>
    </div>

    <div style="text-align: center; margin-top: 40px;">
        <a href="logout.php" class="logout-btn">🔐 Logout</a>
    </div>
</div>

<footer>
    <p>&copy; 2026 Bright Future School. All rights reserved. | Empowering Students for a Brighter Tomorrow</p>
</footer>
</body>
</html>
