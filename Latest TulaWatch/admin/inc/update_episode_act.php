<?php
$get_ep_id =   $_GET["ep_id"];
$get_serie_id =   $_GET["serie_id"];
include '../../inc/config.php';


// Don't forget to properly escape your values before you send them to DB
// to prevent SQL injection attacks.

$ep_no = $link->real_escape_string($_POST['ep_no']);
$ep_format = $link->real_escape_string($_POST['ep_format']);
$ep_src = $link->real_escape_string($_POST['ep_src']);
$ep_cover = $link->real_escape_string($_POST['ep_cover']);


 $query = "UPDATE `serie_episodes` SET `ep_no` = '$ep_no', `ep_format` = '$ep_format', `ep_src` = '$ep_src', `ep_cover` = '$ep_cover' WHERE `ep_id` = '" . $get_ep_id . "';";

$link->query($query);
$link->close();
header("Location: ../list_episodes.php?serie_id=$get_serie_id");
?>