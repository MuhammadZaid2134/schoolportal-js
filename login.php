<?php
include 'config.php';
session_start();
$message = "";
$message_type = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = $_POST['email'];
    $password = $_POST['password'];

    $stmt = $conn->prepare("SELECT * FROM students WHERE email=?");
    $stmt->bind_param("s",$email);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        $row = $result->fetch_assoc();
        if (password_verify($password, $row['password'])) {
            $_SESSION['user'] = $row['full_name'];
            header("Location: dashboard.php");
            exit();
        } else {
            $message = "❌ Invalid Password! Please try again.";
            $message_type = "error";
        }
    } else {
        $message = "❌ Email not found! Please register first.";
        $message_type = "error";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Student Login - Bright Future School</title>
<link rel="stylesheet" href="style.css">
<script src="script.js"></script>
</head>
<body>
<header>
    <h1>🎓 Bright Future School</h1>
    <p>Excellence in Education, Growth in Character</p>
    <nav>
        <a href="home.php">Home</a>
        <a href="register.php">Register</a>
    </nav>
</header>

<div class="form-container">
<h2>Student Login</h2>
<?php if ($message): ?>
    <div class="message <?php echo $message_type; ?>"><?php echo $message; ?></div>
<?php endif; ?>

<form method="POST" onsubmit="return validateLogin()">
    <label for="login_email">Email Address</label>
    <input type="email" name="email" id="login_email" placeholder="Enter your email" required>
    
    <label for="login_password">Password</label>
    <input type="password" name="password" id="login_password" placeholder="Enter your password" required>
    
    <button type="submit">🔐 Login</button>
</form>

<div class="link-group">
    <p>Don't have an account? <a href="register.php">Register here</a></p>
</div>
</div>

<footer>
    <p>&copy; 2026 Bright Future School. All rights reserved.</p>
</footer>
</body>
</html>
