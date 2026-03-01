<?php include 'config.php';


// Don't forget to properly escape your values before you send them to DB
// to prevent SQL injection attacks.

$field1 = $link->real_escape_string($_POST['username']);
$field2 = $link->real_escape_string($_POST['first_name']);
$field3 = $link->real_escape_string($_POST['last_name']);
$field4 = $link->real_escape_string($_POST['account_phone']);


 $query = "UPDATE `users` SET `username` = '$field1', `first_name` = '$field2', `last_name` = '$field3', `account_phone` = '$field4' WHERE `users`.`id` = '" . $_GET['userid'] . "';";

$link->query($query);
$link->close();
header("Location: ../profile");



?>