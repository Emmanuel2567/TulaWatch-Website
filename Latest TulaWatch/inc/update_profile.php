<!-- update_profile.php -->
<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $targetDir = "profile_images/";
    $targetFile = $targetDir . basename($_FILES["profile_image"]["name"]);
    $uploadOk = 1;
    $imageFileType = strtolower(pathinfo($targetFile, PATHINFO_EXTENSION));

    $check = getimagesize($_FILES["profile_image"]["tmp_name"]);
    if ($check === false) {
        $uploadOk = 0;
    }

    if ($_FILES["profile_image"]["size"] > 500000) {
        echo "Sorry, your file is too large.";
        $uploadOk = 0;
    }

    if ($imageFileType != "jpg" && $imageFileType != "jpeg" && $imageFileType != "png") {
        echo "Sorry, only JPG, JPEG, and PNG files are allowed.";
        $uploadOk = 0;
    }

    if ($uploadOk) {
        move_uploaded_file($_FILES["profile_image"]["tmp_name"], $targetFile);

        // Connect to the database
        $pdo = new PDO("mysql:host=localhost;dbname=u413488595_tulawatch", "u413488595_tulawatch", "");

        // Get the user ID (replace with your authentication logic)
        $userId = 123;

        // Update the user's profile image path in the database
        $profileImagePath = $targetFile;
        $stmt = $pdo->prepare("UPDATE users SET profile_image = :profile_image WHERE id = :user_id");
        $stmt->bindParam(':profile_image', $profileImagePath);
        $stmt->bindParam(':user_id', $userId);
        $stmt->execute();

        echo "Profile image updated successfully!";
    } else {
        echo "Sorry, there was an error uploading your file.";
    }
}
?>
