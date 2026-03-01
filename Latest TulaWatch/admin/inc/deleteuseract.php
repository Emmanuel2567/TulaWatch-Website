<?php
	include '../../inc/config.php';

// query to delete a record
$query = "DELETE FROM users WHERE id = '" . $_GET['userid'] . "'";

if ($link->query($query) === TRUE) {
  // IF Sucess Redirect
  header("Location: ../users");
} else {
  echo "Error deleting record: " . $link->error;
}

$link->close();
?>