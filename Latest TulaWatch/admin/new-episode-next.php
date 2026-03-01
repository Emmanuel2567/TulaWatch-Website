<?php $postseriesid = $_GET["seriesid"]; ?>

<?php include 'inc/head.php';?>
 <!-- end header -->
 <body>

	<!-- sidebar -->
	<?php $content_dropdown_status = "show"; include 'inc/sidebar.php';?>
	<!-- Use "show" to display the expanded dropdown or leave it blank to disable -->

	<!-- end sidebar -->
	<?php 
$query = "SELECT * FROM series WHERE id='" . $postseriesid . "'";

if ($result = $link->query($query)) {
    while ($row = $result->fetch_assoc()) {
      $seriesid = $row["id"];
        $seriestitle = $row["content_title"];
        $seriescover = $row["content_cover"];
        $seriesdesc = $row["content_desc"];
        $seriesdob = $row["content_dob"];
    }  } ?>
?>
	<!-- main content -->
	<main class="main">
		<div class="container-fluid">
			<div class="row">
				<!-- main title -->
				<div class="col-12">
					<div class="main__title">
						<h2>New Episode of <?php echo "$seriestitle";?></h2>
					</div>
				</div>
				<!-- end main title -->

				<!-- form -->
				<div class="col-12">
					<form action="inc/newcontentact.php" method="post" class="form">
						<div class="row">

							<div class="col-12 col-md-7 form__content">
								<div class="row">
									<div class="col-12">
										<div class="form__group">
											<input type="text" id="content_title" name="content_title" class="form__input" value="<?php echo "$seriestitle";?> Ep" placeholder="Episode Title">
										</div>
									</div>

									<input type="hidden" name="content_cover" value="<?php echo "$seriescover";?>">
									<input type="hidden" name="content_desc" value="<?php echo "$seriesdesc";?>">
									<input type="hidden" name="content_type" value="series">
									<input type="hidden" name="content_dob" value="<?php echo "$seriesdob";?>">


									<div class="col-12">
										<div class="form__group">
											<input type="text" id="content_rtime" name="content_rtime" class="form__input" placeholder="Running time in minutes e.g 44:03">
										</div>
									</div>

									<div class="col-12">
										<div class="form__group">
											<select class="js-example-basic-single" id="quality" name="quality">
												<option>Choose quality</option>
												<option value="1080">1080p</option>
												<option value="720">720p</option>
												<option value="480">480p</option>
												<option value="360">360p</option>
											</select>
										</div>
									</div>



								</div>
							</div>

							<div class="col-12">
								
								<input type="hidden" name="series_id" value="<?php echo "$seriesid";?>">



								</div>
							</div>

							
							<div class="col-12">
								<div class="row">


									<div class="col-12">
										<div class="form__video">
											<label id="movie1" for="form__video-upload">Upload mp4 video</label>
											<input data-name="#movie1" id="form__video-upload" name="form__video-upload" class="form__video-upload" type="file" accept="video/mp4,video/x-m4v,video/*" enctype="multipart/form-data">
										</div>
									</div>


									<div class="col-12">
										<button type="submit" class="form__btn">publish</button>
									</div>
								</div>
							</div>
						</div>
					</form>
				</div>
				<!-- end form -->
			</div>
		</div>
	</main>
	<!-- end main content -->

	<!-- JS -->
	<script src="js/jquery-3.5.1.min.js"></script>
	<script src="js/bootstrap.bundle.min.js"></script>
	<script src="js/jquery.magnific-popup.min.js"></script>
	<script src="js/smooth-scrollbar.js"></script>
	<script src="js/select2.min.js"></script>
	<script src="js/admin.js"></script>
</body>
</html>