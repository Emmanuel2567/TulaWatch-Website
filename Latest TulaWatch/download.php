<?php
$file = $_GET['address'];
$get_file_name = $_GET['file_name'];

// Get video duration using ffmpeg
$command = "ffmpeg -i $file 2>&1 | grep 'Duration' | cut -d ' ' -f 4 | sed s/,//";
$duration = shell_exec($command);

// Set appropriate Content-Type for a video file
header("Content-Type: video/mp4");
header("Content-Disposition: attachment; filename=$get_file_name");

// Output video file
readfile($file);

// Output video length
echo "Video Duration: $duration";

exit();
?>
