<?php
$targetID =   $_GET["targetID"];
$targetIDFieldName =   $_GET["targetIDFieldName"];
$targetMysqlTable =   $_GET["targetMysqlTable"];
$targetRowName =   $_GET["targetRowName"];

include '../../inc/config.php';
// Coonect to imgBB to upload


// Don't forget to properly escape your values before you send them to DB
// to prevent SQL injection attacks.

$field1 = $link->real_escape_string($_POST['img_url']);

$query = "UPDATE $targetMysqlTable SET $targetRowName = '$field1' WHERE $targetIDFieldName = $targetID;";

$link->query($query);
$link->close();

header("Location: ../index.php");
?>