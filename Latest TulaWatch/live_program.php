<?php
require 'inc/functions.php';

$livetv_id = intval($_GET['v'] ?? 0);
if ($livetv_id) {
    header('Content-Type: application/json');
    echo get_live_tv_json($livetv_id, $link);
    exit;
}
echo json_encode(['error' => 'TV channel not found']);
