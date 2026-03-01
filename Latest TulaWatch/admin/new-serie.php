<?php include 'inc/head.php'; ?>
<!-- end header -->

<body>

	<!-- sidebar -->
	<?php include 'inc/sidebar.php'; ?>
	<!-- Use "show" to display the expanded dropdown or leave it blank to disable -->

	<!-- end sidebar -->

	<!-- main content -->
	<main class="main">
		<div class="container-fluid">
			<div class="row">
				<!-- main title -->
				<div class="col-12">
					<div class="main__title">
						<h2>Add new serie parent</h2>
					</div>
				</div>
				<!-- end main title -->

				<!-- form -->
				<div class="col-12">
					<form action="inc/new_serie_act.php" method="post" class="form">
						<div class="row">

							<div class="col-12 col-md-7 form__content">
								<div class="row">
									<div class="col-12">
										<div class="form__group">
											<input type="text" name="serie_title" class="form__input" placeholder="Serie Title">
										</div>
									</div>

									<div class="col-12">
										<div class="form__group">
											<textarea id="serie_desc" name="serie_desc" class="form__textarea" placeholder="Serie Synopsis or Description"></textarea>
										</div>
									</div>


									<div class="col-12 col-lg-6">
										<div class="form__group">
											<select class="js-example-basic-single" id="select1" name="serie_vj">
												<?php include "vj_list.php";?>
											</select>
										</div>
									</div>

                          <!-- catalog/Genries -->
                            	        <div class="col-12 col-lg-6">
										<div class="form__group">
										 <select class="js-example-basic-single" id="select1" name="All Genries">
                                	     	<option value="Action">Action</option>
                                	     	<option value="Adventure">Adventure</option>
                                			<option value="Animals">Animals</option>
                                		    <option value="Animation">Animation</option>
                                			<option value="Biography">Biography</option>
                                			<option value="Comedy">Comedy</option>
                                			<option value="Cooking">Cooking</option>
                                			<option value="Dance">Dance</option>
                                			<option value="Documentary">Documentary</option>
                                			<option value="Drama">Drama</option>
                                			<option value="Education">Education</option>
                                			<option value="Entertainment">Entertainment</option>
                                			<option value="Family">Family</option>
                                			<option value="Fantasy">Fantasy</option>
                                			<option value="History">History</option>
                                			<option value="Horror">Horror</option>
                                			<option value="Independent">Independent</option>
                                			<option value="International">International</option>
                                			<option value="Kids & Family">Kids & Family</option>
                                			<option value="Medical">Medical</option>
                                			<option value="Military/War">Military/War</option>
                                			<option value="Music">Music</option>
                                			<option value="Mystery/Crime">Mystery/Crime</option>
                                			<option value="Nature">Nature</option>
                                			<option value="Paranormal">Paranormal</option>
                                			<option value="Politics">Politics</option>
                                			<option value="Racing">Racing</option>
                                			<option value="Romance">Romance</option>
                                			<option value="Sci-Fi/Horror">Sci-Fi/Horror</option>
                                			<option value="Science">Science</option>
                                			<option value="Science Fiction">Science Fiction</option>
                                			<option value="Science/Nature">Science/Nature</option>
                                			<option value="Travel">Travel</option>
                                			<option value="Western">Western</option>
                                			
                            				</select>
                                            </div>
									       </div>

									<div class="col-12 col-lg-6">
										<input type="text" name="serie_cover" class="form__input" placeholder="Enter imgb link for cover">
									</div>

									<div class="col-12 col-lg-6">
										<div class="form__group">
                                            <input type="text" name="serie_dob" class="form__input" placeholder="Year of Release E.g 2016">
										</div>
									</div>

									<div class="col-12">
										<button type="submit" class="form__btn">create now</button>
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