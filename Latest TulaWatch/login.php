<?php 
session_start();
require_once "inc/config.php"; // uses $link from your config.php


// Redirect if already logged in
if (isset($_SESSION["loggedin"]) && $_SESSION["loggedin"] === true) {
    header("location: index.php");
    exit;
}
 // Meta Injections
  $title = "Login";
  $custom_desc = $org_desc;
  $custom_prev = $org_prev;
  // End Meta Injections
  include 'inc/head.php';

// Handle login
$error = "";
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $login_input = isset($_POST['login_input']) ? trim($_POST['login_input']) : '';
    $password = isset($_POST['password']) ? $_POST['password'] : '';

    if (empty($login_input) || empty($password)) {
        $error = "Please fill all fields to login.";
    } else {
        // Normalize phone starting with 0 to +256
        if (preg_match('/^0\d+$/', $login_input)) {
            $login_input = '+256' . substr($login_input, 1);
        }

        $stmt = $link->prepare("SELECT id, username, email, account_phone, password FROM users WHERE username=? OR email=? OR account_phone=? LIMIT 1");
        $stmt->bind_param("sss", $login_input, $login_input, $login_input);
        $stmt->execute();
        $stmt->store_result();

        if ($stmt->num_rows == 1) {
            $stmt->bind_result($id, $username, $email, $phone, $hashed_password);
            $stmt->fetch();

            if (password_verify($password, $hashed_password)) {
                $_SESSION["loggedin"] = true;
                $_SESSION["id"] = $id;
                $_SESSION["username"] = $username;

                header("location: index.php");
                exit;
            } else {
                $error = "Invalid password.";
            }
        } else {
            $error = "No account found with this username, email, or phone.";
        }
        $stmt->close();
    }
}
?>

<div class="form-container">
    <!-- Logo -->
    <div style="text-align:center; margin-bottom:20px;">
        <a href="home.php" class="logo">
            <img src="img/tulawatch-web.png" alt="TulaWatch Logo" style="max-width:180px;">
        </a>
    </div>

    <h2>Login to TulaWatch</h2>

    <?php if($error): ?>
        <div class="error"><?= htmlspecialchars($error) ?></div>
    <?php endif; ?>

    <form method="POST" action="">
        <input type="text" name="login_input" placeholder="Email, Username, or Phone" required>
        <div class="password-wrapper">
            <input type="password" name="password" id="password" placeholder="Password" required>
            <span class="toggle-eye" onclick="togglePassword()">👁</span>
        </div>
        <button type="submit">Login</button>
    </form>

    <p>Don't have an account? <a href="register.php">Register</a></p>
    <p style="text-align:center; margin-top:10px;">
        <a href="forgot-password.php" style="color:#ffdd57; text-decoration:underline;">
            Forgot Password?
        </a>
    </p>
</div>

<script>
function togglePassword() {
    var pwd = document.getElementById("password");
    pwd.type = pwd.type === "password" ? "text" : "password";
}
</script>

<style>
body {
    font-family: Arial, sans-serif;
    background: #0b1a33;
    color: white;
    display: flex;
    justify-content: center;
    align-items: center;
    min-height: 100vh;
    margin: 0;
}
.form-container {
    background: #13294b;
    padding: 30px;
    border-radius: 10px;
    width: 100%;
    max-width: 400px;
    box-shadow: 0px 0px 15px rgba(0,0,0,0.5);
    box-sizing: border-box;
}
.form-container h2 { text-align: center; margin-bottom: 20px; }
input {
    width: 100%;
    padding: 12px;
    margin: 10px 0;
    border: none;
    border-radius: 5px;
    background: #0b1a33;
    color: white;
    font-size: 16px;
    box-sizing: border-box;
}
input::placeholder { color: #a0c4ff; }
.password-wrapper { position: relative; }
.password-wrapper .toggle-eye {
    position: absolute;
    right: 12px;
    top: 50%;
    transform: translateY(-50%);
    cursor: pointer;
    color: #fff;
}
button {
    width: 100%;
    padding: 12px;
    background: #1f4068;
    border: none;
    border-radius: 5px;
    color: white;
    font-size: 16px;
    cursor: pointer;
    margin-top: 10px;
}
button:hover { background: #16335c; }
.error { color: #ff6b6b; text-align: center; margin-bottom: 10px; }
p { text-align: center; margin-top: 15px; }
a { color: #ffdd57; }
@media (max-width: 500px) {
    .form-container { padding: 20px; width: 90%; }
}
</style>
