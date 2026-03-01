<?php include '../../inc/config.php';
// Upload video
$target_dir = "../../uploads/";
$target_file = $target_dir . basename($_FILES["form__video-upload"]["name"]);
$uploadOk = 1;
$imageFileType = strtolower(pathinfo($target_file,PATHINFO_EXTENSION));

// if everything is ok, try to upload file
{
  if (move_uploaded_file($_FILES["form__video-upload"]["tmp_name"], $target_file)) {
    echo "The file ". htmlspecialchars( basename( $_FILES["form__video-upload"]["name"])). " and";
  } else {
    echo "Sorry, there was an error uploading your file.";
  }
} 
// Upload cover
$target_dir = "../../img/posters/";
$target_file = $target_dir . basename($_FILES["form__img-upload"]["name"]);
$uploadOk = 1;
$imageFileType = strtolower(pathinfo($target_file,PATHINFO_EXTENSION));

// if everything is ok, try to upload file
{
  if (move_uploaded_file($_FILES["form__img-upload"]["tmp_name"], $target_file)) {
    echo "file ". htmlspecialchars( basename( $_FILES["form__img-upload"]["name"])). " have been uploaded.";
  } else {
    echo "Sorry, there was an error uploading your file.";
  }
}  

// Don't forget to properly escape your values before you send them to DB
// to prevent SQL injection attacks.

$field1 = $_FILES["form__img-upload"]["name"];
$field1series = $link->real_escape_string($_POST['content_cover']);
$field2 = $link->real_escape_string($_POST['content_title']);
$field3 = $link->real_escape_string($_POST['content_desc']);
$field4 = $link->real_escape_string($_POST['content_type']);
$field5 = $link->real_escape_string($_POST['content_dob']);
$field6 = $link->real_escape_string($_POST['content_rtime']);
$field7 = $link->real_escape_string($_POST['quality']);
$field8 = $link->real_escape_string($_POST['genre']);
$field9 = $_FILES["form__video-upload"]["name"];
$field10 = $link->real_escape_string($_POST['streamlink']);
$field11 = $link->real_escape_string($_POST['series_id']);

$query = "INSERT INTO content (content_cover, content_cover, content_title, content_desc, content_type, content_dob, content_rtime, content_quality, genre, content_video, streamlink, seriesid)
          	 VALUES ('{$field1}','{$field1series}','{$field2}','{$field3}','{$field4}','{$field5}','{$field6}','{$field7}','{$field8}','{$field9}','{$field10}','{$field11}')";

$link->query($query);
$link->close();



header("Location: ../index.php");
?>