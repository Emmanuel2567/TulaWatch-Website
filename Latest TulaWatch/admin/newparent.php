<?php include '../../extend/config.php';
// Upload cover
$target_dir = "../../data/img/posters/";
$target_file = $target_dir . basename($_FILES["form__img-upload"]["name"]);
$uploadOk = 1;
$imageFileType = strtolower(pathinfo($target_file,PATHINFO_EXTENSION));

// if everything is ok, try to upload file
{
  if (move_uploaded_file($_FILES["form__img-upload"]["tmp_name"], $target_file)) {
    echo "The file ". htmlspecialchars( basename( $_FILES["form__img-upload"]["name"])). " has been uploaded.";
  } else {
    echo "Sorry, there was an error uploading your file.";
  }
}  

// Don't forget to properly escape your values before you send them to DB
// to prevent SQL injection attacks.

$field1 = $_FILES["form__img-upload"]["name"];
$field2 = $link->real_escape_string($_POST['content_title']);
$field3 = $link->real_escape_string($_POST['content_desc']);
$field4 = $link->real_escape_string($_POST['content_dob']);
$field5 = $link->real_escape_string($_POST['episode_count']);

$query = "INSERT INTO series (content_cover, content_title, content_desc, content_dob, episode_count)
          			   VALUES ('{$field1}','{$field2}','{$field3}','{$field4}','{$field5}')";

$link->query($query);
$link->close();



header("Location: ../series.php");
?>