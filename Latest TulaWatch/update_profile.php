<?php
    // Meta Injections
    include 'inc/meta_defaults.php';
    $title = "Update Profile";
    $custom_desc = $org_desc;
    $custom_prev = $org_prev;
    // End Meta Injections
    include 'inc/head.php';
?>
<body>
	<!-- header (hidden style) -->
	<?php include 'inc/header.php'; ?>
	<!-- end header -->

	<!-- head -->
	<?php include 'inc/breadcrumb.php'; ?>
	<!-- end head -->

<?php
// update_profile.php

include include "./inc/config.php";; // Include the database connection file

session_start();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Handle file upload

    // ... (Existing code for file upload)

    if (move_uploaded_file($_FILES["profile_image"]["tmp_name"], $profile_image)) {
        // Update the user's profile photo path in the database
        $username = $_SESSION['profile_image'];
        $profileImagePath = $profile_image;

        // Update the database
        $sql = "UPDATE users SET profile_image = '$profile_image' WHERE username = '$user_id'";
        $result = mysqli_query($conn, $sql);

        if ($result) {
            echo "Profile image has been updated.";
        } else {
            // Handle database error
            echo "Error updating profile image: " . mysqli_error($query);
        }
    } else {
        // Handle file upload error
        echo '<p style="color: white;">Sorry, there was an error uploading your profile photo.</p>';

    }
}
?>

