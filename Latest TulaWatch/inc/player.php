<?php
// Formats
switch ($player_format) {
    case 'm3u8':
        $the_player = '
        <video id="player" playsinline controls data-poster="' . htmlspecialchars($content_poster) . '" preload="auto" autoplay>
            <source src="' . htmlspecialchars($content_stream) . '" type="application/x-mpegURL" size="1080">
        </video>';
        break;

    case 'iframe':
    case 'dailymotion':
        $the_player = '
        <div class="container-iframe" style="position: relative;">
            <iframe
                class="responsive-iframe"
                src="' . htmlspecialchars($content_stream) . '"
                style="border:none;width:100%;height:100%;"
                allowfullscreen
                allow="fullscreen"
                id="iframePlayer">
            </iframe>
            <button class="fullscreen-btn" onclick="toggleFullScreen(\'iframePlayer\')">
                <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" fill="white" viewBox="0 0 24 24">
                    <path d="M7 14H5v5h5v-2H7v-3zm12 3h-3v2h5v-5h-2v3zM7 7h3V5H5v5h2V7zm12 2V5h-5v2h3v3h2z"/>
                </svg>
            </button>
        </div>';
        break;

    case 'youtube':
        $the_player = '
        <div class="plyr__video-embed" id="player">
            <iframe src="' . htmlspecialchars($content_stream) . '?origin=https://plyr.io&amp;iv_load_policy=3&amp;modestbranding=1&amp;playsinline=1&amp;showinfo=0&amp;rel=0&amp;enablejsapi=1"
            allowfullscreen allowtransparency allow="autoplay"></iframe>
        </div>';
        break;

    case 'vimeo':
        $the_player = '
        <div class="plyr__video-embed" id="player" style="position: relative;">
            <iframe
                src="' . htmlspecialchars($content_stream) . '?loop=false&amp;byline=false&amp;portrait=false&amp;title=false&amp;speed=true&amp;transparent=0&amp;gesture=media"
                allowfullscreen allowtransparency allow="autoplay"
                id="vimeoPlayer">
            </iframe>
            <button class="fullscreen-btn" onclick="toggleFullScreen(\'vimeoPlayer\')">
                <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" fill="white" viewBox="0 0 24 24">
                    <path d="M7 14H5v5h5v-2H7v-3zm12 3h-3v2h5v-5h-2v3zM7 7h3V5H5v5h2V7zm12 2V5h-5v2h3v3h2z"/>
                </svg>
            </button>
        </div>';
        break;

    case 'mp4':
    default:
        $the_player = '
        <video controls data-poster="' . htmlspecialchars($content_poster) . '" crossorigin playsinline id="player" preload="auto" autoplay>
            <source src="' . htmlspecialchars($content_stream) . '" type="video/mp4" size="1080">
        </video>';
        break;
}

echo $the_player;
?>

<!-- Fullscreen JS -->
<script>
function toggleFullScreen(id) {
    const el = document.getElementById(id);
    if (!document.fullscreenElement &&
        !document.webkitFullscreenElement &&
        !document.mozFullScreenElement &&
        !document.msFullscreenElement) {
        if (el.requestFullscreen) {
            el.requestFullscreen();
        } else if (el.webkitRequestFullscreen) {
            el.webkitRequestFullscreen();
        } else if (el.mozRequestFullScreen) {
            el.mozRequestFullScreen();
        } else if (el.msRequestFullscreen) {
            el.msRequestFullscreen();
        }
    } else {
        if (document.exitFullscreen) {
            document.exitFullscreen();
        } else if (document.webkitExitFullscreen) {
            document.webkitExitFullscreen();
        } else if (document.mozCancelFullScreen) {
            document.mozCancelFullScreen();
        } else if (document.msExitFullscreen) {
            document.msExitFullscreen();
        }
    }
}
</script>

<!-- Minimal styling for icon-only fullscreen -->
<style>
.fullscreen-btn {
    position: absolute;
    bottom: 10px;
    right: 10px;
    z-index: 999;
    background: rgba(0, 0, 0, 0.6);
    border: none;
    border-radius: 6px;
    padding: 6px;
    cursor: pointer;
    opacity: 0.7;
    transition: opacity 0.3s ease;
}

.container-iframe:hover .fullscreen-btn,
.plyr__video-embed:hover .fullscreen-btn {
    opacity: 1;
}
</style>
