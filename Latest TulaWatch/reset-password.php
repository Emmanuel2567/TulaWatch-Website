<?php
session_start();
require_once "inc/config.php";

// Meta Injections
include 'inc/meta_defaults.php';
$title = "Reset Password";
$custom_desc = $org_desc;
$custom_prev = $org_prev;
// End Meta Injections
include 'inc/head.php';

$message = "";
$info_message = "";

// Make sure we have a reset user from forgot-password
if (!isset($_SESSION['reset_user']) || !isset($_SESSION['reset_code']) || !isset($_SESSION['reset_method'])) {
    header("Location: forgot-password.php");
    exit();
}

// Get user details
$reset_user_id = $_SESSION['reset_user'];
$reset_method = $_SESSION['reset_method'];

$stmt = $link->prepare("SELECT username, email, account_phone FROM users WHERE id=? LIMIT 1");
$stmt->bind_param("i", $reset_user_id);
$stmt->execute();
$stmt->bind_result($username, $email, $phone);
$stmt->fetch();
$stmt->close();

// Show message about code being sent
if ($reset_method === 'email') {
    $info_message = "✅ Reset code has been sent to your email: $email";
} else {
    $info_message = "✅ Reset code has been sent to your WhatsApp number: $phone";
}

// Handle form submission
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $entered_code = trim($_POST['reset_code']);
    $new_password = $_POST['new_password'];
    $confirm_password = $_POST['confirm_password'];

    if (empty($entered_code) || empty($new_password) || empty($confirm_password)) {
        $message = "<p class='error'>⚠️ Please fill all fields.</p>";
    } elseif ($entered_code != $_SESSION['reset_code']) {
        $message = "<p class='error'>❌ Invalid reset code.</p>";
    } elseif ($new_password !== $confirm_password) {
        $message = "<p class='error'>❌ Passwords do not match.</p>";
    } else {
        // Update password
        $hashed_password = password_hash($new_password, PASSWORD_DEFAULT);
        $stmt = $link->prepare("UPDATE users SET password=? WHERE id=?");
        $stmt->bind_param("si", $hashed_password, $reset_user_id);
        if ($stmt->execute()) {
            $message = "<p class='success'>✅ Password successfully reset. Redirecting to login...</p>";

            // Clear reset session variables
            unset($_SESSION['reset_user'], $_SESSION['reset_code'], $_SESSION['reset_method']);

            header("refresh:3;url=login.php");
            exit();
        } else {
            $message = "<p class='error'>❌ Failed to reset password. Try again later.</p>";
        }
        $stmt->close();
    }
}
?>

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
.success { color: #57ff9e; text-align: center; margin-bottom: 10px; }
.error { color: #ff6b6b; text-align: center; margin-bottom: 10px; }
.info { color: #ffdd57; text-align: center; margin-bottom: 15px; }
p { text-align: center; margin-top: 15px; }
a { color: #ffdd57; text-decoration: none; }
a:hover { text-decoration: underline; }
@media (max-width: 500px) { .form-container { padding: 20px; width: 90%; } }
</style>

<div class="form-container">
  <h2>Reset Password</h2>

  <?php 
    if (!empty($info_message)) echo "<p class='info'>$info_message</p>";
    if (!empty($message)) echo $message;
  ?>

  <form method="post" action="">
    <input type="text" name="reset_code" placeholder="Enter Reset Code" required>
    <input type="password" name="new_password" placeholder="New Password" required>
    <input type="password" name="confirm_password" placeholder="Confirm New Password" required>
    <button type="submit">Reset Password</button>
  </form>

  <p><a href="login.php">Back to Login</a></p>
</div>
