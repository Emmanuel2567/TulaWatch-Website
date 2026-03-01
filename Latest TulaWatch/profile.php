<?php
session_start();
require 'inc/config.php';

// Handle AJAX profile image upload BEFORE any HTML output
if($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_FILES['profile_image'])){
    header('Content-Type: application/json');

    $user_id = $_SESSION['id'] ?? null;
    if(!$user_id){
        echo json_encode(['error'=>'User not logged in']);
        exit;
    }

    $file = $_FILES['profile_image'];
    $allowed = ['jpg','jpeg','png','gif'];
    $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
    $upload_dir = __DIR__ . "/uploads/profiles/";

    if(!is_dir($upload_dir)) mkdir($upload_dir, 0755, true);

    if($file['error'] !== 0){
        echo json_encode(['error'=>'Upload failed with code '.$file['error']]);
        exit;
    }

    if(!in_array($ext, $allowed)){
        echo json_encode(['error'=>'Invalid file type. Only JPG, JPEG, PNG, GIF allowed.']);
        exit;
    }

    $filename = "profile_".$user_id."_".time().".".$ext;
    $target_file = $upload_dir.$filename;

    if(!move_uploaded_file($file['tmp_name'], $target_file)){
        echo json_encode(['error'=>'Failed to move uploaded file. Check folder permissions.']);
        exit;
    }

    $db_path = "uploads/profiles/".$filename;
    $stmt = $link->prepare("UPDATE users SET profile_image=? WHERE id=?");
    $stmt->bind_param("si",$db_path,$user_id);
    if(!$stmt->execute()){
        echo json_encode(['error'=>'Database update failed: '.$stmt->error]);
        exit;
    }
    $stmt->close();

    echo json_encode(['success'=>'Profile updated successfully!', 'image'=>$db_path]);
    exit;
}

// ----------------------- PAGE RENDERING -----------------------
$title = "Profile"; 
$custom_desc = $org_desc;
$custom_prev = $org_prev;

include 'inc/head.php';


if(!isset($_SESSION["loggedin"]) || $_SESSION["loggedin"] !== true){
    header("location: login.php");
    exit;
}

$user_id = $_SESSION['id'];
$pass_message = "";

// Handle password reset
if($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['new_password'], $_POST['confirm_password'])){
    $new_password = trim($_POST['new_password']);
    $confirm_password = trim($_POST['confirm_password']);

    if($new_password !== $confirm_password){
        $pass_message = "Passwords do not match.";
    } elseif(strlen($new_password) < 6){
        $pass_message = "Password must be at least 6 characters.";
    } else {
        $hashed = password_hash($new_password, PASSWORD_DEFAULT);
        $stmt = $link->prepare("UPDATE users SET password=? WHERE id=?");
        $stmt->bind_param("si",$hashed,$user_id);
        if($stmt->execute()){
            $pass_message = "Password reset successfully!";
        } else {
            $pass_message = "Password reset failed.";
        }
        $stmt->close();
    }
}

// Fetch user info
$stmt = $link->prepare("SELECT username, first_name, last_name, account_phone, profile_image, sub_days FROM users WHERE id = ?");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$stmt->bind_result($username, $first_name, $last_name, $account_phone, $profile_image, $sub_days);
$stmt->fetch();
$stmt->close();

$display_name = trim($first_name . ' ' . $last_name);
if (empty($display_name)) $display_name = $username;

// Convert subscription expiry to timestamp
$expiry_timestamp = strtotime($sub_days);
?>

<!-- ----------------------- PROFILE PAGE HTML ----------------------- -->
<style>
body { margin:0; font-family: Arial, sans-serif; background:#0b1a33; color:#fff; }
.profile-container { max-width:900px; width:95%; margin:calc(60px + 1px) auto 2rem auto; padding:1.5rem; background:#13294b; border-radius:12px; box-sizing:border-box; z-index:2; position:relative; }
.profile-header { display:flex; align-items:center; gap:1rem; flex-wrap:wrap; z-index:2; }
.profile-header img { width:120px; height:120px; border-radius:50%; object-fit:cover; border:4px solid #fff; background:#fff; }
.profile-header h2 { margin:0; font-size:1.5rem; word-break: break-word; }
.profile-header input { display:none; }
.profile-header label { margin-top:10px; display:inline-block; padding:6px 12px; background:#ffdd57; color:#000; border-radius:6px; cursor:pointer; font-weight:bold; }
.sub-status { margin:1rem 0; padding:10px; border-radius:6px; background:#1f4068; display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; }
.sub-status span { font-weight:bold; margin-bottom:5px; }
.sub-status a.renew-btn { color:#ffdd57 !important; text-decoration:none; font-weight:bold; }
#message { margin-top:1rem; padding:10px; border-radius:6px; display:none; }
#message.success { background:#4CAF50; color:#fff; }
#message.error { background:#ff4d4d; color:#fff; }
.profile-details { margin-top:1rem; z-index:2; }
input.password-input{ padding:8px; width:100%; border-radius:6px; border:none; color:#000; background:#cce0ff; }
input.password-input::placeholder { color:#0b1a8c; opacity:1; }
.password-wrapper{ position:relative; margin-bottom:10px; }
.show-password { cursor:pointer; position:absolute; right:10px; top:50%; transform:translateY(-50%); }
.pass-message { margin-top:10px; padding:8px; border-radius:6px; }
.pass-message.success { background:#4CAF50; color:#fff; }
.pass-message.error { background:#ff4d4d; color:#fff; }
button.logout, button.reset-pass { margin-top:10px; padding:10px 20px; border:none; border-radius:6px; background:#1f4068; color:white; cursor:pointer; width:100%; max-width:200px; }
button.logout:hover, button.reset-pass:hover { background:#16335c; }
.profile-container input, .profile-container textarea { color:#000; }
</style>

<div class="profile-container">
    <div class="profile-header">
        <img id="profile-img" src="<?= htmlspecialchars($profile_image ?: 'img/avatar.svg') ?>?<?= time() ?>" alt="Profile Image">
        <div>
            <h2><?= htmlspecialchars($display_name) ?></h2>
            <input type="file" id="profile_input" name="profile_image" accept="image/*">
            <label for="profile_input">Change Photo</label>
            <div id="message"></div>
        </div>
    </div>

    <div class="sub-status">
        <span id="sub-status-text"></span>
        <a href="pay.php" class="renew-btn">Renew Now</a>
    </div>

    <div class="profile-details">
        <p><strong>First Name:</strong> <?= htmlspecialchars($first_name) ?></p>
        <p><strong>Last Name:</strong> <?= htmlspecialchars($last_name) ?></p>
        <p><strong>Phone:</strong> <?= htmlspecialchars($account_phone) ?></p>
        <p><strong>Username:</strong> <?= htmlspecialchars($username) ?></p>
        <a href="profile_edit.php" style="color:#ffdd57;">Edit other profile info</a>
    </div>

    <!-- Reset Password Section -->
    <div style="margin-top:20px;">
        <h3 style="margin-bottom:10px;">Reset Password</h3>
        <form method="POST">
            <div class="password-wrapper">
                <input type="password" class="password-input" id="new_password" name="new_password" placeholder="New Password" required>
                <span class="show-password" onclick="togglePassword('new_password')">👁️</span>
            </div>
            <div class="password-wrapper">
                <input type="password" class="password-input" id="confirm_password" name="confirm_password" placeholder="Confirm Password" required>
                <span class="show-password" onclick="togglePassword('confirm_password')">👁️</span>
            </div>
            <button type="submit" class="reset-pass">Reset Password</button>
        </form>
        <?php if($pass_message): ?>
            <div class="pass-message <?= strpos($pass_message,'successfully')!==false ? 'success':'error' ?>">
                <?= htmlspecialchars($pass_message) ?>
            </div>
        <?php endif; ?>
    </div>

    <button class="logout" onclick="window.location.href='inc/signout.php'">Log Out</button>
</div>

<script>
// Subscription Countdown
const expiryTimestamp = <?= $expiry_timestamp ?>;
const subStatusText = document.getElementById('sub-status-text');

function updateCountdown() {
    const now = Math.floor(Date.now() / 1000);
    let diff = expiryTimestamp - now;
    let statusText = '';

    if(diff >= 0){
        let days = Math.floor(diff / 86400);
        let hours = Math.floor((diff % 86400) / 3600);
        let minutes = Math.floor((diff % 3600) / 60);
        let seconds = diff % 60;
        statusText = `Active: ${days}d ${hours}h ${minutes}m ${seconds}s remaining`;
    } else {
        diff = Math.abs(diff);
        let days = Math.floor(diff / 86400);
        let hours = Math.floor((diff % 86400) / 3600);
        let minutes = Math.floor((diff % 3600) / 60);
        let seconds = diff % 60;
        statusText = `Expired ${days}d ${hours}h ${minutes}m ${seconds}s ago`;
    }

    subStatusText.textContent = statusText;
}
updateCountdown();
setInterval(updateCountdown, 1000);

// Toggle password visibility
function togglePassword(id){
    const input = document.getElementById(id);
    input.type = input.type === "password" ? "text" : "password";
}

// AJAX profile upload
document.getElementById('profile_input').addEventListener('change', function(){
    const file = this.files[0];
    if(!file) return;

    const reader = new FileReader();
    reader.onload = function(e){
        document.getElementById('profile-img').src = e.target.result;
    };
    reader.readAsDataURL(file);

    const formData = new FormData();
    formData.append('profile_image', file);

    const messageDiv = document.getElementById('message');
    messageDiv.style.display='none';

    fetch('profile.php', { method:'POST', body:formData })
    .then(res => res.json())
    .then(data=>{
        if(data.success){
            messageDiv.textContent = data.success;
            messageDiv.className='success';
            messageDiv.style.display='block';
            document.getElementById('profile-img').src = data.image+'?'+new Date().getTime();
        } else {
            messageDiv.textContent = data.error;
            messageDiv.className='error';
            messageDiv.style.display='block';
        }
    })
    .catch(err=>{
        messageDiv.textContent='Upload failed.';
        messageDiv.className='error';
        messageDiv.style.display='block';
    });
});
</script>
