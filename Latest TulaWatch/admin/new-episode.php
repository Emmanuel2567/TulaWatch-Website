<?php
	$get_serie_id = $_GET["serie_id"];
    $get_serie_name = $_GET["serie_title"];
?>

<?php include 'inc/head.php';?>
 <!-- end header -->
 <body>

	<!-- sidebar -->
	<?php $content_dropdown_status = "show"; include 'inc/sidebar.php';?>
	<!-- Use "show" to display the expanded dropdown or leave it blank to disable -->

	<!-- end sidebar -->
	<!-- main content -->
	<main class="main">
		<div class="container-fluid">
			<div class="row">
				<!-- main title -->
				<div class="col-12">
					<div class="main__title">
						<h2>New Episode of <?php echo "$get_serie_name";?></h2>
					</div>
				</div>
				<!-- end main title -->

				<!-- form -->
				<div class="col-12">
					<form action="inc/new_episode_act.php?serie_id=<?php echo "$get_serie_id";?>" method="post" class="form">
						<div class="row">

							<div class="col-12 col-md-7 form__content">
								<div class="row">
									<div class="col-12">
										<div class="form__group">
											<input type="text" id="content_title" name="ep_no" class="form__input" placeholder="Episode No. E.g 4">
										</div>
									</div>
									<input type="hidden" name="lc_serie_id" value="<?php echo "$get_serie_id";?>">
									<div class="col-12">
										<div class="form__group">
											<input type="text" name="ep_cover" class="form__input" placeholder="Poster">
										</div>
									</div>
									<div class="col-12">
										<div class="form__group">
											<input type="text" name="ep_src" class="form__input" placeholder="Source Link">
										</div>
									</div>
									<div class="col-12">
										<div class="form__group">
										<select class="js-example-basic-single" id="select_format" name="ep_format">
												<option>Choose format</option>
												<option value="mp4">mp4</option>
												<option value="fluid_mp4">fluid_mp4</option>
												<option value="m3u8">m3u8</option>
												<option value="youtube">youtube</option>
												<option value="dailymotion">dailymotion</option>
												<option value="iframe">iframe</option>
												<option value="vimeo">vimeo</option>
											</select>
										</div>
									</div>

								</div>
							</div>
							</div>

							<div class="col-12">
								<div class="row">
									<div class="col-12">
										<button type="submit" class="form__btn">publish episode</button>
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