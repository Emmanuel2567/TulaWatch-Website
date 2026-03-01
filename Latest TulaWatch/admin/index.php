<?php include 'inc/head.php';?>
  <!-- end header -->
 <body>

	<!-- sidebar -->
	<?php include 'inc/sidebar.php';?>
	<!-- Use "show" to display the expanded dropdown or leave it blank to disable code is  $content_dropdown_status = "show";  -->

	<!-- end sidebar -->

	<!-- main content -->
	<main class="main">
		<div class="container-fluid">
			<div class="row">
				<!-- main title -->
				<div class="col-12">
					<div class="main__title">
						<h2>Dashboard</h2>

						<a href="#add_item_popup" class="main__title-link open-modal">add item</a>
					</div>
				</div>
				<!-- end main title -->

				<!-- stats -->
				<div class="col-12 col-sm-6 col-xl-3">
					<div class="stats">
						<span>Unique views this month</span>
						<p>Soon</p>
						<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"><path d="M21.92,11.6C19.9,6.91,16.1,4,12,4S4.1,6.91,2.08,11.6a1,1,0,0,0,0,.8C4.1,17.09,7.9,20,12,20s7.9-2.91,9.92-7.6A1,1,0,0,0,21.92,11.6ZM12,18c-3.17,0-6.17-2.29-7.9-6C5.83,8.29,8.83,6,12,6s6.17,2.29,7.9,6C18.17,15.71,15.17,18,12,18ZM12,8a4,4,0,1,0,4,4A4,4,0,0,0,12,8Zm0,6a2,2,0,1,1,2-2A2,2,0,0,1,12,14Z"/></svg>
					</div>
				</div>
				<!-- end stats -->

				
					<!-- stats -->
				<div class="col-12 col-sm-6 col-xl-3">
					<div class="stats">
						<span>Movies</span>
						<p><?php // Check connection
						if (mysqli_connect_errno())
  						{ echo "Failed to connect to MySQL: " . mysqli_connect_error(); }
						$sql="SELECT movie_id FROM tula_movies ORDER BY movie_id";

						if ($result=mysqli_query($link,$sql))
 					{
 					// Return the number of rows in result set
  						$rowcount=mysqli_num_rows($result); printf(" %d\n",$rowcount);
 					// Free result set
  					mysqli_free_result($result); }  ?></p>
						<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"><path d="M10,13H4a1,1,0,0,0-1,1v6a1,1,0,0,0,1,1h6a1,1,0,0,0,1-1V14A1,1,0,0,0,10,13ZM9,19H5V15H9ZM20,3H14a1,1,0,0,0-1,1v6a1,1,0,0,0,1,1h6a1,1,0,0,0,1-1V4A1,1,0,0,0,20,3ZM19,9H15V5h4Zm1,7H18V14a1,1,0,0,0-2,0v2H14a1,1,0,0,0,0,2h2v2a1,1,0,0,0,2,0V18h2a1,1,0,0,0,0-2ZM10,3H4A1,1,0,0,0,3,4v6a1,1,0,0,0,1,1h6a1,1,0,0,0,1-1V4A1,1,0,0,0,10,3ZM9,9H5V5H9Z"/></svg>
					</div>
				</div>
				<!-- end stats -->
				
				<!-- stats -->
				<div class="col-12 col-sm-6 col-xl-3">
					<div class="stats">
						<span>Series</span>
						<p><?php // Check connection
						if (mysqli_connect_errno())
  						{ echo "Failed to connect to MySQL: " . mysqli_connect_error(); }
						$sql="SELECT serie_id FROM tula_series ORDER BY serie_id";

						if ($result=mysqli_query($link,$sql))
 					{
 					// Return the number of rows in result set
  						$rowcount=mysqli_num_rows($result); printf(" %d\n",$rowcount);
 					// Free result set
  					mysqli_free_result($result); }  ?></p>
						<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"><path d="M10,13H4a1,1,0,0,0-1,1v6a1,1,0,0,0,1,1h6a1,1,0,0,0,1-1V14A1,1,0,0,0,10,13ZM9,19H5V15H9ZM20,3H14a1,1,0,0,0-1,1v6a1,1,0,0,0,1,1h6a1,1,0,0,0,1-1V4A1,1,0,0,0,20,3ZM19,9H15V5h4Zm1,7H18V14a1,1,0,0,0-2,0v2H14a1,1,0,0,0,0,2h2v2a1,1,0,0,0,2,0V18h2a1,1,0,0,0,0-2ZM10,3H4A1,1,0,0,0,3,4v6a1,1,0,0,0,1,1h6a1,1,0,0,0,1-1V4A1,1,0,0,0,10,3ZM9,9H5V5H9Z"/></svg>
					</div>
				</div>
				<!-- end stats -->
				
				<!-- stats -->
				<div class="col-12 col-sm-6 col-xl-3">
					<div class="stats">
						<span>TV Soaps</span>
						<p>Demo</p>
						<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"><path d="M10,13H4a1,1,0,0,0-1,1v6a1,1,0,0,0,1,1h6a1,1,0,0,0,1-1V14A1,1,0,0,0,10,13ZM9,19H5V15H9ZM20,3H14a1,1,0,0,0-1,1v6a1,1,0,0,0,1,1h6a1,1,0,0,0,1-1V4A1,1,0,0,0,20,3ZM19,9H15V5h4Zm1,7H18V14a1,1,0,0,0-2,0v2H14a1,1,0,0,0,0,2h2v2a1,1,0,0,0,2,0V18h2a1,1,0,0,0,0-2ZM10,3H4A1,1,0,0,0,3,4v6a1,1,0,0,0,1,1h6a1,1,0,0,0,1-1V4A1,1,0,0,0,10,3ZM9,9H5V5H9Z"/></svg>
					</div>
				</div>
				<!-- end stats -->
				<!-- stats -->
				<div class="col-12 col-sm-6 col-xl-3">
					<div class="stats">
						<span>Total Subscribers</span>
						<p><?php // Check connection
						if (mysqli_connect_errno())
  						{ echo "Failed to connect to MySQL: " . mysqli_connect_error(); }
						$sql="SELECT user_id FROM tbl_bank ORDER BY user_id";

						if ($result=mysqli_query($link,$sql))
 					{
 					// Return the number of rows in result set
  						$rowcount=mysqli_num_rows($result); printf(" %d\n",$rowcount);
 					// Free result set
  					mysqli_free_result($result); }  ?></p>
						<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24">
    <path d="M12,2C6.48,2,2,6.48,2,12s4.48,10,10,10,10-4.48,10-10S17.52,2,12,2ZM12,21c-4.41,0-8-3.59-8-8s3.59-8,8-8,8,3.59,8,8S16.41,21,12,21ZM12,6a1,1,0,1,0,1,1A1,1,0,0,0,12,6ZM12,16a3.48,3.48,0,0,1-2.48-1.03,1,1,0,0,0-1.42,1.42A5.5,5.5,0,0,0,12,18a5.5,5.5,0,0,0,3.9-1.6,1,1,0,0,0-1.42-1.42A3.48,3.48,0,0,1,12,16Z"/>
</svg>

					</div>
				</div>
				<!-- end stats -->
              <!-- stats -->
				<div class="col-12 col-sm-6 col-xl-3">
					<div class="stats">
						<span>Total Notifications</span>
						<p><?php // Check connection
						if (mysqli_connect_errno())
  						{ echo "Failed to connect to MySQL: " . mysqli_connect_error(); }
						$sql="SELECT user_id FROM tbl_notification ORDER BY user_id";

						if ($result=mysqli_query($link,$sql))
 					{
 					// Return the number of rows in result set
  						$rowcount=mysqli_num_rows($result); printf(" %d\n",$rowcount);
 					// Free result set
  					mysqli_free_result($result); }  ?></p>
						<svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
  <path d="M12 22c1.1 0 2-.9 2-2h-4c0 1.1.9 2 2 2z"></path>
  <path d="M18.7 16.29C18.4 14.3 17 12.48 17 10V8a5 5 0 1 0-10 0v2c0 2.48-1.4 4.3-1.7 6.29A1 1 0 0 0 6 17h12a1 1 0 0 0 .7-1.71z"></path>
</svg>




					</div>
				</div>

				<!-- stats -->
				<div class="col-12 col-sm-6 col-xl-3">
					<div class="stats">
						<span>New messages</span>
						<p>Soon</p>
						<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"><path d="M8,11a1,1,0,1,0,1,1A1,1,0,0,0,8,11Zm4,0a1,1,0,1,0,1,1A1,1,0,0,0,12,11Zm4,0a1,1,0,1,0,1,1A1,1,0,0,0,16,11ZM12,2A10,10,0,0,0,2,12a9.89,9.89,0,0,0,2.26,6.33l-2,2a1,1,0,0,0-.21,1.09A1,1,0,0,0,3,22h9A10,10,0,0,0,12,2Zm0,18H5.41l.93-.93a1,1,0,0,0,.3-.71,1,1,0,0,0-.3-.7A8,8,0,1,1,12,20Z"/></svg>
					</div>
				</div>
				<!-- end stats -->

				<!-- stats -->
				<div class="col-12 col-sm-6 col-xl-3">
					<div class="stats">
						<span>Total users</span>
						<p><?php // Check connection
						if (mysqli_connect_errno())
  						{ echo "Failed to connect to MySQL: " . mysqli_connect_error(); }
						$sql="SELECT id FROM users ORDER BY id";

						if ($result=mysqli_query($link,$sql))
 					{
 					// Return the number of rows in result set
  						$rowcount=mysqli_num_rows($result); printf(" %d\n",$rowcount);
 					// Free result set
  					mysqli_free_result($result); } mysqli_close($link); ?></p>
						<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"><path d="M22,9.67A1,1,0,0,0,21.14,9l-5.69-.83L12.9,3a1,1,0,0,0-1.8,0L8.55,8.16,2.86,9a1,1,0,0,0-.81.68,1,1,0,0,0,.25,1l4.13,4-1,5.68A1,1,0,0,0,6.9,21.44L12,18.77l5.1,2.67a.93.93,0,0,0,.46.12,1,1,0,0,0,.59-.19,1,1,0,0,0,.4-1l-1-5.68,4.13-4A1,1,0,0,0,22,9.67Zm-6.15,4a1,1,0,0,0-.29.88l.72,4.2-3.76-2a1.06,1.06,0,0,0-.94,0l-3.76,2,.72-4.2a1,1,0,0,0-.29-.88l-3-3,4.21-.61a1,1,0,0,0,.76-.55L12,5.7l1.88,3.82a1,1,0,0,0,.76.55l4.21.61Z"/></svg>
					</div>
				</div>
				<!-- end stats -->


			</div>
		</div>
	</main>
	<!-- end main content -->
<!-- add item modalm popup -->
	<div id="add_item_popup" class="zoom-anim-dialog mfp-hide modal">
		<h6 class="modal__title">What type of content are you creating?</h6>

		<p class="modal__text">Are you sure about immediately change status?</p>

		<div class="modal__btns">
			<a class="modal__btn modal__btn--apply" href="new-movie.php">Movie</a>
			//
			<a class="modal__btn modal__btn--apply" href="new-tv-channel.php">TV Channel</a>
		</div>
		<div class="modal__btns">
			<a class="modal__btn modal__btn--apply" href="new-serie.php">Serie</a>
			//
			<a class="modal__btn modal__btn--apply" href="new-episode.php">Serie Episode</a>
		</div>
		<div class="modal__btns">
			<button class="modal__btn modal__btn--dismiss" type="button">Dismiss</button>
		</div>
	</div>
	<!-- end add item modalm popup -->

	<!-- JS -->
	<script src="js/jquery-3.5.1.min.js"></script>
	<script src="js/bootstrap.bundle.min.js"></script>
	<script src="js/jquery.magnific-popup.min.js"></script>
	<script src="js/smooth-scrollbar.js"></script>
	<script src="js/select2.min.js"></script>
	<script src="js/admin.js"></script>
</body>
</html>