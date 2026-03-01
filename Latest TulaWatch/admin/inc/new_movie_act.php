<?php include '../../inc/config.php';

// Don't forget to properly escape your values before you send them to DB
// to prevent SQL injection attacks.

$field1 = $link->real_escape_string($_POST['movie_title']);
$field2 = $link->real_escape_string($_POST['movie_desc']);
$field3 = $link->real_escape_string($_POST['movie_quality']);
$field4 = $link->real_escape_string($_POST['movie_vj']);
$field5 = $link->real_escape_string($_POST['movie_format']);

$query = "INSERT INTO tula_movies (movie_title, movie_desc, movie_quality, movie_vj, movie_format)
          	 VALUES ('{$field1}','{$field2}','{$field3}','{$field4}','{$field5}')";

$link->query($query);
$link->close();



header("Location: ../movies.php");
?>