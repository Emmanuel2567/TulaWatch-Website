<?php
$get_serie_id =   $_GET["serie_id"];
include '../../inc/config.php';
// Don't forget to properly escape your values before you send them to DB
// to prevent SQL injection attacks.

$ep_no = $link->real_escape_string($_POST['ep_no']);
$lc_serie_id = $link->real_escape_string($_POST['lc_serie_id']);
$ep_cover = $link->real_escape_string($_POST['ep_cover']);
$ep_src = $link->real_escape_string($_POST['ep_src']);
$ep_format = $link->real_escape_string($_POST['ep_format']);

$query = "INSERT INTO serie_episodes (ep_no, lc_serie_id, ep_cover, ep_src, ep_format)
          	 VALUES ('{$ep_no}','{$lc_serie_id}','{$ep_cover}','{$ep_src}','{$ep_format}')";

$link->query($query);
$link->close();
header("Location: ../list_episodes.php?serie_id=$get_serie_id");
?>