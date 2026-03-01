<?php
require_once "inc/config.php";
date_default_timezone_set('Africa/Kampala'); // Uganda time

// Your existing functions:
function usernameExists($username) {
    global $link;
    $sql = "SELECT id FROM users WHERE username = ?";
    if ($stmt = mysqli_prepare($link, $sql)) {
        mysqli_stmt_bind_param($stmt, "s", $username);
        mysqli_stmt_execute($stmt);
        mysqli_stmt_store_result($stmt);
        $exists = mysqli_stmt_num_rows($stmt) > 0;
        mysqli_stmt_close($stmt);
        return $exists;
    }
    return false;
}

function phoneExists($phone) {
    global $link;
    $sql = "SELECT id FROM users WHERE account_phone = ?";
    if ($stmt = mysqli_prepare($link, $sql)) {
        mysqli_stmt_bind_param($stmt, "s", $phone);
        mysqli_stmt_execute($stmt);
        mysqli_stmt_store_result($stmt);
        $exists = mysqli_stmt_num_rows($stmt) > 0;
        mysqli_stmt_close($stmt);
        return $exists;
    }
    return false;
}

function emailExists($email) {
    global $link;
    $sql = "SELECT id FROM users WHERE email = ?";
    if ($stmt = mysqli_prepare($link, $sql)) {
        mysqli_stmt_bind_param($stmt, "s", $email);
        mysqli_stmt_execute($stmt);
        mysqli_stmt_store_result($stmt);
        $exists = mysqli_stmt_num_rows($stmt) > 0;
        mysqli_stmt_close($stmt);
        return $exists;
    }
    return false;
}

// New helper functions to support profile and payments:

// Get user by ID (returns associative array or null)
function getUserById($userId) {
    global $link;
    $sql = "SELECT id, username, email, first_name, last_name, account_phone, profile_image, sub_days FROM users WHERE id = ?";
    if ($stmt = mysqli_prepare($link, $sql)) {
        mysqli_stmt_bind_param($stmt, "i", $userId);
        mysqli_stmt_execute($stmt);
        $result = mysqli_stmt_get_result($stmt);
        $user = $result->fetch_assoc();
        mysqli_stmt_close($stmt);
        return $user ?: null;
    }
    return null;
}

// Update user profile details (username, email, first name, last name, phone)
function updateUserProfile($userId, $username, $email, $firstName, $lastName, $phone) {
    global $link;
    $sql = "UPDATE users SET username = ?, email = ?, first_name = ?, last_name = ?, account_phone = ? WHERE id = ?";
    if ($stmt = mysqli_prepare($link, $sql)) {
        mysqli_stmt_bind_param($stmt, "sssssi", $username, $email, $firstName, $lastName, $phone, $userId);
        $success = mysqli_stmt_execute($stmt);
        mysqli_stmt_close($stmt);
        return $success;
    }
    return false;
}

// Update user password securely (hashed)
function updateUserPassword($userId, $newPassword) {
    global $link;
    $hashedPassword = password_hash($newPassword, PASSWORD_DEFAULT);
    $sql = "UPDATE users SET password = ? WHERE id = ?";
    if ($stmt = mysqli_prepare($link, $sql)) {
        mysqli_stmt_bind_param($stmt, "si", $hashedPassword, $userId);
        $success = mysqli_stmt_execute($stmt);
        mysqli_stmt_close($stmt);
        return $success;
    }
    return false;
}

// Update user profile image path
function updateUserProfileImage($userId, $imagePath) {
    global $link;
    $sql = "UPDATE users SET profile_image = ? WHERE id = ?";
    if ($stmt = mysqli_prepare($link, $sql)) {
        mysqli_stmt_bind_param($stmt, "si", $imagePath, $userId);
        $success = mysqli_stmt_execute($stmt);
        mysqli_stmt_close($stmt);
        return $success;
    }
    return false;
}

// Get payment history for a user (returns array)
function getUserPaymentHistory($userId) {
    global $link;
    $payments = [];
    $sql = "SELECT * FROM payments WHERE user_id = ? ORDER BY payment_date DESC";
    if ($stmt = mysqli_prepare($link, $sql)) {
        mysqli_stmt_bind_param($stmt, "i", $userId);
        mysqli_stmt_execute($stmt);
        $result = mysqli_stmt_get_result($stmt);
        while ($row = $result->fetch_assoc()) {
            $payments[] = $row;
        }
        mysqli_stmt_close($stmt);
    }
    return $payments;
}



/**
 * Get current program for a TV channel
 * @param int $livetv_id
 * @param mysqli $link
 * @return array|null
 */
function get_current_tv_program($livetv_id, $link) {
    $now = date('Y-m-d H:i:s');
    $stmt = $link->prepare("SELECT * FROM tula_tv_programs WHERE livetv_id=? AND start_time<=? AND end_time>=? LIMIT 1");
    $stmt->bind_param('iss', $livetv_id, $now, $now);
    $stmt->execute();
    $result = $stmt->get_result();
    return $result->fetch_assoc() ?: null;
}

/**
 * Get today's schedule for a TV channel
 * @param int $livetv_id
 * @param mysqli $link
 * @return array
 */
function get_today_schedule($livetv_id, $link) {
    $stmt = $link->prepare("SELECT * FROM tula_tv_programs WHERE livetv_id=? AND DATE(start_time)=CURDATE() ORDER BY start_time ASC");
    $stmt->bind_param('i', $livetv_id);
    $stmt->execute();
    $result = $stmt->get_result();
    return $result->fetch_all(MYSQLI_ASSOC);
}

/**
 * Get next N days schedule for a TV channel
 * @param int $livetv_id
 * @param int $days
 * @param mysqli $link
 * @return array
 */
function get_next_days_schedule($livetv_id, $days, $link) {
    $stmt = $link->prepare("SELECT * FROM tula_tv_programs WHERE livetv_id=? AND DATE(start_time)=? ORDER BY start_time ASC");
    $schedule = [];
    for ($i = 1; $i <= $days; $i++) {
        $day = date('Y-m-d', strtotime("+$i days"));
        $stmt->bind_param('is', $livetv_id, $day);
        $stmt->execute();
        $result = $stmt->get_result();
        $schedule[$day] = $result->fetch_all(MYSQLI_ASSOC);
    }
    return $schedule;
}

/**
 * Get live viewers for a TV channel
 * @param int $livetv_id
 * @param mysqli $link
 * @return int
 */
function get_live_viewers($livetv_id, $link) {
    $stmt = $link->prepare("SELECT tv_views FROM tula_tv WHERE livetv_id=?");
    $stmt->bind_param('i', $livetv_id);
    $stmt->execute();
    $result = $stmt->get_result();
    $row = $result->fetch_assoc();
    return intval($row['tv_views'] ?? 0);
}

/**
 * Get full live info in JSON format
 * @param int $livetv_id
 * @param mysqli $link
 * @return string JSON
 */
function get_live_tv_json($livetv_id, $link) {
    $current = get_current_tv_program($livetv_id, $link);
    $viewers = get_live_viewers($livetv_id, $link);

    $data = [
        'current_program' => $current ? [
            'title' => $current['program_title'],
            'desc' => $current['program_desc'],
            'start_time' => $current['start_time'],
            'end_time' => $current['end_time']
        ] : null,
        'current_viewers' => $viewers,
        'status' => $current ? 'live' : 'offline'
    ];

    return json_encode($data);
}
?>
