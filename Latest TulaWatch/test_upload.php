<?php
ini_set('display_errors',1);
error_reporting(E_ALL);

$user_id = 1; // your test user id
$upload_dir = $_SERVER['DOCUMENT_ROOT'] . "/uploads/profiles/";

if(!is_dir($upload_dir)) mkdir($upload_dir, 0755, true);

if(isset($_FILES['profile_image'])){
    $file = $_FILES['profile_image'];
    echo '<pre>';
    print_r($file); // see all details
    echo '</pre>';

    $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
    $filename = "profile_".$user_id."_".time().".".$ext;
    $target = $upload_dir.$filename;

    if(move_uploaded_file($file['tmp_name'], $target)){
        echo "File uploaded successfully to: ".$target;
    } else {
        echo "Failed to move uploaded file.";
        echo "Writable folder? ".(is_writable($upload_dir)?'Yes':'No');
        echo " tmp_name: ".$file['tmp_name'];
        echo " target: ".$target;
    }
} else {
    echo '<form method="post" enctype="multipart/form-data">
            <input type="file" name="profile_image" required>
            <button type="submit">Upload</button>
          </form>';
}
