<?php
// Meta Injections
include 'inc/meta_defaults.php';
$title = "Edit Profile";
$custom_desc = $org_desc;
$custom_prev = $org_prev;
// End Meta Injections
include 'inc/head.php';
?>
    
  </header>
<!-- profile_edit.php -->
<form action="inc/upload.php" method="post" enctype="multipart/form-data">
    <label for="profile_image"><h2 style="color: white;">Profile Image:</h2></label>
    <input type="file" name="profile_image" accept="image/*">
    <input type="submit" value="Upload">
</form>

<!-- New Section -->
<section>
    <h3 style="color: white;">Coming Soon:</h3>
    <p style="color:white;">We are working upon this feature on TulaWatch & once its done, we shall inform you on our social media platforms.Thanks for choosing TulaWatch</p>
</section>

<?php include 'inc/footer.php'; ?>

