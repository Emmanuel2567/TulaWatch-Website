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
						<h2>Add new movie</h2>
					</div>
				</div>
				<!-- end main title -->

				<!-- form -->
				<div class="col-12">
					<form action="inc/new_movie_act.php" method="post" class="form">
						<div class="row">
							<div class="col-12 col-md-5 form__cover">
								<div class="row">
									<div class="col-12 col-sm-6 col-md-12">
										<div class="form__img">
											<label for="form__img-upload">Upload movie cover <br> (size)</label>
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
											<input type="text" id="movie_title" name="movie_title" class="form__input" placeholder="Movie Title">
										</div>
									</div>

									<div class="col-12">
										<div class="form__group">
											<textarea id="movie_desc" name="movie_desc" class="form__textarea" placeholder="Movie description"></textarea>
										</div>
									</div>


									<div class="col-12 col-lg-6">
										<div class="form__group">
										 <select class="js-example-basic-single" id="select1" name="movie_vj">
											<option value="English">English</option>
<option value="VJ Junior">VJ Junior</option>
<option value="VJ Kevin">VJ Kevin</option>
<option value="VJ Ice P">VJ Ice P</option>
<option value="VJ HD">VJ HD</option>
<option value="VJ Musa">VJ Musa</option>
<option value="VJ Kamran">VJ Kamran</option>
<option value="VJ Tom">VJ Tom</option>
<option value="VJ Lucas">VJ Lucas</option>
<option value="VJ Emmy">VJ Emmy</option>
<option value="VJ Jingo">VJ Jingo</option>
<option value="VJ Light">VJ Light</option>
<option value="VJ Moon">VJ Moon</option>
<option value="VJ MK Kisuule">VJ MK Kisuule</option>
<option value="VJ Isma K">VJ Isma K</option>
<option value="VJ Muba">VJ Muba</option>
<option value="VJ little T">VJ Little T</option>
<option value="VJ Cabs">VJ Cabs</option>
<option value="VJ Ulio">VJ Ulio</option>
<option value="VJ Ashim J">VJ Ashim J</option>
<option value="VJ Aaron">VJ Aaron</option>
<option value="VJ IVO">VJ IVO</option>
<option value="VJ Kimuli">VJ Kimuli</option>
<option value="VJ Kin">VJ KIN</option>
<option value="VJ Kevo">VJ Kevo</option>
<option value="VJ Kevin">VJ Kevin</option>
<option value="VJ Mox">VJ Mox</option>
<option value="VJ Jimmy">VJ Jimmy</option>
<option value="VJ Waza">VJ Waza</option>
<option value="VJ Fredy">VJ Fredy</option>
<option value="VJ Sammy">VJ Sammy</option>
<option value="VJ KS">VJ KS</option>
<option value="VJ Mark">VJ Mark</option>
<option value="VJ Pauleta">VJ Pauleta</option>
<option value="VJ Shao Khan">VJ Shao Khan</option>
<option value="VJ Kayz">VJ Kayz</option>
<option value="VJ MK">VJ MK</option>
<option value="VJ HEAVY Q">VJ HEAVY Q</option>
<option value="VJ Dandee">VJ Dandee</option>
<option value="VJ Banks">VJ Banks</option>
<option value="VJ Jumpers">VJ Jumpers</option>
<option value="VJ Eddy">VJ Eddy</option>
<option value="VJ Baros">VJ Baros</option>
<option value="VJ Banks">VJ Banks</option>
<option value="VJ KIMRAM">VJ KIMRAM</option>
<option value="VJ Khan Lee">VJ Khan li</option>
<option value="VJ SHAHIN">VJ Shahin</option>
<option value="VJ Martin K">VJ Martin K</option>
<option value="VJ Kriss Sweet">VJ Kriss Sweet</option>
<option value="VJ Henrico">VJ Henrico</option>
										</select>
										</div>
									</div>
			
			
									<div class="col-6 col-lg-5">
										<div class="form__group">
											<select class="js-example-basic-single" id="select_format" name="movie_format">
												<option value="fluid_mp4">fluid_mp4</option>
												<option value="m3u8">m3u8</option>
												<option value="youtube">youtube</option>
												<option value="dailymotion">dailymotion</option>
												<option value="iframe">iframe</option>
												<option value="vimeo">vimeo</option>
												<option value="mp4">mp4</option>
												<option value="m3u8">m3u8</option>
												<option value="youtube">youtube</option>
											</select>
										</div>
									</div>

									<div class="col-12 col-lg-6">
										<div class="form__video">
											<label id="movie1" for="form__video-upload">First add movie then use the edit option to update</label>
											<input type="text" id="movie_rtime" name="movie_src" class="form__input" placeholder="Enter stream source">
										</div>
									</div>

									<div class="col-12 col-lg-6">
										<div class="form__group">
											<select class="js-example-basic-single" id="quality" name="movie_quality">
												<option>Choose Movie Category</option>
													<option value="Action">Action</option>
                                	     	<option value="Action/Thriller">Action/Thriller</option>
                                	     	<option value="Action/Comedy">Action/Comedy</option>
                                	     	<option value="Adventure">Adventure</option>
                                			<option value="Animals">Animals</option>
                                		    <option value="Animation">Animation</option>
                                			<option value="Biography">Biography</option>
                                			<option value="Comedy">Comedy</option>
                                			<option value="Romance/Comedy">Romance/Comedy</option>
                                			<option value="Dance">Dance</option>
                                			<option value="Documentary">Documentary</option>
                                			<option value="Drama">Drama</option>
                                			<option value="Drama/Crime">Drama/Crime</option>
                                			<option value="Drama/Comedy">Drama/Comedy</option>
                                			<option value="Action/War">Action/War</option>
                                			<option value="Entertainment">Entertainment</option>
                                			<option value="Family">Family</option>
                                			<option value="Fantasy">Fantasy</option>
                                			<option value="Fantasy/Action">Fantasy/Action</option>
                                			<option value="History">History</option>
                                			<option value="Horror">Horror</option>
                                			<option value="Horror/Mystery">Horror/Mystery</option>
                                			<option value="Comedy/Fantacy">Comedy/Fantacy</option>
                                			<option value="Kids & Family">Kids & Family</option>
                                			<option value="Sci-Fi/Action">Sci-Fi/Action</option>
                                			<option value="Military/War">Military/War</option>
                                			<option value="Musical">Musical</option>
                                              <option value="Highschool">Highschool</option>
                                              <option value="Adventure">Adventure</option>
                                			<option value="Mystery/Crime">Mystery/Crime</option>
                                			<option value="Nature">Nature</option>
                                			<option value="Thriller/Crime">Thriller/Crime</option>
                                			<option value="Politics">Politics</option>
                                			<option value="Racing">Racing</option>
                                			<option value="Romance">Romance</option>
                                			<option value="Sci-Fi/Horror">Sci-Fi/Horror</option>
                                			<option value="Science">Science</option>
                                			<option value="Science Fiction">Science Fiction</option>
                                			<option value="Science/Nature">Science/Nature</option>
                                			<option value="Travel">Travel</option>
                                			<option value="Religius">Religius</option>
                                			
											</select>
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