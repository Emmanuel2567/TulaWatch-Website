<?php
// Prepare MySQL details to forward to the act page
$targetID =   $_GET["targetID"];
$targetIDFieldName =   $_GET["targetIDFieldName"];
$targetMysqlTable =   $_GET["targetMysqlTable"];
$targetRowName =   $_GET["targetRowName"];
?>


<?php session_start();
/* Starts the session */
if(!isset($_SESSION['UserData']['Username'])){
header("location:login.php");
exit;
}
?>
<?php include '../../inc/config.php';?>
<!DOCTYPE html>
<html lang="en">
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">

	<!-- CSS -->
	<link rel="stylesheet" href="../css/bootstrap-reboot.min.css">
	<link rel="stylesheet" href="../css/bootstrap-grid.min.css">
	<link rel="stylesheet" href="../css/magnific-popup.css">
	<link rel="stylesheet" href="../css/select2.min.css">
	<link rel="stylesheet" href="../css/admin.css">

	<!-- Favicons -->
	<link rel="icon" type="image/png" href="../icon/favicon-32x32.png" sizes="32x32">
	<link rel="apple-touch-icon" href="../icon/favicon-32x32.png">

	<meta name="description" content="">
	<meta name="keywords" content="">
	<meta name="author" content="">
	<title>Admin</title>

</head>
 <!-- end header -->
 <body>
	<!-- main content -->
	<main>
		<div class="container">
			<div class="row">
				<!-- main title -->
				<div class="col-12">
					<div class="main__title">
						<h2>Update source | Powered by Emmanuel Ewajju Uploader (test version)</h2>
					</div>
				</div>
				<!-- end main title -->

				<!-- form -->
				<div class="col-12">
					<form action="sql_update_img.php?targetID=<?php echo "$targetID";?>&targetIDFieldName=<?php echo "$targetIDFieldName";?>&targetMysqlTable=<?php echo "$targetMysqlTable";?>&targetRowName=<?php echo "$targetRowName";?>&author=ssuunaian" method="post" class="form">
						<div class="row">
							<div class="col-12 col-md-5 form__cover">
								<div class="row">
									<div class="col-12 col-sm-6 col-md-12">
										<div class="form__img">
											<label for="form__img-upload">Upload TV cover <br> (coming soon)</label>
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
											<h2>Paste a raw link or a video link of a YouTube video, remember to update the format to match</h2>
											<h3>ID:<?php echo "$targetID";?> in <?php echo "$targetMysqlTable";?></h3>
										</div>
									</div>

									<div class="col-12 col-lg-12">
										<div class="form__group form__group--link">
											<input type="text" class="form__input" name="img_url" placeholder="Paste a raw link or a video link of a YouTube video, remember to update the format to match">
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
				<!-- end form -->
			</div>
		</div>
	</main>
	<!-- end main content -->

	<!-- JS -->
	<script src="../js/jquery-3.5.1.min.js"></script>
	<script src="../js/bootstrap.bundle.min.js"></script>
	<script src="../js/jquery.magnific-popup.min.js"></script>
	<script src="../js/smooth-scrollbar.js"></script>
	<script src="../js/select2.min.js"></script>
	<script src="../js/admin.js"></script>
</body>
</html>