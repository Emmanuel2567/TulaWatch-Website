<?php
$targetID =   $_GET["targetID"];
$targetIDFieldName =   $_GET["targetIDFieldName"];
$targetMysqlTable =   $_GET["targetMysqlTable"];
$targetRowName =   $_GET["targetRowName"];

include '../../inc/config.php';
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

$fileURL = $_FILES["form__img-upload"]["name"];

// Don't forget to properly escape your values before you send them to DB
// to prevent SQL injection attacks.

$field1 = $fileURL;

$query = "UPDATE $targetMysqlTable SET $targetRowName = '$field1' WHERE $targetIDFieldName = $targetID;";

$link->query($query);
$link->close();

header("Location: ../index.php");
?>