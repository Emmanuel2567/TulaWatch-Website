<?php
header('Content-Type: application/json');
date_default_timezone_set('Africa/Kampala');

require 'inc/config.php';

if(empty($_GET['v'])){
    echo json_encode(['error' => 'No channel specified']);
    exit;
}

$livetv_id = mysqli_real_escape_string($link, $_GET['v']);
$current_time = date('H:i'); // Current Kampala time in 24h format

// Fetch programs for this channel
$query = "SELECT * FROM tula_tv_programs WHERE livetv_id = '$livetv_id' ORDER BY start_time ASC";
$programs = [];
if($result = $link->query($query)){
    while($row = $result->fetch_assoc()){
        $programs[] = [
            'title' => $row['title'],
            'desc'  => $row['description'],
            'start_time' => $row['start_time'],
            'end_time'   => $row['end_time']
        ];
    }
    $result->free();
}

// Determine current and upcoming programs
$current_program = null;
$upcoming_programs = [];

foreach($programs as $prog){
    if($current_time >= $prog['start_time'] && $current_time < $prog['end_time']){
        $current_program = $prog;
    } elseif($prog['start_time'] > $current_time){
        $upcoming_programs[] = $prog;
    }
}

// Optional: Fetch live viewers count (if you track in tula_tv)
$viewer_count = 0;
$query2 = "SELECT tv_views FROM tula_tv WHERE livetv_id = '$livetv_id' LIMIT 1";
if($res2 = $link->query($query2)){
    if($row2 = $res2->fetch_assoc()){
        $viewer_count = (int)$row2['tv_views'];
    }
}

// Return JSON
echo json_encode([
    'current_program' => $current_program,
    'upcoming_programs' => $upcoming_programs,
    'current_viewers' => $viewer_count
]);
