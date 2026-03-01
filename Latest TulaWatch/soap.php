<?php
$v =   $_GET["v"];
	// Meta Injections
  include 'inc/meta_defaults.php';
  $title = $_GET["title"];
  $custom_desc = $org_desc;
  $custom_prev = $org_prev;
  // End Meta Injections
	require 'inc/check_subscription.php';
?>

<body>
	<!-- header (hidden style) -->
<?php include 'inc/header.php';?>
	<!-- end header -->

	<!-- details -->
	<?php 
$query = $link->query("SELECT * FROM series WHERE id='" . $v . "'");
$query = "SELECT * FROM series WHERE id='" . $v . "'";
	echo'
        <section class="section section--head section--head-fixed section--gradient section--details-bg">';
   if ($result = $link->query($query)) {
    while ($row = $result->fetch_assoc()) {
      $content_id = $row["id"];
        $content_cover = $row["content_cover"];
        $content_title = $row["content_title"];
        $content_desc = $row["content_desc"];
        $genre = $row["genre"];
        $content_dob = $row["content_dob"];
        $episode_count = $row["episode_count"];

	echo' <div class="section__bg" data-bg="img/posters/'.$content_cover.'"></div>
		<div class="container">
			<!-- article -->
			<div class="article">
				<div class="row">
					<div class="col-12 col-xl-8">

						<!-- article content -->
						<div class="article__content">
							<h1>'.$content_title.' </h1>

							<ul class="list">
							    <li>Soap</li>
								<li>'.$content_dob.'</li>
								<li>'.$genre.'</li>
								<li>'.$episode_count.' Episodes</li>
							</ul>

							<p>'.$content_desc.'</p>
						</div>
						<!-- end article content -->
					</div>';
			}  } ?>


					<!-- episodes -->
					<div class="col-12">
						<div class="series-wrap">
							<h3 class="series-wrap__title"><svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"><path d="M9,10a1,1,0,0,0-1,1v2a1,1,0,0,0,2,0V11A1,1,0,0,0,9,10Zm12,1a1,1,0,0,0,1-1V6a1,1,0,0,0-1-1H3A1,1,0,0,0,2,6v4a1,1,0,0,0,1,1,1,1,0,0,1,0,2,1,1,0,0,0-1,1v4a1,1,0,0,0,1,1H21a1,1,0,0,0,1-1V14a1,1,0,0,0-1-1,1,1,0,0,1,0-2ZM20,9.18a3,3,0,0,0,0,5.64V17H10a1,1,0,0,0-2,0H4V14.82A3,3,0,0,0,4,9.18V7H8a1,1,0,0,0,2,0H20Z"/></svg> Episodes</h3>
							<?php 
$query = $link->query("SELECT * FROM content WHERE soapid='" . $v . "'");
$query = "SELECT * FROM content WHERE soapid='" . $v . "'"; 
						echo'<div class="row row--grid">';
      if ($result = $link->query($query)) {
    while ($row = $result->fetch_assoc()) {
      $content_id = $row["id"];
        $content_cover = $row["content_cover"];
        $content_title = $row["content_title"];
        $genre = $row["genre"];

                echo '

        <div class="col-12 col-sm-6 col-lg-4 col-xl-3">
          <a href="watch?v='.$content_id.'&title='.$content_title.'" class="category">
            <div class="category__cover">
              <img src="img/posters/'.$content_cover.'" alt="">
            </div>
            <h3 class="category__title">'.$content_title.'</h3>
            <span class="category__value">'.$genre.'</span>
          </a>
        </div>';
            } $result->free(); } ?>

						</div>
					</div>
					<!-- end episodes -->

					<div class="col-12 col-xl-8">
						<!-- end categories -->

						<!-- share -->
						<div class="share">
							<h3 class="share__title">Share with friends</h3>
							<a href="#" class="share__link share__link--fb"><svg width="9" height="17" viewBox="0 0 9 17" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M5.56341 16.8197V8.65888H7.81615L8.11468 5.84663H5.56341L5.56724 4.43907C5.56724 3.70559 5.63693 3.31257 6.69042 3.31257H8.09873V0.5H5.84568C3.1394 0.5 2.18686 1.86425 2.18686 4.15848V5.84695H0.499939V8.6592H2.18686V16.8197H5.56341Z"/></svg> share</a>
							<a href="#" class="share__link share__link--tw"><svg width="16" height="12" viewBox="0 0 16 12" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M7.55075 3.19219L7.58223 3.71122L7.05762 3.64767C5.14804 3.40404 3.47978 2.57782 2.06334 1.1902L1.37085 0.501686L1.19248 1.01013C0.814766 2.14353 1.05609 3.34048 1.843 4.14552C2.26269 4.5904 2.16826 4.65396 1.4443 4.38914C1.19248 4.3044 0.972149 4.24085 0.951164 4.27263C0.877719 4.34677 1.12953 5.31069 1.32888 5.69202C1.60168 6.22165 2.15777 6.74068 2.76631 7.04787L3.28043 7.2915L2.67188 7.30209C2.08432 7.30209 2.06334 7.31268 2.12629 7.53512C2.33613 8.22364 3.16502 8.95452 4.08833 9.2723L4.73884 9.49474L4.17227 9.8337C3.33289 10.321 2.34663 10.5964 1.36036 10.6175C0.888211 10.6281 0.5 10.6705 0.5 10.7023C0.5 10.8082 1.78005 11.4014 2.52499 11.6344C4.75983 12.3229 7.41435 12.0264 9.40787 10.8506C10.8243 10.0138 12.2408 8.35075 12.9018 6.74068C13.2585 5.88269 13.6152 4.315 13.6152 3.56293C13.6152 3.07567 13.6467 3.01212 14.2343 2.42953C14.5805 2.09056 14.9058 1.71983 14.9687 1.6139C15.0737 1.41264 15.0632 1.41264 14.5281 1.59272C13.6362 1.91049 13.5103 1.86812 13.951 1.39146C14.2762 1.0525 14.6645 0.438131 14.6645 0.258058C14.6645 0.22628 14.5071 0.279243 14.3287 0.374576C14.1398 0.480501 13.7202 0.639389 13.4054 0.734722L12.8388 0.914795L12.3247 0.565241C12.0414 0.374576 11.6427 0.162725 11.4329 0.0991699C10.8978 -0.0491255 10.0794 -0.0279404 9.59673 0.14154C8.2852 0.618204 7.45632 1.84694 7.55075 3.19219Z"/></svg> tweet</a>
							<a href="#" class="share__link share__link--vk"><svg version="1.1" id="Layer_1" xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" x="0px" y="0px" width="25px" height="15px" viewBox="0 0 16 9" enable-background="new 0 0 16 9" xml:space="preserve">
							<g id="whatsApp-12_1_">
							<path fill="#FFFFFF" d="M3.45,9.141l0.642-2.348C2.844,4.625,3.589,1.855,5.756,0.606c2.169-1.249,4.938-0.504,6.188,1.664
							c1.248,2.167,0.503,4.938-1.664,6.187C9.592,8.853,8.813,9.062,8.019,9.062l0,0C7.262,9.063,6.518,8.874,5.854,8.511L3.45,9.141z
							M5.964,7.691l0.137,0.081C6.68,8.115,7.341,8.298,8.013,8.298l0,0c2.08,0,3.766-1.687,3.766-3.766c0-1-0.396-1.957-1.104-2.664
							c-0.703-0.709-1.661-1.108-2.66-1.104c-2.081,0-3.768,1.687-3.768,3.768c0,0.707,0.199,1.401,0.575,2.001l0.09,0.142L4.53,8.063 L5.964,7.691z"/>
							<path fill="#FFFFFF" d="M10.302,5.609c-0.029-0.048-0.103-0.075-0.216-0.132C9.973,5.422,9.415,5.146,9.321,5.108S9.141,5.052,9.067,5.166C8.992,5.28,8.774,5.534,8.708,5.609C8.641,5.687,8.575,5.693,8.462,5.639c-0.333-0.133-0.641-0.324-0.91-0.563c-0.247-0.229-0.46-0.493-0.631-0.783c-0.051-0.076-0.03-0.178,0.045-0.229C6.968,4.063,6.97,4.063,6.972,4.062C7.023,4.01,7.084,3.93,7.142,3.87c0.046-0.058,0.084-0.123,0.113-0.191c0.031-0.06,0.031-0.131,0-0.19C7.226,3.433,7,2.874,6.907,2.649C6.813,2.424,6.715,2.458,6.65,2.458s-0.142,0-0.216,0C6.318,2.46,6.208,2.512,6.133,2.599C5.874,2.844,5.73,3.187,5.737,3.544c0,0.558,0.405,1.095,0.46,1.171c0.055,0.077,0.799,1.218,1.934,1.709c0.212,0.091,0.427,0.171,0.647,0.239c0.23,0.07,0.475,0.085,0.713,0.044c0.218-0.032,0.669-0.273,0.765-0.537C10.328,5.993,10.344,5.796,10.302,5.609z"/></g> </svg> status</a>
						</div>
						<!-- end share -->	
					</div>
				</div>

				
				</div>
			</div>
			<!-- end article -->
		</div>
	</section>
	<!-- end details -->

	<!-- similar -->
		<section class="section">
		<div class="container">
			<div class="row">
				<div class="col-12">
					<h2 class="section__title"><b>Tula</b>Watch Series</h2>
					<p class="section__text">Browse your favourite television series at no extra cost.</p>
				</div>
			<?php 
$query = $link->query("SELECT * FROM series");
$query = "SELECT * FROM series";


echo '
				<div class="col-12">
					<div class="section__carousel-wrap">
						<div class="section__interview owl-carousel" id="mukisavisuals">';
						if ($result = $link->query($query)) {
    while ($row = $result->fetch_assoc()) {
       $content_id = $row["id"];
        $content_cover = $row["content_cover"];
        $content_title = $row["content_title"];
        $genre = $row["genre"];
        $episode_count = $row["episode_count"];

      				  echo '
							<div class="interview">
								<a href="tvseries?s='.$content_id.'&title='.$content_title.'" class="interview__cover">
									<img src="img/posters/'.$content_cover.'" alt="'.$content_cover.'">
									<span>
										<svg width="22" height="22" viewBox="0 0 22 22" fill="none" xmlns="http://www.w3.org/2000/svg"><path fill-rule="evenodd" clip-rule="evenodd" d="M11 1C16.5228 1 21 5.47716 21 11C21 16.5228 16.5228 21 11 21C5.47716 21 1 16.5228 1 11C1 5.47716 5.47716 1 11 1Z" stroke-linecap="round" stroke-linejoin="round"/><path fill-rule="evenodd" clip-rule="evenodd" d="M14.0501 11.4669C13.3211 12.2529 11.3371 13.5829 10.3221 14.0099C10.1601 14.0779 9.74711 14.2219 9.65811 14.2239C9.46911 14.2299 9.28711 14.1239 9.19911 13.9539C9.16511 13.8879 9.06511 13.4569 9.03311 13.2649C8.93811 12.6809 8.88911 11.7739 8.89011 10.8619C8.88911 9.90489 8.94211 8.95489 9.04811 8.37689C9.07611 8.22089 9.15811 7.86189 9.18211 7.80389C9.22711 7.69589 9.30911 7.61089 9.40811 7.55789C9.48411 7.51689 9.57111 7.49489 9.65811 7.49789C9.74711 7.49989 10.1091 7.62689 10.2331 7.67589C11.2111 8.05589 13.2801 9.43389 14.0401 10.2439C14.1081 10.3169 14.2951 10.5129 14.3261 10.5529C14.3971 10.6429 14.4321 10.7519 14.4321 10.8619C14.4321 10.9639 14.4011 11.0679 14.3371 11.1549C14.3041 11.1999 14.1131 11.3999 14.0501 11.4669Z" stroke-linecap="round" stroke-linejoin="round"/></svg> '.$episode_count.' Episodes
									</span>
								</a>
								<h3 class="interview__title"><a href="interview">'.$content_title.'</a></h3>
								<p>'.$genre.'</p>
							</div>';
							} $result->free(); } ?>


						</div>

						<button class="section__nav section__nav--interview section__nav--prev" data-nav="#flixtv" type="submit"><svg width="17" height="15" viewBox="0 0 17 15" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M1.25 7.72559L16.25 7.72559" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/><path d="M7.2998 1.70124L1.2498 7.72524L7.2998 13.7502" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/></svg></button>
						<button class="section__nav section__nav--interview section__nav--next" data-nav="#flixtv" type="button"><svg width="17" height="15" viewBox="0 0 17 15" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M15.75 7.72559L0.75 7.72559" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/><path d="M9.7002 1.70124L15.7502 7.72524L9.7002 13.7502" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/></svg></button>
					</div>
				</div>
			</div>
		</div>
	</section>
	<!-- end similar -->

	<!-- footer -->
	<?php include 'inc/footer.php';?>