<?php
include 'inc/variables.php';
require 'inc/config.php';

session_start();
if (empty($_GET['Ch']) && empty($_GET['ch'])) {
    header("Location: search");
    exit;
}
$get_tv_id = isset($_GET['Ch']) ? $_GET['Ch'] : $_GET['ch'];
$get_tv_id = mysqli_real_escape_string($link, $get_tv_id);

// Fetch TV details
$query = "SELECT * FROM tula_tv WHERE livetv_id = '$get_tv_id'";
if ($result = $link->query($query)) {
    if ($row = $result->fetch_assoc()) {
        $livetv_id      = (int)$row["livetv_id"];
        $livetv_cover   = $row["livetv_cover"];
        $livetv_title   = $row["livetv_title"];
        $livetv_format  = $row["livetv_format"];
        $livetv_quality = $row["livetv_quality"];
        $livetv_desc    = $row["livetv_desc"];
        $streamlink     = $row["streamlink"];
        $counter        = (int)$row['tv_views'];

        $title       = $livetv_title;
        $custom_desc = $livetv_desc;
        $custom_prev = $livetv_cover;

        $plus_counter = $counter + 1;
        $link->query("UPDATE tula_tv SET tv_views = '$plus_counter' WHERE livetv_id = '$get_tv_id'");
    }
    $result->free();
} else {
    header("Location: search");
    exit;
}

if(!isset($_SESSION["loggedin"]) || $_SESSION["loggedin"] !== true){
    header("location:login");
    exit;
}

require 'inc/check_subscription.php';
require 'inc/head.php';

date_default_timezone_set('Africa/Kampala');
$tz = new DateTimeZone('Africa/Kampala');
$now = new DateTime('now', $tz);
$today = $now->format('Y-m-d');

// Fetch programs for today
$dayOfWeek = $now->format('l');
$epg = [];
$currentProgram = null;
$nextProgram = null;

if ($stmt = $link->prepare("
    SELECT program_title, program_desc, start_time, end_time
    FROM tula_tv_programs
    WHERE livetv_id = ? AND day_of_week = ?
    ORDER BY start_time ASC
")) {
    $stmt->bind_param("is", $livetv_id, $dayOfWeek);
    $stmt->execute();
    $res = $stmt->get_result();
    while ($r = $res->fetch_assoc()) {
        $epg[] = $r;
    }
    $stmt->close();
}

// Determine current & next program
foreach ($epg as $idx => $p) {
    $pStart = new DateTime("$today {$p['start_time']}", $tz);
    $pEnd   = new DateTime("$today {$p['end_time']}", $tz);

    if ($now >= $pStart && $now < $pEnd) {
        $currentProgram = $p;
        if (isset($epg[$idx+1])) $nextProgram = $epg[$idx+1];
        break;
    }

    if ($now < $pStart && $nextProgram === null) {
        $nextProgram = $p;
    }
}
?>
<body>
<?php include 'inc/header.php'; ?>

<section class="section section--head section--head-fixed section--gradient">
    <div class="section__bg" data-bg="<?= htmlspecialchars($livetv_cover); ?>"></div>
    <div class="container">
        <div class="article">
            <div class="row">

                <!-- Video player -->
                <div class="col-12 col-xl-12">
                    <?php
                        $player_format  = $livetv_format;
                        $content_stream = $streamlink;
                        $content_poster = $livetv_cover;
                        include 'inc/player.php';
                    ?>
                </div>

                <!-- Live/EPG box -->
                <div class="col-12 mt-3">
                    <div id="live-info" style="background:#111; color:#fff; border-radius:12px; padding:16px;">
                        <h3>You are watching <?= htmlspecialchars($livetv_title); ?></h3>
                        <div style="display:flex; gap:20px; flex-wrap:wrap;">
                            <span class="categories__item">Live</span>
                            <span class="categories__item"><?= htmlspecialchars($livetv_quality); ?></span>
                            <span class="categories__item">Viewers: <?= number_format($plus_counter); ?></span>
                        </div>

                        <div style="margin-top:14px;">
                            <?php if ($currentProgram): ?>
                                <div style="padding:12px; border:1px solid #2a2a2a; border-radius:10px; background:#162a16;">
                                    <strong><span style="background:red; color:#fff; padding:2px 8px; border-radius:4px;">Now Live:</span></strong>
                                    <div><?= htmlspecialchars($currentProgram['program_title']); ?>
                                        <?php if (!empty($currentProgram['program_desc'])) echo " — ".htmlspecialchars($currentProgram['program_desc']); ?>
                                    </div>
                                    <div>
                                        <?= (new DateTime("$today {$currentProgram['start_time']}", $tz))->format('h:i A'); ?> – <?= (new DateTime("$today {$currentProgram['end_time']}", $tz))->format('h:i A'); ?>
                                    </div>
                                </div>
                            <?php else: ?>
                                <div style="padding:12px; border:1px solid #2a2a2a; border-radius:10px;">
                                    <strong><span style="background:red; color:#fff; padding:2px 8px; border-radius:4px;">Now Live:</span></strong> No scheduled program at this exact time.
                                </div>
                            <?php endif; ?>

                            <?php if ($nextProgram): ?>
                                <div style="margin-top:10px; padding:12px; border:1px solid #2a2a2a; border-radius:10px;">
                                    <strong>Next:</strong>
                                    <div><?= htmlspecialchars($nextProgram['program_title']); ?>
                                        <?php if (!empty($nextProgram['program_desc'])) echo " — ".htmlspecialchars($nextProgram['program_desc']); ?>
                                    </div>
                                    <div>
                                        <?= (new DateTime("$today {$nextProgram['start_time']}", $tz))->format('h:i A'); ?> – <?= (new DateTime("$today {$nextProgram['end_time']}", $tz))->format('h:i A'); ?>
                                    </div>
                                </div>
                            <?php endif; ?>
                        </div>

                        <!-- Today's EPG list -->
                        <div style="margin-top:16px;">
                            <h4>Today’s Schedule (<?= $now->format('l, F j, Y'); ?>)</h4>
                            <?php if (count($epg)): ?>
                                <div style="border:1px solid #2a2a2a; border-radius:10px; max-height:400px; overflow-y:auto;">
                                    <?php foreach ($epg as $p):
                                        $pStart = new DateTime("$today {$p['start_time']}", $tz);
                                        $pEnd   = new DateTime("$today {$p['end_time']}", $tz);
                                        $isCurrent = ($now >= $pStart && $now < $pEnd);
                                    ?>
                                        <div style="display:flex; gap:12px; padding:10px 12px; border-bottom:1px solid #2a2a2a; <?= $isCurrent ? 'background:#162a16;' : '' ?>">
                                            <div style="min-width:120px; font-weight:700; color:#ffcc00;">
                                                <?= $pStart->format('h:i A'); ?> – <?= $pEnd->format('h:i A'); ?>
                                            </div>
                                            <div>
                                                <div style="font-weight:600;">
                                                    <?= htmlspecialchars($p['program_title']); ?>
                                                    <?php if ($isCurrent): ?>
                                                        <span style="margin-left:8px; padding:2px 8px; font-size:12px; border-radius:999px; background:#22c55e; color:#000; font-weight:700;">LIVE</span>
                                                    <?php endif; ?>
                                                </div>
                                                <?php if (!empty($p['program_desc'])): ?>
                                                    <div style="color:#cfcfcf; font-size:14px;"><?= htmlspecialchars($p['program_desc']); ?></div>
                                                <?php endif; ?>
                                            </div>
                                        </div>
                                    <?php endforeach; ?>
                                </div>
                            <?php else: ?>
                                <div style="padding:12px; border:1px solid #2a2a2a; border-radius:10px; color:#cfcfcf;">
                                    No EPG found for today for this channel.
                                </div>
                            <?php endif; ?>
                        </div>
                        
                        <!-- Comments Section -->
                        <div style="margin-top:24px;">
                            <?php
                                $content_id = $get_tv_id;
                                $content_title = $livetv_title;
                                $content_type = "tv";
                                include 'inc/load_comments.php';
                            ?>
                        </div>

                    </div>
                </div>
                <!-- End Live/EPG box -->

            </div>
        </div>
    </div>
</section>

<?php include 'inc/footer.php'; ?>
