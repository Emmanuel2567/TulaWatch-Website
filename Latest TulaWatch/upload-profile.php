<?php
session_start();
require 'inc/config.php';
header('Content-Type: application/json');

// Check logged in
$user_id = $_SESSION['id'] ?? null;
if(!$user_id){
    echo json_encode(['error'=>'User not logged in']);
    exit;
}

// Check file
if(!isset($_FILES['profile_image']) || $_FILES['profile_image']['error'] === UPLOAD_ERR_NO_FILE){
    echo json_encode(['error'=>'No file uploaded']);
    exit;
}

$file = $_FILES['profile_image'];
$allowed = ['jpg','jpeg','png','gif'];
$ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
$upload_dir = __DIR__ . "/uploads/profiles/";

// Ensure folder exists
if(!is_dir($upload_dir) && !mkdir($upload_dir, 0755, true)){
    echo json_encode(['error'=>'Failed to create upload directory']);
    exit;
}

// Validate file
if(!in_array($ext, $allowed)){
    echo json_encode(['error'=>'Invalid file type. Only JPG, JPEG, PNG, GIF allowed.']);
    exit;
}

// Move file
$filename = "profile_".$user_id."_".time().".".$ext;
$target_file = $upload_dir.$filename;
if(!move_uploaded_file($file['tmp_name'], $target_file)){
    echo json_encode(['error'=>'Failed to move uploaded file. Check folder permissions.']);
    exit;
}

// Delete old profile image
$stmt = $link->prepare("SELECT profile_image FROM users WHERE id=?");
$stmt->bind_param("i",$user_id);
$stmt->execute();
$stmt->bind_result($old_image);
$stmt->fetch();
$stmt->close();
if($old_image && file_exists(__DIR__.'/'.$old_image)){
    @unlink(__DIR__.'/'.$old_image);
}

// Update DB
$db_path = "uploads/profiles/".$filename;
$stmt = $link->prepare("UPDATE users SET profile_image=? WHERE id=?");
$stmt->bind_param("si", $db_path, $user_id);
if(!$stmt->execute()){
    echo json_encode(['error'=>'Database update failed: '.$stmt->error]);
    exit;
}
$stmt->close();

echo json_encode(['success'=>'Profile updated successfully!', 'image'=>$db_path]);
exit;
?>
