<?php include '../../inc/config.php';
// Don't forget to properly escape your values before you send them to DB
// to prevent SQL injection attacks.
$serie_title = $link->real_escape_string($_POST['serie_title']);
$serie_desc = $link->real_escape_string($_POST['serie_desc']);
$serie_vj = $link->real_escape_string($_POST['serie_vj']);
$serie_cover = $link->real_escape_string($_POST['serie_cover']);
$serie_dob = $link->real_escape_string($_POST['serie_dob']);
$serie_genre = $link->real_escape_string($_POST['serie_genre']);

$query = "INSERT INTO tula_series (serie_title, serie_desc, serie_vj, serie_cover, serie_dob, serie_genre)
          			   VALUES ('{$serie_title}','{$serie_desc}','{$serie_vj}','{$serie_cover}','{$serie_dob}', '{$serie_genre}')";

$link->query($query);
$link->close();



header("Location: ../series.php");
?>