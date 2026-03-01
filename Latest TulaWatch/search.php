<?php
    if(empty($_GET['qr']))
        {header ("Location : index.php");
    exit;
        }
    $search_query = $_GET["qr"]; ?>
<?php
  // Meta Injections
  include 'inc/meta_defaults.php';
  $title = "Search";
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

	<!-- search -->
	<div class="catalog catalog--page">
		<div class="container">
			<div class="row">
				<div class="col-12">
				
						<form action="search" method="GET">
		<input class="header__form-input" type="text" name="qr" value="<?php echo "$search_query";?>" placeholder="Search Movies,Series & Tvs Here!">
								<button class="header__form-btn" type="submit">	</button>
							</form>
						<?php 
$query = "SELECT * FROM tula_movies WHERE movie_title LIKE '%{$search_query}%' ORDER BY movie_id DESC";
				echo'<div class="row row--grid">';
						if ($result = $link->query($query)) {
    while ($row = $result->fetch_assoc()) {
      $movie_id = $row["movie_id"];
        $movie_cover = $row["movie_cover"];
        $movie_title = $row["movie_title"];
        $movie_vj = $row["movie_vj"];
						echo'<div class="col-12 col-sm-6 col-lg-4 col-xl-3">
          <a href="watch?v='.$movie_id.'&title='.$movie_title.'" class="category">
            <div class="category__cover">
              <img src="'.$movie_cover.'">
            </div>
            <h3 class="category__title">'.$movie_title.'</h3>
            <span class="category__value">'.$movie_vj.'</span>
          </a>
        </div>';
            } $result->free(); } ?>
            
            <?php 
$query = "SELECT * FROM tula_series WHERE serie_title LIKE '%{$search_query}%' ORDER BY serie_id DESC";
				echo'<div class="row row--grid">';
						if ($result = $link->query($query)) {
    while ($row = $result->fetch_assoc()) {
      $serie_id = $row["serie_id"];
        $serie_cover = $row["serie_cover"];
        $serie_title = $row["serie_title"];
        $serie_vj = $row["serie_vj"];
						echo'<div class="col- col-sm-6 col-lg-4 col-xl-3">
          <a href="episodes?v='.$serie_id.'&title='.$serie_title.'" class="category">
            <div class="category__cover">
              <img src="'.$serie_cover.'">
            </div>
            <h3 class="category__title">'.$serie_title.'</h3>
            <span class="category__value">'.$serie_vj.'</span>
          </a>
        </div>';
            } $result->free(); } ?>
            
            
            <?php 
$query = "SELECT * FROM tula_tv WHERE livetv_title LIKE '%{$search_query}%' ORDER BY livetv_id DESC";
				echo'<div class="row row--grid">';
						if ($result = $link->query($query)) {
    while ($row = $result->fetch_assoc()) {
      $livetv_id = $row["livetv_id"];
        $livetv_cover = $row["livetv_cover"];
        $livetv_title = $row["livetv_title"];
        $tv_views = $row["tv_views"];
						echo'<div class="col-12 col-sm-6 col-lg-4 col-xl-3">
          <a href="tele?Ch='.$livetv_id.'&title='.$livetv_title.'" class="category">
            <div class="category__cover">
              <img src="'.$livetv_cover.'">
            </div>
            <h3 class="category__title">'.$livetv_title.'</h3>
            <span class="category__value">'.$tv_views.'</span>
          </a>
        </div>';
            } $result->free(); } ?>


					</div>
				</div>
			</div>		

		</div>
	</div>
	<!-- end search -->


	<!-- footer -->
	<?php include 'inc/footer.php';?>