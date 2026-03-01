<?php
$get_ep_id =   $_GET["v"];
 include 'inc/head.php';?>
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
				<?php 

// First get current subscription days variable from Mysql row sub_days
$query = "SELECT * FROM serie_episodes INNER JOIN tula_series ON serie_episodes.lc_serie_id=tula_series.serie_id  WHERE ep_id='$get_ep_id'";
if ($result = $link->query($query)) {
    while ($row = $result->fetch_assoc()) {
            $ep_id = $row["ep_id"];
            $ep_no = $row["ep_no"];
            $ep_cover = $row["ep_cover"];
            $ep_format = $row["ep_format"];
            $ep_src = $row["ep_src"];
            $lc_serie_id = $row["lc_serie_id"];
            $ep_views = $row["ep_views"];
            // tula_series
			$serie_id = $row["serie_id"];
            $serie_cover = $row["serie_cover"];
            $serie_title = $row["serie_title"];
            $serie_desc = $row["serie_desc"];
            $serie_dob = $row["serie_dob"];
            $serie_genre = $row["serie_genre"];
            $serie_vj = $row["serie_vj"];
        ?>
				<!-- main title -->
				<div class="col-12">
					<div class="main__title">
						<h2>Edit Ep <?php echo "$ep_no";?> of <?php echo "$serie_title";?></h2>
					</div>
				</div>
				<!-- end main title -->

				<!-- profile -->
				<div class="col-12">
					<div class="profile__content">
						<!-- profile user -->
						<div class="profile__user">
							<div class="profile__avatar">
								<img src="<?php echo "$serie_cover";?>">
							</div>
							<!-- or red -->
							<div class="profile__meta profile__meta--green">
								<h3><?php echo "$serie_title";?></h3>
								<span>Episode: <?php echo "$ep_no";?></span>
								<span>Views: <?php echo "$ep_views";?></span>
							</div>
						</div>
						<!-- end profile user -->


						<!-- profile btns -->
						<div class="profile__actions">
							<a href="#modal-status3" class="profile__action profile__action--banned open-modal"><svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"><path d="M12,13a1.49,1.49,0,0,0-1,2.61V17a1,1,0,0,0,2,0V15.61A1.49,1.49,0,0,0,12,13Zm5-4V7A5,5,0,0,0,7,7V9a3,3,0,0,0-3,3v7a3,3,0,0,0,3,3H17a3,3,0,0,0,3-3V12A3,3,0,0,0,17,9ZM9,7a3,3,0,0,1,6,0V9H9Zm9,12a1,1,0,0,1-1,1H7a1,1,0,0,1-1-1V12a1,1,0,0,1,1-1H17a1,1,0,0,1,1,1Z"/></svg></a>
							<a href="#modal-delete" class="profile__action profile__action--delete open-modal"><svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"><path d="M10,18a1,1,0,0,0,1-1V11a1,1,0,0,0-2,0v6A1,1,0,0,0,10,18ZM20,6H16V5a3,3,0,0,0-3-3H11A3,3,0,0,0,8,5V6H4A1,1,0,0,0,4,8H5V19a3,3,0,0,0,3,3h8a3,3,0,0,0,3-3V8h1a1,1,0,0,0,0-2ZM10,5a1,1,0,0,1,1-1h2a1,1,0,0,1,1,1V6H10Zm7,14a1,1,0,0,1-1,1H8a1,1,0,0,1-1-1V8H17Zm-3-1a1,1,0,0,0,1-1V11a1,1,0,0,0-2,0v6A1,1,0,0,0,14,18Z"/></svg></a>
						</div>
						<!-- end profile btns -->
					</div>
				</div>
				<!-- end profile -->

				<!-- content tabs -->
				<div class="tab-content" id="myTabContent">
					<div class="tab-pane fade show active" id="tab-1" role="tabpanel" aria-labelledby="1-tab">
						<div class="col-12">
							<div class="sign__wrap">
								<div class="row">
									<!-- details form -->
									<div class="col-12">
						<form action="inc/update_episode_act.php?ep_id=<?php echo "$ep_id";?>&serie_id=<?php echo "$lc_serie_id";?>" method="post" class="form">
						<div class="row">
							<div class="col-12 col-md-5 form__cover">
								<div class="row">
									<div class="col-12 col-sm-6 col-md-12">
										<div class="form__img">
											<img id="form__img" src="<?php echo "$ep_cover";?>">
										</div>
									</div>
								</div>
							</div>

							<?php echo'
							<div class="col-12 col-md-7 form__content">

									<div class="col-12 col-lg-12">
										<div class="form__group">
                                        <label for="form__video-upload">Video Format for the source link below</label>
										<select class="js-example-basic-single" id="select_format" name="ep_format">
												<option value='.$ep_format.'>'.$ep_format.' (Current)</option>
												<option value="fluid_mp4">fluid_mp4</option>
												<option value="mp4">mp4</option>
												<option value="m3u8">m3u8</option>
												<option value="youtube">youtube</option>
												<option value="dailymotion">dailymotion</option>
												<option value="iframe">iframe</option>
												<option value="vimeo">vimeo</option>
											</select>
										</div>
									</div>

									<div class="col-12 col-lg-12">
										<div class="form__group">
                                            <label for="form__video-upload">Source</label>
											<input type="text" name="ep_src" class="form__input" value="'.$ep_src.'" placeholder="Media Souce">
										</div>
									</div>';?>

									<div class="col-12">
										<div class="form__group">
											<label id="movie1" for="form__video-upload">Image Cover</label>
											<input type="text" id="ep_cover" name="ep_cover" class="form__input" value="<?php echo "$ep_cover";?>">
										</div>
									</div>

                                    <div class="col-12">
										<div class="form__group">
											<label for="form__video-upload">Episode Number</label>
											<input type="text" id="ep_no" name="ep_no" class="form__input" value="<?php echo "$ep_no";?>">
										</div>
									</div>

									<div class="col-12">
										<button type="submit" class="form__btn">update</button>
									</div>



								</div>
							</div>
							
						</div>
					</form>
									</div>
									<!-- end details form -->

								</div>
							</div>
						</div>
					</div>


				</div>
				<!-- end content tabs -->
			</div>
		</div>
	</main>
            <?php } $result->free(); } ?>
	<!-- end main content -->

	<!-- modal view -->
	<div id="modal-view" class="zoom-anim-dialog mfp-hide modal modal--view">
		<div class="comments__autor">
			<img class="comments__avatar" src="img/user.svg" alt="">
			<span class="comments__name">Mukisa Ian</span>
			<span class="comments__time">30.08.2018, 17:53</span>
		</div>
		<p class="comments__text">There are many variations of passages of Lorem Ipsum available, but the majority have suffered alteration in some form, by injected humour, or randomised words which don't look even slightly believable. If you are going to use a passage of Lorem Ipsum, you need to be sure there isn't anything embarrassing hidden in the middle of text.</p>
		<div class="comments__actions">
			<div class="comments__rate">
				<span><svg width="22" height="22" viewBox="0 0 22 22" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M11 7.3273V14.6537" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/><path d="M14.6667 10.9905H7.33333" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/><path fill-rule="evenodd" clip-rule="evenodd" d="M15.6857 1H6.31429C3.04762 1 1 3.31208 1 6.58516V15.4148C1 18.6879 3.0381 21 6.31429 21H15.6857C18.9619 21 21 18.6879 21 15.4148V6.58516C21 3.31208 18.9619 1 15.6857 1Z" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/></svg> 12</span>

				<span>7<svg width="22" height="22" viewBox="0 0 22 22" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M14.6667 10.9905H7.33333" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/><path fill-rule="evenodd" clip-rule="evenodd" d="M15.6857 1H6.31429C3.04762 1 1 3.31208 1 6.58516V15.4148C1 18.6879 3.0381 21 6.31429 21H15.6857C18.9619 21 21 18.6879 21 15.4148V6.58516C21 3.31208 18.9619 1 15.6857 1Z" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/></svg></span>
			</div>
		</div>
	</div>
	<!-- end modal view -->

	<!-- modal delete -->
	<div id="modal-delete" class="zoom-anim-dialog mfp-hide modal">
		<h6 class="modal__title">Delete <?php echo $movie_title;?> movie</h6>

		<p class="modal__text">Are you sure to permanently delete this movie?</p>

		<div class="modal__btns">
			<a href="inc/act_delete_movie.php?v=<?php echo $movie_id;?>&nxt=movies.php" class="modal__btn modal__btn--apply">Delete</a>
			<button class="modal__btn modal__btn--dismiss" type="button">Dismiss</button>
		</div>
	</div>
	<!-- end modal delete -->

	<!-- modal status -->
	<div id="modal-status3" class="zoom-anim-dialog mfp-hide modal">
		<h6 class="modal__title">Status change</h6>

		<p class="modal__text">Are you sure about immediately change status?</p>

		<div class="modal__btns">
			<button class="modal__btn modal__btn--apply" type="button">Apply</button>
			<button class="modal__btn modal__btn--dismiss" type="button">Dismiss</button>
		</div>
	</div>
	<!-- end modal status -->
	<!-- JS -->
	<script src="js/jquery-3.5.1.min.js"></script>
	<script src="js/bootstrap.bundle.min.js"></script>
	<script src="js/jquery.magnific-popup.min.js"></script>
	<script src="js/smooth-scrollbar.js"></script>
	<script src="js/select2.min.js"></script>
	<script src="js/admin.js"></script>
</body>
</html>