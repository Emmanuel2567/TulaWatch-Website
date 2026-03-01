<?php
    if(empty($_GET['id']))
        {header ("Location : home");
    exit;
        }
    $search_query = $_GET["id"];
?>
<?php
  // Meta Injections
  include 'inc/meta_defaults.php';
  $title = "Watch By VJ";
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

	<!-- movies -->
	<section class="section section--pb0">
    <div class="container">
      <div class="row row--grid">
      <?php 
$query = "SELECT * FROM tula_movies WHERE movie_vj LIKE '%{$search_query}%' ORDER BY created_at DESC";
      if ($result = $link->query($query)) {
    while ($row = $result->fetch_assoc()) {
      $movie_id = $row["movie_id"];
        $movie_cover = $row["movie_cover"];
        $movie_title = $row["movie_title"];
        $movie_vj = $row["movie_vj"];

                echo '

        <div class="col-12 col-sm-6 col-lg-4 col-xl-3">
          <a href="watch?v='.$movie_title .$movie_id .$movie_cover. '" class="category">
          <a href="watch??v='.$movie_id.'&title='.$movie_title.'" class="categor">
            <div class="category__cover">
              <img src="'.$movie_cover.'">
              
            </div>
            <h3 class="category__title">'.$movie_title.'</h3>
            <span class="category__value">'.$movie_vj.'</span>
          </a>
        </div>';
        } $result->free(); } ?>

        <?php 
$query = "SELECT * FROM tula_movies WHERE NOT movie_vj LIKE '%{$search_query}%' ORDER BY created_at DESC LIMIT 30";
      if ($result = $link->query($query)) {
    while ($row = $result->fetch_assoc()) {
      $movie_id = $row["movie_id"];
        $movie_cover = $row["movie_cover"];
        $movie_title = $row["movie_title"];
        $movie_vj = $row["movie_vj"];

                echo '

        <div class="col-12 col-sm-6 col-lg-4 col-xl-3">
          <a href="watch?v='.$movie_id.'" class="category">
            <div class="category__cover">
              <img src="'.$movie_cover.'">
              
            </div>
            <h3 class="category__title">'.$movie_title.'</h3>
            <span class="category__value">'.$movie_vj.'</span>
          </a>
        </div>';
        } $result->free(); } ?>

        
      </div>
    </div>
  </section>
	<!-- end movies -->


	<!-- footer -->
	<?php include 'inc/footer.php';?>