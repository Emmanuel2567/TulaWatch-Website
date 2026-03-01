<?php
	include '../../inc/config.php';

// query to delete a record
$query = "DELETE FROM tula_series WHERE serie_id = '" . $_GET['v'] . "'";

if ($link->query($query) === TRUE) {
  // IF Sucess Redirect
  header("Location: ../series");
} else {
  echo "Error deleting record: " . $link->error;
}

$link->close();
?>