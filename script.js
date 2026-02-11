// Form validation for registration
function validateRegister() {
    let fullName = document.getElementById("full_name").value.trim();
    let fatherName = document.getElementById("father_name").value.trim();
    let email = document.getElementById("email").value.trim();
    let password = document.getElementById("password").value;
    let confirm = document.getElementById("confirm_password").value;
    let gender = document.querySelector('input[name="gender"]:checked');
    let dob = document.getElementById("dob").value;
    let classVal = document.getElementById("class").value;
    let address = document.getElementById("address").value.trim();
    let photo = document.getElementById("photo").value;

    // Check if all fields are filled
    if (!fullName) {
        alert("❌ Please enter your full name!");
        return false;
    }

    if (!fatherName) {
        alert("❌ Please enter father/guardian name!");
        return false;
    }

    // Email validation
    if (!isValidEmail(email)) {
        alert("❌ Please enter a valid email address!");
        return false;
    }

    // Password validation
    if (password.length < 6) {
        alert("❌ Password must be at least 6 characters long!");
        return false;
    }

    // Password match
    if (password !== confirm) {
        alert("❌ Passwords do not match!");
        return false;
    }

    // Gender selection
    if (!gender) {
        alert("❌ Please select your gender!");
        return false;
    }

    // DOB validation
    if (!dob) {
        alert("❌ Please select your date of birth!");
        return false;
    }

    // Class selection
    if (!classVal) {
        alert("❌ Please select your class!");
        return false;
    }

    // Address validation
    if (!address) {
        alert("❌ Please enter your address!");
        return false;
    }

    // Photo validation
    if (!photo) {
        alert("❌ Please upload a profile photo!");
        return false;
    }

    return true;
}

// Form validation for login
function validateLogin() {
    let email = document.getElementById("login_email").value.trim();
    let password = document.getElementById("login_password").value;

    if (!email) {
        alert("❌ Please enter your email address!");
        return false;
    }

    if (!isValidEmail(email)) {
        alert("❌ Please enter a valid email address!");
        return false;
    }

    if (!password) {
        alert("❌ Please enter your password!");
        return false;
    }

    return true;
}

// Email validation helper
function isValidEmail(email) {
    let emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
    return emailRegex.test(email);
}

// Add interactivity on page load
document.addEventListener('DOMContentLoaded', function() {
    let passwordInput = document.getElementById('password');
    if (passwordInput) {
        passwordInput.addEventListener('input', function() {
            checkPasswordStrength(this.value);
        });
    }
});

// Password strength checker
function checkPasswordStrength(password) {
    let strength = 0;
    if (password.length >= 6) strength++;
    if (password.match(/[a-z]/)) strength++;
    if (password.match(/[A-Z]/)) strength++;
    if (password.match(/[0-9]/)) strength++;
    if (password.match(/[^a-zA-Z0-9]/)) strength++;
    return strength;
}
