<?php include 'inc/head.php';?>
 <!-- end header -->
 <body>

	<!-- sidebar -->
	<?php include 'inc/sidebar.php';?>
	<!-- Use "show" to display the expanded dropdown or leave it blank to disable -->

	<!-- end sidebar -->

	<!-- main content -->
	<main class="main">
		<div class="container-fluid">
			<div class="row">
				<!-- main title -->
				<div class="col-12">
					<div class="main__title">
						<h2>Add new live TV</h2>
					</div>
				</div>
				<!-- end main title -->

				<!-- form -->
				<div class="col-12">
					<form action="inc/new_livetv_act.php" method="post" class="form">
						<div class="row">
							<div class="col-12 col-md-5 form__cover">
								<div class="row">
									<div class="col-12 col-sm-6 col-md-12">
										<div class="form__img">
											<label for="form__img-upload">Upload TV cover <br> (640X640px)</label>
											<input id="form__img-upload" name="form__img-upload" type="file" accept=".png, .jpg, .jpeg" enctype="multipart/form-data">
											<img id="form__img" src="#" alt=" ">
										</div>
									</div>
								</div>
							</div>

							<div class="col-12 col-md-7 form__content">
								<div class="row">
									<div class="col-12">
										<div class="form__group">
											<input type="text" id="livetv_title" name="livetv_title" class="form__input" placeholder="TV Title">
										</div>
									</div>

									<div class="col-12">
										<div class="form__group">
											<textarea id="livetv_desc" name="livetv_desc" class="form__textarea" placeholder="About TV"></textarea>
										</div>
									</div>


									<div class="col-12 col-lg-6">
										<div class="form__group">
											<select class="js-example-basic-single" id="quality" name="livetv_quality">
												<option value="ssuunaian">Choose quality</option>
												<option value="1080">1080p</option>
												<option value="720">720p</option>
												<option value="480">480p</option>
											</select>
										</div>
									</div>

									<div class="col-6 col-lg-6">
										<div class="form__group">
										<select class="js-example-basic-single" id="select_format" name="livetv_format">
												<option value="m3u8">m3u8</option>
												<option value="youtube">youtube</option>
												<option value="iframe">iframe</option>
											</select>
										</div>
									</div>

									<div class="col-12 col-lg-12">
										<div class="form__group form__group--link">
											<input type="text" id="streamlink" name="streamlink" class="form__input" placeholder="Input tv stream link">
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