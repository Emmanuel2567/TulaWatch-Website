<?php 

// First get current subscription days variable from Mysql row sub_days
$query = "SELECT sub_days FROM users WHERE id='" . $_SESSION['id'] . "'";
if ($result = $link->query($query)) {
    while ($row = $result->fetch_assoc()) {
      $sub_days = $row["sub_days"];
	 } } 
	 // Start checking balance
  $exp_date="$sub_days";
    $today_date=date('Y/m/d');
      // Convert normal date to PHP strtotime() Function
        $expiry = strtotime($exp_date);
          $today = strtotime($today_date);

        // Compare using the IF logic
        if ($today>$expiry) {
          // Get number of days by multiplying
          $diff=$today-$expiry;
          // Convert to normal date
          $remainingdays_normalformat=abs(floor($diff / (60 * 60 * 24)));
          // Echo
          header("Location: pay");
        }
        else {
          // Get number of days by multiplying
          $diff=$today-$expiry;
          // Convert to normal date
          $remainingdays_normalformat=abs(floor($diff / (60 * 60 * 24)));
          // Echo 1          echo "Product still active";
          // Echo 2           echo "<br> DAYS REMAINING are " .$remainingdays_normalformat;
        }

        

 ?>