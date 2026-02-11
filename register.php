<?php
include 'config.php';
session_start();

$message = "";
$message_type = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $full_name = $_POST['full_name'];
    $father_name = $_POST['father_name'];
    $email = $_POST['email'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
    $gender = $_POST['gender'];
    $dob = $_POST['dob'];
    $class = $_POST['class'];
    $address = $_POST['address'];

    $photo_name = $_FILES['photo']['name'];
    $photo_tmp = $_FILES['photo']['tmp_name'];
    $target = "uploads/" . basename($photo_name);

    $allowed = ['jpg','jpeg','png'];
    $ext = strtolower(pathinfo($photo_name, PATHINFO_EXTENSION));

    if (!in_array($ext, $allowed)) {
        $message = "❌ Only JPG and PNG file formats are allowed!";
        $message_type = "error";
    } else {
        move_uploaded_file($photo_tmp, $target);

        $stmt = $conn->prepare("INSERT INTO students (full_name,father_name,email,password,gender,dob,class,address,photo) VALUES (?,?,?,?,?,?,?,?,?)");
        $stmt->bind_param("sssssssss", $full_name,$father_name,$email,$password,$gender,$dob,$class,$address,$photo_name);

        if ($stmt->execute()) {
            $message = "✅ Registration Successful! You can now login.";
            $message_type = "success";
        } else {
            $message = "❌ Error: " . $stmt->error;
            $message_type = "error";
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Student Registration - Bright Future School</title>
<link rel="stylesheet" href="style.css">
<script src="script.js"></script>
</head>
<body>
<header>
    <h1>🎓 Bright Future School</h1>
    <p>Excellence in Education, Growth in Character</p>
    <nav>
        <a href="home.php">Home</a>
        <a href="login.php">Login</a>
    </nav>
</header>

<div class="form-container">
<h2>📝 Student Registration</h2>
<?php if ($message): ?>
    <div class="message <?php echo $message_type; ?>"><?php echo $message; ?></div>
<?php endif; ?>

<form method="POST" enctype="multipart/form-data" onsubmit="return validateRegister()">
    <label for="full_name">Full Name *</label>
    <input type="text" name="full_name" id="full_name" placeholder="Enter your full name" required>
    
    <label for="father_name">Father/Guardian Name *</label>
    <input type="text" name="father_name" id="father_name" placeholder="Enter father/guardian name" required>
    
    <label for="email">Email Address *</label>
    <input type="email" name="email" id="email" placeholder="Enter your email address" required>
    
    <label for="password">Password *</label>
    <input type="password" name="password" id="password" placeholder="Enter password (min 6 characters)" required>
    
    <label for="confirm_password">Confirm Password *</label>
    <input type="password" name="confirm_password" id="confirm_password" placeholder="Confirm your password" required>

    <label>Gender *</label>
    <div class="radio-group">
        <div>
            <input type="radio" name="gender" id="male" value="Male" required>
            <label for="male" style="display: inline; margin: 0;">Male</label>
        </div>
        <div>
            <input type="radio" name="gender" id="female" value="Female" required>
            <label for="female" style="display: inline; margin: 0;">Female</label>
        </div>
    </div>

    <label for="dob">Date of Birth *</label>
    <input type="date" name="dob" id="dob" required>

    <label for="class">Class *</label>
    <select name="class" id="class" required>
        <option value="">-- Select Your Class --</option>
        <option value="1">Class 1</option>
        <option value="2">Class 2</option>
        <option value="3">Class 3</option>
        <option value="4">Class 4</option>
        <option value="5">Class 5</option>
        <option value="6">Class 6</option>
        <option value="7">Class 7</option>
        <option value="8">Class 8</option>
        <option value="9">Class 9</option>
        <option value="10">Class 10</option>
    </select>

    <label for="address">Address *</label>
    <textarea name="address" id="address" placeholder="Enter your residential address" required></textarea>
    
    <label for="photo">Profile Photo (JPG/PNG) *</label>
    <input type="file" name="photo" id="photo" accept=".jpg,.jpeg,.png" required>

    <button type="submit">✓ Create Account</button>
</form>

<div class="link-group">
    <p>Already have an account? <a href="login.php">Login here</a></p>
</div>
</div>

<footer>
    <p>&copy; 2026 Bright Future School. All rights reserved.</p>
</footer>
</body>
</html>
