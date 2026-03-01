<?php
$v =   $_GET["v"];
include '../../inc/config.php';


// Don't forget to properly escape your values before you send them to DB
// to prevent SQL injection attacks.

$field1 = $link->real_escape_string($_POST['movie_title']);
$field2 = $link->real_escape_string($_POST['movie_desc']);
$field3 = $link->real_escape_string($_POST['movie_vj']);
$field5 = $link->real_escape_string($_POST['movie_src']);
$field6 = $link->real_escape_string($_POST['movie_format']);
$is_trans = $link->real_escape_string($_POST['is_trans']);
$genre = $link->real_escape_string($_POST['genre']);


 $query = "UPDATE `tula_movies` SET `movie_title` = '$field1', `movie_desc` = '$field2', `movie_vj` = '$field3', `movie_src` = '$field5', `movie_format` = '$field6', `is_trans` = '$is_trans', `genre` = '$genre' WHERE `movie_id` = '" . $v . "';";

$link->query($query);
$link->close();
header("Location: ../movies.php");

?>