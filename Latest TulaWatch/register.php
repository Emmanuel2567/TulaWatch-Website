<?php
session_start();
require_once "inc/config.php"; // must create $link = new mysqli(...)

// Include meta defaults and head
$title = "Create Account";
$custom_desc = $org_desc;
$custom_prev = $org_prev;
include 'inc/head.php';

date_default_timezone_set('Africa/Kampala');

$error = "";
$first_name = $last_name = $email = $phone = $password = "";

// Phone validation regex: +countrycode + number (e.g., +256701234567)
$phone_regex = '/^\+\d{9,15}$/';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $first_name = trim($_POST['first_name'] ?? '');
    $last_name  = trim($_POST['last_name'] ?? '');
    $email      = trim($_POST['email'] ?? '');
    $phone      = trim($_POST['phone'] ?? '');
    $password   = $_POST['password'] ?? '';

    // All fields required
    if (!$first_name || !$last_name || !$email || !$phone || !$password) {
        $error = "Please fill all fields to create account successfully.";
    }
    // Validate phone format
    elseif (!preg_match($phone_regex, $phone)) {
        $error = "Please enter a valid phone number with country code, e.g., +256701234567.";
    } else {
        // Enforce uniqueness on email OR phone
        $stmt = $link->prepare("SELECT id FROM users WHERE account_phone=? OR email=? LIMIT 1");
        $stmt->bind_param("ss", $phone, $email);
        $stmt->execute();
        $stmt->store_result();

        if ($stmt->num_rows > 0) {
            $error = "Email or phone number already exists.";
        } else {
            $stmt = $link->prepare("INSERT INTO users (first_name, last_name, email, account_phone, password, created_at) VALUES (?, ?, ?, ?, ?, ?)");
            $hashed_password = password_hash($password, PASSWORD_DEFAULT);
            $created_at = date("Y-m-d h:i:s A"); // Kampala time 12h
            $stmt->bind_param("ssssss", $first_name, $last_name, $email, $phone, $hashed_password, $created_at);

            if ($stmt->execute()) {
                header("Location: login.php");
                exit();
            } else {
                $error = "Could not create account. Please try again later.";
            }
        }
        $stmt->close();
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Create Account - TulaWatch</title>

<style>
body, html {
    margin:0; padding:0;
    font-family:Arial,sans-serif;
    background:#0b1a33; color:white;
    min-height:100vh; display:flex; justify-content:center; align-items:center;
}
.form-container {
    background:#13294b;
    border-radius:12px;
    width:90%;
    max-width:500px;
    padding:3rem 2rem 2rem 2rem;
    box-shadow:0 8px 25px rgba(0,0,0,0.5);
    display:flex; flex-direction:column; align-items:center;
    transition: transform 0.3s ease;
}
.form-container h2 { text-align:center; margin-bottom:1.5rem; }
input {
    width:100%; padding:12px; margin:8px 0; border:none; border-radius:6px;
    font-size:1rem; background:#0b1b3a; color:white;
}
input::placeholder { color:white; }
.password-wrapper { position:relative; }
.password-wrapper .toggle-eye {
    position:absolute; right:12px; top:50%; transform:translateY(-50%);
    cursor:pointer; color:white; font-size:1.2rem;
}
button[type="submit"] {
    width:100%; padding:12px; margin-top:1rem;
    background:#1f4068; border:none; border-radius:6px; font-size:16px;
    cursor:pointer; color:white;
}
button[type="submit"]:hover { background:#16335c; }
p { text-align:center; margin-top:15px; }
a { color:#ffdd57; text-decoration:none; }
.error-message {
    text-align:center; background:#ff4d4d; padding:10px; border-radius:6px;
    margin-bottom:1rem; font-weight:bold;
}
.logo { text-align:center; margin-bottom:20px; display:block; margin-top:10px; }
.logo img { max-width:180px; height:auto; }

@media (max-width:600px) {
    .form-container { padding:1.5rem; }
    input { padding:10px; }
    button { padding:10px; }
}
</style>
</head>
<body>

<div class="form-container" id="formContainer">
    <!-- Logo -->
    <a href="home.php" class="logo">
        <img src="img/tulawatch-web.png" alt="TulaWatch Logo">
    </a>

    <h2>Create Account</h2>

    <?php if($error): ?>
        <div class="error-message"><?= htmlspecialchars($error) ?></div>
    <?php endif; ?>

    <form method="POST" action="">
        <input type="text" name="first_name" placeholder="First Name" required value="<?= htmlspecialchars($first_name) ?>">
        <input type="text" name="last_name" placeholder="Last Name" required value="<?= htmlspecialchars($last_name) ?>">
        <input type="email" name="email" placeholder="Email" required value="<?= htmlspecialchars($email) ?>">
        <input type="text" name="phone" placeholder="Phone Number e.g., +256701234567" required value="<?= htmlspecialchars($phone) ?>">

        <div class="password-wrapper">
            <input type="password" name="password" id="password" placeholder="Password" required>
            <span class="toggle-eye" onclick="togglePassword()">👁</span>
        </div>

        <button type="submit">Register</button>
    </form>

    <p>Already have an account? <a href="login.php">Login</a></p>
</div>

<script>
function togglePassword() {
    var pwd = document.getElementById("password");
    pwd.type = pwd.type === "password" ? "text" : "password";
}
</script>

</body>
</html>
