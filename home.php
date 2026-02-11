<?php session_start(); ?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bright Future School - Student Portal</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<header>
    <h1>🎓 Bright Future School</h1>
    <p>Excellence in Education, Growth in Character</p>
    <nav>
        <a href="home.php">Home</a>
        <?php if (!isset($_SESSION['user'])): ?>
            <a href="register.php">Register</a>
            <a href="login.php">Login</a>
        <?php else: ?>
            <a href="dashboard.php">Dashboard</a>
            <a href="logout.php">Logout</a>
        <?php endif; ?>
    </nav>
</header>

<section class="container">
    <div class="welcome-section">
        <h2>Welcome to Bright Future School</h2>
        <p>We provide quality education and a nurturing environment for students to grow academically and personally. Our mission is to empower students with knowledge, skills, and values to succeed in their future endeavors.</p>
    </div>

    <?php if (!isset($_SESSION['user'])): ?>
    <div style="text-align: center;">
        <h3 style="color: #667eea; margin: 30px 0;">Ready to Join Us?</h3>
        <div style="display: flex; gap: 15px; justify-content: center; flex-wrap: wrap;">
            <a href="register.php" style="display: inline-block; padding: 12px 30px; background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white; text-decoration: none; border-radius: 25px; font-weight: 600; transition: all 0.3s; box-shadow: 0 4px 15px rgba(102, 126, 234, 0.4);">Create an Account</a>
            <a href="login.php" style="display: inline-block; padding: 12px 30px; background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%); color: white; text-decoration: none; border-radius: 25px; font-weight: 600; transition: all 0.3s; box-shadow: 0 4px 15px rgba(245, 87, 108, 0.4);">Sign In</a>
        </div>
    </div>
    <?php else: ?>
    <div style="text-align: center; padding: 20px; background: #f0f8ff; border-radius: 12px;">
        <h3 style="color: #667eea;">Welcome back, <?php echo $_SESSION['user']; ?>!</h3>
        <p>Access your dashboard to view your academic information.</p>
        <a href="dashboard.php" style="display: inline-block; padding: 12px 30px; background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white; text-decoration: none; border-radius: 25px; font-weight: 600; margin-top: 15px;">Go to Dashboard</a>
    </div>
    <?php endif; ?>
</section>

<footer>
    <p>&copy; 2026 Bright Future School. All rights reserved. | Empowering Students for a Brighter Tomorrow</p>
</footer>
</body>
</html>
