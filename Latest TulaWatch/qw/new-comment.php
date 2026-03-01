<?php
session_start();
require_once '../inc/config.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $comment_text = trim($_POST['comment_text']);
    $comment_user_id = intval($_POST['comment_user_id']);
    $comment_content_id = intval($_POST['comment_content_id']);
    $comment_content_type = $_POST['comment_content_type'];

    if (!empty($comment_text) && in_array($comment_content_type, ['tv', 'movie', 'serie_ep'])) {
        $stmt = $link->prepare("INSERT INTO comments (comment_text, comment_user_id, comment_content_id, comment_content_type) VALUES (?, ?, ?, ?)");
        $stmt->bind_param("siis", $comment_text, $comment_user_id, $comment_content_id, $comment_content_type);
        $stmt->execute();
    }
}

// Redirect back to the referring page
header('Location: ' . $_SERVER['HTTP_REFERER']);
exit;
