<?php
include '../../inc/config.php';
date_default_timezone_set('Africa/Kampala');

// Get livetv_id from POST or GET
$livetv_id = isset($_POST['livetv_id']) ? (int)$_POST['livetv_id'] : (isset($_GET['v']) ? (int)$_GET['v'] : 0);
if ($livetv_id <= 0) die("Invalid channel ID.");

// Arrays from POST
$program_ids    = $_POST['program_id'] ?? [];
$day_of_week    = $_POST['day_of_week'] ?? [];
$program_title  = $_POST['program_title'] ?? [];
$program_desc   = $_POST['program_desc'] ?? [];
$start_time     = $_POST['start_time'] ?? [];
$end_time       = $_POST['end_time'] ?? [];

$today = date('Y-m-d');

foreach ($program_title as $i => $title) {
    $title = trim($title);
    if (empty($title)) continue; // Skip empty rows

    $pid   = isset($program_ids[$i]) ? (int)$program_ids[$i] : 0;
    $day   = $day_of_week[$i] ?? '';
    $desc  = $program_desc[$i] ?? '';
    $start = $start_time[$i] ?? '00:00';
    $end   = $end_time[$i] ?? '00:00';

    // Format datetime
    $start_dt = $today . ' ' . $start . ':00';
    $end_dt   = $today . ' ' . $end . ':00';

    if ($pid > 0) {
        // Update existing program
        $stmt = $link->prepare("UPDATE tula_tv_programs SET day_of_week=?, program_title=?, program_desc=?, start_time=?, end_time=? WHERE id=? AND livetv_id=?");
        $stmt->bind_param("ssssiii", $day, $title, $desc, $start_dt, $end_dt, $pid, $livetv_id);
        $stmt->execute();
        $stmt->close();
    } else {
        // Insert new program
        $stmt = $link->prepare("INSERT INTO tula_tv_programs (livetv_id, day_of_week, program_title, program_desc, start_time, end_time) VALUES (?, ?, ?, ?, ?, ?)");
        $stmt->bind_param("isssss", $livetv_id, $day, $title, $desc, $start_dt, $end_dt);
        $stmt->execute();
        $stmt->close();
    }
}

// Redirect back to the same TV edit page
header("Location: ../edit-livetv.php?v=$livetv_id");
exit;
?>
