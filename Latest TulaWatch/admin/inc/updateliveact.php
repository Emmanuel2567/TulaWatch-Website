<?php
$v =   $_GET["v"];
include '../../inc/config.php';


// Don't forget to properly escape your values before you send them to DB
// to prevent SQL injection attacks.

$field1 = $link->real_escape_string($_POST['livetv_title']);
$field2 = $link->real_escape_string($_POST['livetv_quality']);
$field3 = $link->real_escape_string($_POST['streamlink']);
$field4 = $link->real_escape_string($_POST['livetv_desc']);
$field5 = $link->real_escape_string($_POST['livetv_format']);

 $query = "UPDATE `tula_tv` SET `livetv_title` = '$field1', `livetv_quality` = '$field2', `streamlink` = '$field3', `livetv_desc` = '$field4', `livetv_format` = '$field5' WHERE `livetv_id` = '" . $v . "';";

$link->query($query);
$link->close();

header("Location: ../livetv.php");
?>