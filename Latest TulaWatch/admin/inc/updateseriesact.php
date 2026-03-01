<?php
$get_s_id =   $_GET["s"];
include '../../inc/config.php';


// Don't forget to properly escape your values before you send them to DB
// to prevent SQL injection attacks.

$serie_title = $link->real_escape_string($_POST['serie_title']);
$serie_desc = $link->real_escape_string($_POST['serie_desc']);
$serie_dob = $link->real_escape_string($_POST['serie_dob']);
$serie_vj = $link->real_escape_string($_POST['serie_vj']);
$serie_cover = $link->real_escape_string($_POST['serie_cover']);
$serie_genre = $link->real_escape_string($_POST['serie_genre']);
$series_type = $link->real_escape_string($_POST['series_type']);
$is_trans = $link->real_escape_string($_POST['is_trans']);

 $query = "UPDATE `tula_series` SET `serie_title` = '$serie_title', `serie_desc` = '$serie_desc', `serie_dob` = '$serie_dob', `serie_vj` = '$serie_vj', `serie_cover` = '$serie_cover', `serie_genre` = '$serie_genre', `series_type` = '$series_type', `is_trans` = '$is_trans' WHERE `serie_id` = '" . $get_s_id . "';";

$link->query($query);
$link->close();
header("Location: ../series.php");



?>