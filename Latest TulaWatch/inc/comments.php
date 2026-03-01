<?php

	require 'inc/config.php';
?>

<?php
// Check connection
if ($link === false) {
    die("ERROR: Could not connect. " . mysqli_connect_error());
}

// Handle comment submission
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if (isset($_POST["comment_text"])) {
        $username = $_POST["username"];
        $commentText = $_POST["comment_text"];
        $profilePhotoUrl = isset($_POST["profile_photo_url"]) ? $_POST["profile_photo_url"] : ''; // Assuming the profile photo URL is submitted
        $parentId = isset($_POST["parent_id"]) ? $_POST["parent_id"] : 0;

        // Insert comment into the database
        $insertSql = "INSERT INTO comments (username, comment_text, profile_photo_url, parent_id) VALUES ('$username', '$commentText', '$profilePhotoUrl', $parentId)";
        $conn->query($insertSql);
    } elseif (isset($_POST["action"])) {
        // Handle like or dislike action
        $action = $_POST["action"];
        $commentId = $_POST["comment_id"];
        $username = $_POST["username"];

        if ($action == "like") {
            $conn->query("INSERT INTO likes (comment_id, username) VALUES ($commentId, '$username')");
        } elseif ($action == "dislike") {
            $conn->query("INSERT INTO dislikes (comment_id, username) VALUES ($commentId, '$username')");
        }
    }

    // Redirect to avoid form resubmission on page refresh
    header("Location: ".$_SERVER['PHP_SELF']);
    exit();
}

// Function to fetch comments and replies from the database
function getComments($parent_id = 0) {
    global $conn;

    $comments = array();
    $result = $conn->query("SELECT * FROM comments WHERE parent_id = $parent_id ORDER BY created_at DESC");

    while ($row = $result->fetch_assoc()) {
        $row['replies'] = getComments($row['id']);
        $row['likes'] = getLikes($row['id']);
        $row['dislikes'] = getDislikes($row['id']);
        $comments[] = $row;
    }

    return $comments;
}

// Function to fetch likes for a comment
function getLikes($comment_id) {
    global $conn;

    $result = $conn->query("SELECT COUNT(*) as count FROM likes WHERE comment_id = $comment_id");
    $row = $result->fetch_assoc();

    return $row['count'];
}

// Function to fetch dislikes for a comment
function getDislikes($comment_id) {
    global $conn;

    $result = $conn->query("SELECT COUNT(*) as count FROM dislikes WHERE comment_id = $comment_id");
    $row = $result->fetch_assoc();

    return $row['count'];
}

// Function to format timestamps to a human-readable format
function formatDate($timestamp) {
    return date("F j, Y, g:i a", strtotime($timestamp));
}

// Fetch comments for display
$comments = getComments();

$conn->close();
?>

<!-- HTML for displaying comments -->
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Comment Section</title>
    <style>
        .comment {
            margin-bottom: 20px;
            border: 1px solid #ccc;
            padding: 10px;
        }

        .replies {
            margin-left: 20px;
        }

        .show-all-comments .replies {
            display: block;
        }

        .show-all-comments .toggle-replies {
            display: none;
        }
    </style>
</head>
<body>

    <!-- Display total comments and toggle button -->
    <div>
        <p>Total Comments: <?php echo count($comments); ?></p>
        <button id="toggleComments">Toggle All Comments</button>
    </div>

    <!-- Display comments -->
    <div id="commentsContainer">
        <?php foreach ($comments as $comment): ?>
            <div class="comment">
                <?php if (!empty($comment['profile_photo_url'])): ?>
                    <img src="<?php echo $comment['profile_photo_url']; ?>" alt="Profile Photo">
                <?php endif; ?>
                <strong><?php echo $comment["username"]; ?>:</strong>
                <p><?php echo $comment["comment_text"]; ?></p>
                <small data-original-timestamp="<?php echo $comment["created_at"]; ?>">
                    <?php echo formatDate($comment["created_at"]); ?>
                </small>
                
                <!-- Like and Dislike buttons -->
                <form method="post" action="<?php echo $_SERVER['PHP_SELF']; ?>">
                    <input type="hidden" name="action" value="like">
                    <input type="hidden" name="comment_id" value="<?php echo $comment['id']; ?>">
                    <input type="hidden" name="username" value="user123"> <!-- Replace with actual username -->
                    <button type="submit">Like (<?php echo $comment['likes']; ?>)</button>
                </form>
                <form method="post" action="<?php echo $_SERVER['PHP_SELF']; ?>">
                    <input type="hidden" name="action" value="dislike">
                    <input type="hidden" name="comment_id" value="<?php echo $comment['id']; ?>">
                    <input type="hidden" name="username" value="user123"> <!-- Replace with actual username -->
                    <button type="submit">Dislike (<?php echo $comment['dislikes']; ?>)</button>
                </form>
                
                <!-- Reply form -->
                <form method="post" action="<?php echo $_SERVER['PHP_SELF']; ?>">
                    <input type="hidden" name="parent_id" value="<?php echo $comment['id']; ?>">
                    <label for="username">Username:</label>
                    <input type="text" name="username" required>
                    <br>
                   <!-- <label for="profile_photo_url">Profile Photo URL:</label> -->
                   <!-- <input type="text" name="profile_photo_url" placeholder="Optional"> -->
                    <br>
                    <label for="comment_text">Reply:</label>
                    <textarea name="comment_text" required></textarea>
                    <br>
                    <button type="submit">Submit Reply</button>
                </form>

                <!-- Display replies recursively -->
                <div class="replies">
                    <?php foreach ($comment['replies'] as $reply): ?>
                        <div class="comment">
                            <?php if (!empty($reply['profile_photo_url'])): ?>
                                <img src="<?php echo $reply['profile_photo_url']; ?>" alt="Profile Photo">
                            <?php endif; ?>
                            <strong><?php echo $reply["username"]; ?>:</strong>
                            <p><?php echo $reply["comment_text"]; ?></p>
                            <small data-original-timestamp="<?php echo $reply["created_at"]; ?>">
                                <?php echo formatDate($reply["created_at"]); ?>
                            </small>
                        </div>
                    <?php endforeach; ?>
                    <?php if (!empty($comment['replies'])): ?>
                        <button class="toggle-replies">Toggle Replies</button>
                    <?php endif; ?>
                </div>
            </div>
        <?php endforeach; ?>
    </div>

    <script>
        // JavaScript to toggle comments
        document.addEventListener('DOMContentLoaded', function () {
            var commentsContainer = document.getElementById('commentsContainer');
            var toggleButton = document.getElementById('toggleComments');

            toggleButton.addEventListener('click', function () {
                commentsContainer.classList.toggle('show-all-comments');
            });

            // Toggle replies
            commentsContainer.addEventListener('click', function (event) {
                if (event.target.classList.contains('toggle-replies')) {
                    event.target.parentNode.classList.toggle('show-all-comments');
                }
            });
        });

        // JavaScript to update real-time date
        setInterval(function () {
            var timestamps = document.querySelectorAll('[data-original-timestamp]');
            timestamps.forEach(function (timestamp) {
                var originalTimestamp = timestamp.getAttribute('data-original-timestamp');
                var newDate = new Date(originalTimestamp);
                var formattedDate = newDate.toLocaleString();
                timestamp.innerHTML = formattedDate;
            });
        }, 1000); // Update every 1000 milliseconds (1 second)
    </script>
</body>
</html>
