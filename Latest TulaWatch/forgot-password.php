<?php
session_start();
require_once "inc/config.php";

// Meta Injections
include 'inc/meta_defaults.php';
$title = "Forgot Password";
$custom_desc = $org_desc;
$custom_prev = $org_prev;
// End Meta Injections
include 'inc/head.php';

$message = "";
$step = 1; // Step 1: ask for email/phone, Step 2: reset password

// Step 1: User submits email or phone
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['input'])) {
    $input = trim($_POST['input']);

    if (!empty($input)) {
        $is_email = filter_var($input, FILTER_VALIDATE_EMAIL);
        $normalized_input = $input;

        if (!$is_email && preg_match('/^0\d+$/', $input)) {
            $normalized_input = '+256' . substr($input, 1);
        }

        $stmt = $link->prepare("SELECT id, username, email, account_phone FROM users WHERE email=? OR account_phone=? LIMIT 1");
        $stmt->bind_param("ss", $normalized_input, $normalized_input);
        $stmt->execute();
        $stmt->store_result();

        if ($stmt->num_rows > 0) {
            $stmt->bind_result($id, $username, $email, $phone);
            $stmt->fetch();

            $reset_code = rand(100000, 999999);
            $_SESSION['reset_code'] = $reset_code;
            $_SESSION['reset_user'] = $id;
            $_SESSION['reset_method'] = $is_email ? 'email' : 'phone';
            $_SESSION['username_reset'] = $username;

            if ($is_email) {
                $subject = "TulaWatch Password Reset";
                $message_email = "Hello $username,\n\nYour password reset code is: $reset_code\n\nSent from TulaWatch Support Team.";
                $headers = "From: support@tulawatch.com\r\n";
                mail($email, $subject, $message_email, $headers);
                $message = "<p class='success'>✅ Reset code sent to your email: $email</p>";
            } else {
                $wa_msg = urlencode("Hello $username, your TulaWatch password reset code is: $reset_code");
                $wa_link = "https://wa.me/" . preg_replace('/[^0-9]/', '', $phone) . "?text=$wa_msg";
                $message = "<p class='success'>✅ Reset code generated. Send it via WhatsApp: 
                            <a href='$wa_link' target='_blank'>Click here</a></p>";
            }

            $step = 2; // move to reset password step
        } else {
            $message = $is_email 
                ? "<p class='error'>❌ User not found with this email.</p>"
                : "<p class='error'>❌ User not found with this phone number.</p>";
        }
        $stmt->close();
    } else {
        $message = "<p class='error'>⚠️ Please enter your email or phone.</p>";
    }
}

// Step 2: User submits new password
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['reset_code'], $_POST['new_password'])) {
    $entered_code = trim($_POST['reset_code']);
    $new_password = $_POST['new_password'];

    if (!empty($entered_code) && !empty($new_password) && isset($_SESSION['reset_code'], $_SESSION['reset_user'])) {
        if ($entered_code == $_SESSION['reset_code']) {
            $hashed_password = password_hash($new_password, PASSWORD_DEFAULT);
            $stmt = $link->prepare("UPDATE users SET password=? WHERE id=?");
            $stmt->bind_param("si", $hashed_password, $_SESSION['reset_user']);

            if ($stmt->execute()) {
                unset($_SESSION['reset_user'], $_SESSION['reset_code'], $_SESSION['reset_method'], $_SESSION['username_reset']);
                
                if (!isset($_SESSION['user_id'])) {
                    header("Location: login.php");
                    exit();
                }
            } else {
                $message = "<p class='error'>❌ Failed to reset password. Try again later.</p>";
                $step = 2;
            }
            $stmt->close();
        } else {
            $message = "<p class='error'>❌ Invalid reset code.</p>";
            $step = 2;
        }
    } else {
        $message = "<p class='error'>⚠️ Please fill all fields.</p>";
        $step = 2;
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
    display: flex;
    flex-direction: column;
    align-items: center;
}
.form-container h2 { text-align: center; margin-bottom: 20px; }
.logo { text-align:center; margin-bottom:20px; }
.logo img { max-width:180px; height:auto; }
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
.success { color: #57ff9e; text-align: center; margin-bottom: 10px; }
.error { color: #ff6b6b; text-align: center; margin-bottom: 10px; }
p { text-align: center; margin-top: 15px; }
a { color: #ffdd57; text-decoration: none; }
a:hover { text-decoration: underline; }
@media (max-width: 500px) { .form-container { padding: 20px; width: 90%; } }
</style>

<div class="form-container">
  <!-- Logo -->
  <a href="home.php" class="logo">
    <img src="img/tulawatch-web.png" alt="TulaWatch Logo">
  </a>

  <h2>Forgot / Reset Password</h2>

  <?php if (!empty($message)) echo $message; ?>

  <?php if ($step == 1): ?>
    <form method="post" action="">
      <input type="text" name="input" placeholder="Enter Email or Phone" required>
      <button type="submit">Reset Password</button>
    </form>
  <?php elseif ($step == 2): ?>
    <form method="post" action="">
      <input type="text" name="reset_code" placeholder="Enter Reset Code" required>
      <div class="password-wrapper">
        <input type="password" name="new_password" id="new_password" placeholder="New Password" required>
        <span class="toggle-eye" onclick="togglePassword()">👁</span>
      </div>
      <button type="submit">Reset Password</button>
    </form>
  <?php endif; ?>

  <p><a href="login.php">Back to Login</a></p>
</div>

<script>
function togglePassword() {
    var pwd = document.getElementById("new_password");
    pwd.type = pwd.type === "password" ? "text" : "password";
}
</script>
