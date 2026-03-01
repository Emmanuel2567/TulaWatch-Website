<?php
	if (empty($_GET['v'])) {
	header("Location : search");
	exit;
}
$get_movie_id =   $_GET["v"];

require 'inc/config.php';

// Social Meta
$query = "SELECT * FROM tula_movies WHERE movie_id='" . $get_movie_id . "'";
if ($result = $link->query($query)) {
		while ($row = $result->fetch_assoc()) {
			// Meta Injections
			$title = $row["movie_title"];
			$custom_desc = $row["movie_desc"];
			$custom_prev = $row["movie_cover"];
  		// End Meta Injections

			} $result->free(); }
// End Social Meta

// Initialize the session
session_start();
 
// Check if the user is logged in, if not then redirect him to login page
if(!isset($_SESSION["loggedin"]) || $_SESSION["loggedin"] !== true){
    header("location: login");
    exit;
}

$title = "$title";
require 'inc/check_subscription.php';
require 'inc/head.php';
?>

<body>
	<!-- header (hidden style) -->
	<?php include 'inc/header.php'; ?>
	<!-- end header -->

	<!-- details -->
	<?php
	$query = "SELECT * FROM tula_movies WHERE movie_id='" . $get_movie_id . "'";
	echo '
        <section class="section section--head section--head-fixed section--gradient">';
	if ($result = $link->query($query)) {
		while ($row = $result->fetch_assoc()) {
			$movie_id = $row["movie_id"];
			$movie_cover = $row["movie_cover"];
			$movie_title = $row["movie_title"];
			$movie_desc = $row["movie_desc"];
			$movie_vj = $row["movie_vj"];
			$movie_quality = $row["movie_quality"];
			$movie_format = $row["movie_format"];
			$movie_src = $row["movie_src"];

			// Formats
			switch ($movie_format) {
				case "m3u8":
					$the_player = "<video id=player playsinline controls data-poster=$movie_cover preload=auto autoplay>
	<source src=$movie_src type=application/x-mpegURL size=1080>

	</video>";
					break;
				case "fluid_mp4":
					$the_player = "<video id=player fluidPlayer>
    <source src=$movie_src type=video/mp4 size=1080>
</video>";
					break;
				case "iframe_src":
					$the_player = "<div class=container-iframe>
	<iframe class=responsive-iframe src=$movie_src style=border:none;></iframe>
	</div>";
					break;
				case "youtube":
					$the_player = "<div class=plyr__video-embed id=player>
	<iframe src=$movie_src?origin=https://plyr.io&amp;iv_load_policy=3&amp;modestbranding=1&amp;playsinline=1&amp;showinfo=0&amp;rel=0&amp;enablejsapi=1
	allowfullscreen allowtransparency allow=autoplay></iframe>
	</div>";
					break;
				case "dailymotion":
					$the_player = "<div class=container-iframe>
	<iframe class=responsive-iframe src=$movie_src style=border:none;></iframe>
	</div>";
					break;
				case "vimeo":
					$the_player = "<div class=plyr__video-embed id=player>
	<iframe src=$movie_src?loop=false&amp;byline=false&amp;portrait=false&amp;title=false&amp;speed=true&amp;transparent=0&amp;gesture=media
	allowfullscreen allowtransparency allow=autoplay></iframe>
	</div>";
					break;
				case "mp4":
					$the_player = "<video controls crossorigin playsinline id=player  preload=auto autoplay>
	<source src=$movie_src type=video/mp4 size=1080>
	</video>";
					break;
				case "mp3":
					$the_player = "<audio id=player controls>
	<source src=$movie_src type=audio/mp3 />
	</audio>";
					break;
				default:
					$the_player = "<video controls data-poster=$movie_cover crossorigin playsinline id=player  preload=auto autoplay>
	<!-- Video files -->
	<source src=$movie_src type=video/mp4 size=1080>
	</video>";
			}



			echo ' <div class="section__bg" data-bg="' . $movie_cover . '"></div>
		<div class="container">
			<!-- article -->
			<div class="article">
				<div class="row">

					<div class="col-12 col-xl-12">
							' . $the_player . '
							<track kind="captions" label="English" srclang="en" src="https://cdn.plyr.io/static/demo/View_From_A_Blue_Moon_Trailer-HD.en.vtt"
							    default>
							<track kind="captions" label="Français" srclang="fr" src="https://cdn.plyr.io/static/demo/View_From_A_Blue_Moon_Trailer-HD.fr.vtt">

						</video>
					</div>
					<!-- end video player -->
					
					<---Download Button to be put here-->

					
					<div class="col-12 col-xl-8">
						<!-- download & categories -->
					<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
						<div class="categories">
							<h3 class="categories__title">You are watching ' . $movie_title . '</h3>
							<a href="#" class="categories__item">' . $movie_vj . '</a>
							<a href="#" class="categories__item">' . $movie_quality . '</a>
						</div>';
		}
		$result->free();
	} ?>
	<!-- end categories -->

	<!-- share -->
	<div class="share">
		<h3 class="share__title">Share</h3>
		<a href="https://www.facebook.com/sharer/sharer.php?u=<?php echo $current_url;?>" class="share__link share__link--fb" target="_blank"><svg width="9" height="17" viewBox="0 0 9 17" fill="none" xmlns="http://www.w3.org/2000/svg">
				<path d="M5.56341 16.8197V8.65888H7.81615L8.11468 5.84663H5.56341L5.56724 4.43907C5.56724 3.70559 5.63693 3.31257 6.69042 3.31257H8.09873V0.5H5.84568C3.1394 0.5 2.18686 1.86425 2.18686 4.15848V5.84695H0.499939V8.6592H2.18686V16.8197H5.56341Z" />
			</svg> share</a>
		<a href="https://twitter.com/share?text=Enjoy movies and live tv on tulawatch&url=<?php echo $current_url;?>" class="share__link share__link--tw" target="_blank"><svg width="16" height="12" viewBox="0 0 16 12" fill="none" xmlns="http://www.w3.org/2000/svg">
				<path d="M7.55075 3.19219L7.58223 3.71122L7.05762 3.64767C5.14804 3.40404 3.47978 2.57782 2.06334 1.1902L1.37085 0.501686L1.19248 1.01013C0.814766 2.14353 1.05609 3.34048 1.843 4.14552C2.26269 4.5904 2.16826 4.65396 1.4443 4.38914C1.19248 4.3044 0.972149 4.24085 0.951164 4.27263C0.877719 4.34677 1.12953 5.31069 1.32888 5.69202C1.60168 6.22165 2.15777 6.74068 2.76631 7.04787L3.28043 7.2915L2.67188 7.30209C2.08432 7.30209 2.06334 7.31268 2.12629 7.53512C2.33613 8.22364 3.16502 8.95452 4.08833 9.2723L4.73884 9.49474L4.17227 9.8337C3.33289 10.321 2.34663 10.5964 1.36036 10.6175C0.888211 10.6281 0.5 10.6705 0.5 10.7023C0.5 10.8082 1.78005 11.4014 2.52499 11.6344C4.75983 12.3229 7.41435 12.0264 9.40787 10.8506C10.8243 10.0138 12.2408 8.35075 12.9018 6.74068C13.2585 5.88269 13.6152 4.315 13.6152 3.56293C13.6152 3.07567 13.6467 3.01212 14.2343 2.42953C14.5805 2.09056 14.9058 1.71983 14.9687 1.6139C15.0737 1.41264 15.0632 1.41264 14.5281 1.59272C13.6362 1.91049 13.5103 1.86812 13.951 1.39146C14.2762 1.0525 14.6645 0.438131 14.6645 0.258058C14.6645 0.22628 14.5071 0.279243 14.3287 0.374576C14.1398 0.480501 13.7202 0.639389 13.4054 0.734722L12.8388 0.914795L12.3247 0.565241C12.0414 0.374576 11.6427 0.162725 11.4329 0.0991699C10.8978 -0.0491255 10.0794 -0.0279404 9.59673 0.14154C8.2852 0.618204 7.45632 1.84694 7.55075 3.19219Z" />
			</svg> tweet</a>
		<a href="https://api.whatsapp.com/send?text=Enjoy movies and live tv on <?php echo $current_url;?>" class="share__link share__link--vk" target="_blank"><svg version="1.1" id="Layer_1" xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" x="0px" y="0px" width="25px" height="15px" viewBox="0 0 16 9" enable-background="new 0 0 16 9" xml:space="preserve">
				<g id="whatsApp-12_1_" target="_blank">
					<path fill="#FFFFFF" d="M3.45,9.141l0.642-2.348C2.844,4.625,3.589,1.855,5.756,0.606c2.169-1.249,4.938-0.504,6.188,1.664
							c1.248,2.167,0.503,4.938-1.664,6.187C9.592,8.853,8.813,9.062,8.019,9.062l0,0C7.262,9.063,6.518,8.874,5.854,8.511L3.45,9.141z
							M5.964,7.691l0.137,0.081C6.68,8.115,7.341,8.298,8.013,8.298l0,0c2.08,0,3.766-1.687,3.766-3.766c0-1-0.396-1.957-1.104-2.664
							c-0.703-0.709-1.661-1.108-2.66-1.104c-2.081,0-3.768,1.687-3.768,3.768c0,0.707,0.199,1.401,0.575,2.001l0.09,0.142L4.53,8.063 L5.964,7.691z" />
					<path fill="#FFFFFF" d="M10.302,5.609c-0.029-0.048-0.103-0.075-0.216-0.132C9.973,5.422,9.415,5.146,9.321,5.108S9.141,5.052,9.067,5.166C8.992,5.28,8.774,5.534,8.708,5.609C8.641,5.687,8.575,5.693,8.462,5.639c-0.333-0.133-0.641-0.324-0.91-0.563c-0.247-0.229-0.46-0.493-0.631-0.783c-0.051-0.076-0.03-0.178,0.045-0.229C6.968,4.063,6.97,4.063,6.972,4.062C7.023,4.01,7.084,3.93,7.142,3.87c0.046-0.058,0.084-0.123,0.113-0.191c0.031-0.06,0.031-0.131,0-0.19C7.226,3.433,7,2.874,6.907,2.649C6.813,2.424,6.715,2.458,6.65,2.458s-0.142,0-0.216,0C6.318,2.46,6.208,2.512,6.133,2.599C5.874,2.844,5.73,3.187,5.737,3.544c0,0.558,0.405,1.095,0.46,1.171c0.055,0.077,0.799,1.218,1.934,1.709c0.212,0.091,0.427,0.171,0.647,0.239c0.23,0.07,0.475,0.085,0.713,0.044c0.218-0.032,0.669-0.273,0.765-0.537C10.328,5.993,10.344,5.796,10.302,5.609z" />
				</g>
			</svg> status</a>
	</div>
	<!-- end share -->
	</div>
	</div>

	<?php
		$content_id = $get_movie_id;
		$content_title = $movie_title;
		$content_type = "movie";
		include 'inc/load_comments.php';
	?>
	</div>
	</div>
	<!-- end article -->
	</div>
	<!-- More from -->
	<br><br>
	<div class="container">
		<div class="row">
			<div class="col-12">
				<h2 class="section__title"><a href="omwogelezi?id=<?php echo "$movie_vj"; ?>">More by <?php echo "$movie_vj"; ?></a></h2>
				<div class="row row--grid">
					<?php
					$query = "SELECT * FROM tula_movies WHERE movie_vj LIKE '%{$movie_vj}%' ORDER BY RAND() LIMIT 9";
					if ($result = $link->query($query)) {
						while ($row = $result->fetch_assoc()) {
							$movie_id = $row["movie_id"];
							$movie_cover = $row["movie_cover"];
							$movie_title = $row["movie_title"];
							$movie_quality = $row["movie_quality"];
							$movie_vj = $row["movie_vj"];
							echo '
            <div class="col-6 col-sm-4 col-lg-3 col-xl-2">
              <div class="card"> 
                <a href="watch?v=' . $movie_id . '" class="card__cover">
                  <img style="height: 200px;" src="' . $movie_cover . '">
                  <svg width="22" height="22" viewBox="0 0 22 22" fill="none" xmlns="http://www.w3.org/2000/svg"><path fill-rule="evenodd" clip-rule="evenodd" d="M11 1C16.5228 1 21 5.47716 21 11C21 16.5228 16.5228 21 11 21C5.47716 21 1 16.5228 1 11C1 5.47716 5.47716 1 11 1Z" stroke-linecap="round" stroke-linejoin="round"/><path fill-rule="evenodd" clip-rule="evenodd" d="M14.0501 11.4669C13.3211 12.2529 11.3371 13.5829 10.3221 14.0099C10.1601 14.0779 9.74711 14.2219 9.65811 14.2239C9.46911 14.2299 9.28711 14.1239 9.19911 13.9539C9.16511 13.8879 9.06511 13.4569 9.03311 13.2649C8.93811 12.6809 8.88911 11.7739 8.89011 10.8619C8.88911 9.90489 8.94211 8.95489 9.04811 8.37689C9.07611 8.22089 9.15811 7.86189 9.18211 7.80389C9.22711 7.69589 9.30911 7.61089 9.40811 7.55789C9.48411 7.51689 9.57111 7.49489 9.65811 7.49789C9.74711 7.49989 10.1091 7.62689 10.2331 7.67589C11.2111 8.05589 13.2801 9.43389 14.0401 10.2439C14.1081 10.3169 14.2951 10.5129 14.3261 10.5529C14.3971 10.6429 14.4321 10.7519 14.4321 10.8619C14.4321 10.9639 14.4011 11.0679 14.3371 11.1549C14.3041 11.1999 14.1131 11.3999 14.0501 11.4669Z" stroke-linecap="round" stroke-linejoin="round"/></svg>
                </a>
                <h3 class="card__title"><a href="watch?v=' . $movie_id . '">' . $movie_title . '</a></h3>
                <ul class="card__list">
                  <li>' . $movie_vj . '</li>
                  <li>' . $movie_quality . '</li>
                </ul>
              </div>
            </div>';
						}
						$result->free();
					} ?>

				</div>
			</div>
		</div>

		<div class="row">
			<div class="col-12">
				<a class="catalog__more" href="movies">Load more</a>
			</div>
		</div>
	</div>
	<br><br>
	<!-- End more from -->
	</section>
	<!-- end details -->


	<!-- similar -->
	<?php include 'inc/load_series.php';?>
	<!-- end similar -->

	<!-- footer -->
	<?php include 'inc/footer.php'; ?>
	<!-- Place before </body> tag -->
<script src="https://cdn.fluidplayer.com/v3/current/fluidplayer.min.js"></script>
<script>
    // fluidPlayer method is global when CDN distribution is used.
    var player = fluidPlayer('fluidPlayer');
</script>
	<script>
		var elem = document.getElementById("player");

		function openFullscreen() {
			if (elem.requestFullscreen) {
				elem.requestFullscreen();
			} else if (elem.webkitRequestFullscreen) {
				/* Safari */
				elem.webkitRequestFullscreen();
			} else if (elem.msRequestFullscreen) {
				/* IE11 */
				elem.msRequestFullscreen();
			}
		}
	</script>
	<script src="//cdn.jsdelivr.net/npm/hls.js@latest"></script>
	<script src="https://cdn.plyr.io/3.5.6/plyr.js"></script>
	<script>
		document.addEventListener("DOMContentLoaded", function(event) {
			var player = new Plyr(document.getElementById('player'), {
				//debug: true
			});
			player.on('ready', function(event) {
				var instance = event.detail.plyr;

				var hslSource = null;
				var sources = instance.media.querySelectorAll('source'),
					i;
				for (i = 0; i < sources.length; ++i) {
					if (sources[i].src.indexOf('.m3u8') > -1) {
						hslSource = sources[i].src;
					}
				}

				if (hslSource !== null && Hls.isSupported()) {
					var hls = new Hls();
					hls.loadSource(hslSource);
					hls.attachMedia(instance.media);
					hls.on(Hls.Events.MANIFEST_PARSED, function() {
						console.log('MANIFEST_PARSED');
					});
				}
			});
		});
	</script>
<?php
// Record Number of Views
			$sql     = "SELECT * FROM tula_movies WHERE movie_id='" . $get_movie_id . "'";
  		$result  = mysqli_query($link, $sql);
  		$row     = mysqli_fetch_array($result);
  		$counter = $row['movie_views'];
  		$plus_counter = $counter+1;
  		$sql2         = "UPDATE tula_movies SET movie_views='$plus_counter' WHERE movie_id='" . $get_movie_id . "'";
  		$result2      = mysqli_query($link, $sql2);
 ?>