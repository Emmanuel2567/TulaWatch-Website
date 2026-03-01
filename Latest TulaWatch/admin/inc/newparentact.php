<?php include '../../inc/config.php';
// Don't forget to properly escape your values before you send them to DB
// to prevent SQL injection attacks.
$content_cover = "https://i.ibb.co/YB25ff1/2cd43b.png";
$content_title = $link->real_escape_string($_POST['content_title']);
$field3 = $link->real_escape_string($_POST['content_desc']);
$field4 = $link->real_escape_string($_POST['content_dob']);
$field5 = $link->real_escape_string($_POST['episode_count']);
$field6 = $link->real_escape_string($_POST['genre']);

$query = "INSERT INTO series (content_cover, content_title, content_desc, content_dob, episode_count, genre)
          			   VALUES ('{$content_cover}','{$content_title}','{$field3}','{$field4}','{$field5}', '{$genre}')";

$link->query($query);
$link->close();



header("Location: ../series.php");
?>