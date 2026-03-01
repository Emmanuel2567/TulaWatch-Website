<?php include '../../inc/config.php';

// Don't forget to properly escape your values before you send them to DB
// to prevent SQL injection attacks.

$field1 = "demo";
$field2 = $link->real_escape_string($_POST['livetv_title']);
$field3 = $link->real_escape_string($_POST['livetv_desc']);
$field4 = $link->real_escape_string($_POST['livetv_quality']);
$field5 = $link->real_escape_string($_POST['livetv_format']);
$field6 = $link->real_escape_string($_POST['streamlink']);

$query = "INSERT INTO tula_tv (livetv_cover, livetv_title, livetv_desc, livetv_quality, livetv_format, streamlink)
          	 VALUES ('{$field1}','{$field2}','{$field3}','{$field4}','{$field5}','{$field6}')";

$link->query($query);
$link->close();



header("Location: ../livetv.php");
?>