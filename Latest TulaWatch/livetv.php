<?php
  // Meta Injections
  include 'inc/meta_defaults.php';
  $title = "Live TV Channels";
  $custom_desc = $org_desc;
  $custom_prev = $org_prev;
    // End Meta Injections
  include 'inc/head.php';
?>

<body>
	<!-- header (hidden style) -->
<?php include 'inc/header.php';?>
	<!-- end header -->

	<!-- head -->
<?php include 'inc/breadcrumb.php';?>
	<!-- end head -->

	<!-- channels -->
<section class="section section--pb0">
    <div class="container">
      <div class="row row--grid">

        <?php 
            $query = "SELECT * FROM tula_tv ORDER BY updated_on";
            if ($result = $link->query($query)) {
    while ($row = $result->fetch_assoc()) {
        $livetv_id = $row["livetv_id"];
        $livetv_cover = $row["livetv_cover"];
        $livetv_title = $row["livetv_title"];
        $livetv_format = $row["livetv_format"];
        $livetv_quality = $row["livetv_quality"];
        $livetv_desc = $row["livetv_desc"];
        $streamlink = $row["streamlink"];
            ?>
            <div class="col-6 col-sm-4 col-lg-3 col-xl-2">
              <div class="card">
                <a href="tele?Ch=<?php echo "$livetv_id";?>" class="card__cover">
                  <img src="<?php echo "$livetv_cover";?>" alt="">
                  <svg width="22" height="22" viewBox="0 0 22 22" fill="none" xmlns="http://www.w3.org/2000/svg"><path fill-rule="evenodd" clip-rule="evenodd" d="M11 1C16.5228 1 21 5.47716 21 11C21 16.5228 16.5228 21 11 21C5.47716 21 1 16.5228 1 11C1 5.47716 5.47716 1 11 1Z" stroke-linecap="round" stroke-linejoin="round"/><path fill-rule="evenodd" clip-rule="evenodd" d="M14.0501 11.4669C13.3211 12.2529 11.3371 13.5829 10.3221 14.0099C10.1601 14.0779 9.74711 14.2219 9.65811 14.2239C9.46911 14.2299 9.28711 14.1239 9.19911 13.9539C9.16511 13.8879 9.06511 13.4569 9.03311 13.2649C8.93811 12.6809 8.88911 11.7739 8.89011 10.8619C8.88911 9.90489 8.94211 8.95489 9.04811 8.37689C9.07611 8.22089 9.15811 7.86189 9.18211 7.80389C9.22711 7.69589 9.30911 7.61089 9.40811 7.55789C9.48411 7.51689 9.57111 7.49489 9.65811 7.49789C9.74711 7.49989 10.1091 7.62689 10.2331 7.67589C11.2111 8.05589 13.2801 9.43389 14.0401 10.2439C14.1081 10.3169 14.2951 10.5129 14.3261 10.5529C14.3971 10.6429 14.4321 10.7519 14.4321 10.8619C14.4321 10.9639 14.4011 11.0679 14.3371 11.1549C14.3041 11.1999 14.1131 11.3999 14.0501 11.4669Z" stroke-linecap="round" stroke-linejoin="round"/></svg>
                  <span class="livetv__value">Live</span>
                </a>
                <h3 class="card__title"><a href="tele?Ch=<?php echo "$livetv_id";?>"><?php echo "$livetv_title";?></a></h3>
              </div>
            </div>
            <?php } $result->free(); } ?>
        
      </div>
    </div>
  </section>
	<!-- end channels -->


	<!-- footer -->
	<?php include 'inc/footer.php';?>