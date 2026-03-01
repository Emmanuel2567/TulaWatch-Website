<?php
	$search_query = $_GET["qr"];
	include 'inc/head.php';
?>
  <!-- end header -->
 <body>

	<!-- sidebar -->
	<?php include 'inc/sidebar.php';?>
	<!-- Use "show" to display the expanded dropdown or leave it blank to disable code is  $content_dropdown_status = "show";  -->

	<!-- end sidebar -->
	<!-- main content -->
	<section class="section section--head section--head-fixed section--gradient section--details-bg"><main class="main">
		<div class="container-fluid">
			<div class="row">
				<!-- main title -->
				<div class="col-12">
					<div class="main__title">
						<h2>Live TV Channels</h2>
						
							<span class="main__title-stat"><?php $sql="SELECT livetv_id FROM tula_tv ORDER BY livetv_id";

						if ($result=mysqli_query($link,$sql))
 					{
 					// Return the number of rows in result set
  						$rowcount=mysqli_num_rows($result); printf(" %d\n",$rowcount);
 					// Free result set
  					mysqli_free_result($result); } ?> Total TV Channels</span>

						<span class="main__title-stat">Edit & update</span>

						<div class="main__title-wrap">
							<!-- filter sort -->
							<div class="filter" id="filter__sort">
								<span class="filter__item-label">Sort by:</span>

								<div class="filter__item-btn dropdown-toggle" role="navigation" id="filter-sort" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
									<input type="button" value="Date created">
									<span></span>
								</div>

								<ul class="filter__item-menu dropdown-menu scrollbar-dropdown" aria-labelledby="filter-sort">
									<li>Date created</li>
									<li>Release year</li>
									<li>Views</li>
								</ul>
							</div>
							<!-- end filter sort -->

							<!-- search -->
							<form action="" method="GET" class="main__title-form">
								<input type="text" name="qr" placeholder="Find live to manage...">
								<button type="button">
									<svg width="18" height="18" viewBox="0 0 18 18" fill="none" xmlns="http://www.w3.org/2000/svg"><circle cx="8.25998" cy="8.25995" r="7.48191" stroke="#2F80ED" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></circle><path d="M13.4637 13.8523L16.3971 16.778" stroke="#2F80ED" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path></svg>
								</button>
							</form>
							<!-- end search -->
							
						</div>
					</div>
				</div>
				<!-- end main title -->

				<!-- live -->
				<div class="col-12">
					<div class="main__table-wrap">
					<?php 
$query = "SELECT * FROM tula_tv WHERE livetv_title  LIKE '%{$search_query}%' ORDER BY updated_on DESC";
					echo'<table class="main__table">
							<thead>
								<tr>
									<th>ID</th>
									<th>TITLE</th>
                                    <th>VIEWS</th>
									<th>CREATION DATE</th>
									<th>ACTIONS</th>
								</tr>
							</thead>
						<tbody>';

						if ($result = $link->query($query)) {
    while ($row = $result->fetch_assoc()) {
      $livetv_id = $row["livetv_id"];
        $livetv_cover = $row["livetv_cover"];
        $livetv_title = $row["livetv_title"];
        $livetv_format = $row["livetv_format"];
        $livetv_quality = $row["livetv_quality"];
        $tv_views = $row["tv_views"];
        $livetv_desc = $row["livetv_desc"];
        $streamlink = $row["streamlink"];
        $created_at = $row["created_at"];
        $updated_on = $row["updated_on"];
						echo'<tr>
									<td>
										<div class="main__table-text">'.$livetv_id.'</div>
									</td>
									<td>
										<div class="main__user">
											<div class="main__avatar">
												<img src="'.$livetv_cover.'" alt="'.$livetv_title.'" alt="">
											</div>
											<div class="main__meta">
												<h3>'.$livetv_title.'</h3>
												<span> '.$livetv_quality.'</span>
											</div>
										</div>
									</td>
                                    <td> 
                                    <div class="main__table-text">' .$tv_views.'</div>
                                    </td>
									<td>
										<div class="main__table-text">'.$created_at.'</div>
									</td>
									<td>
										<div class="main__table-btns">
											<a href="edit-livetv.php?v='.$livetv_id.'" class="main__table-btn main__table-btn--edit">
												<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"><path d="M22,7.24a1,1,0,0,0-.29-.71L17.47,2.29A1,1,0,0,0,16.76,2a1,1,0,0,0-.71.29L13.22,5.12h0L2.29,16.05a1,1,0,0,0-.29.71V21a1,1,0,0,0,1,1H7.24A1,1,0,0,0,8,21.71L18.87,10.78h0L21.71,8a1.19,1.19,0,0,0,.22-.33,1,1,0,0,0,0-.24.7.7,0,0,0,0-.14ZM6.83,20H4V17.17l9.93-9.93,2.83,2.83ZM18.17,8.66,15.34,5.83l1.42-1.41,2.82,2.82Z"/></svg>
											</a>
											<a href="#" class="main__table-btn main__table-btn--delete">
												<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"><path d="M10,18a1,1,0,0,0,1-1V11a1,1,0,0,0-2,0v6A1,1,0,0,0,10,18ZM20,6H16V5a3,3,0,0,0-3-3H11A3,3,0,0,0,8,5V6H4A1,1,0,0,0,4,8H5V19a3,3,0,0,0,3,3h8a3,3,0,0,0,3-3V8h1a1,1,0,0,0,0-2ZM10,5a1,1,0,0,1,1-1h2a1,1,0,0,1,1,1V6H10Zm7,14a1,1,0,0,1-1,1H8a1,1,0,0,1-1-1V8H17Zm-3-1a1,1,0,0,0,1-1V11a1,1,0,0,0-2,0v6A1,1,0,0,0,14,18Z"/></svg>
											</a>
										</div>
									</td>
								</tr>';
							} $result->free(); } ?>
							</tbody>
						</table>
					</div>
				</div>
				<!-- end live -->

				<!-- new modal -->
							<?php 
$query = "SELECT * FROM tula_TV_ssuunaian WHERE livetv_id='" . $livetv_id . "'";
if ($result = $link->query($query)) {
    while ($row = $result->fetch_assoc()) {
      $livetv_id = $row["livetv_id"];
        $livetv_cover = $row["livetv_cover"];
        $livetv_title = $row["livetv_title"];
        $livetv_format = $row["livetv_format"];
        $livetv_quality = $row["livetv_quality"];
        $livetv_desc = $row["livetv_desc"];
        $streamlink = $row["streamlink"];
        $created_at = $row["created_at"];
        $updated_on = $row["updated_on"];
								echo'<div id="modal-edit" class="col-12 col-lg-6 zoom-anim-dialog mfp-hide modal">
										<form action="inc/updateliveact.php?v="'.$livetv_id.'" method="post" class="form">
											<div class="row">
												<div class="col-12">
													<h4 class="sign__title">Edit '.$livetv_title.'</h4>
												</div>

												<div class="col-12 col-md-6 col-lg-12">
													<div class="sign__group">
														<label class="sign__label" for="livetv_title">Edit Title</label>
														<input id="livetv_title" name="livetv_title" class="form__input" value="'.$livetv_title.'">
													</div>
												</div>


												<div class="col-12 col-md-6 col-lg-12">
													<div class="sign__group">
														<label class="sign__label" for="streamlink">Stream link</label>
														<input type="text" id="streamlink" name="streamlink" class="form__input" value="'.$streamlink.'">
													</div>
												</div>

												<div class="col-12 col-md-6 col-lg-12">
													<div class="form__group">
											<textarea id="livetv_desc" name="livetv_desc" class="form__textarea" placeholder="'.$livetv_desc.'"></textarea> 
										</div>
												</div>


												<div class="col-12">
													<button class="form__btn" type="submit">Update</button>
												</div>
											</div>
										</form>
									</div>';
							} $result->free(); } ?>
									<!-- end new modal -->

				<!-- paginator -->
				<div class="col-12">
					<div class="paginator">
						<span class="paginator__pages">10 from 14 452</span>

						<ul class="paginator__paginator">
							<li>
								<a href="#">
									<svg width="14" height="11" viewBox="0 0 14 11" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M0.75 5.36475L13.1992 5.36475" stroke-width="1.2" stroke-linecap="round" stroke-linejoin="round"></path><path d="M5.771 10.1271L0.749878 5.36496L5.771 0.602051" stroke-width="1.2" stroke-linecap="round" stroke-linejoin="round"></path></svg>
								</a>
							</li>
							<li class="active"><a href="#">1</a></li>
							<li><a href="#">2</a></li>
							<li><a href="#">3</a></li>
							<li><a href="#">4</a></li>
							<li>
								<a href="#">
									<svg width="14" height="11" viewBox="0 0 14 11" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M13.1992 5.3645L0.75 5.3645" stroke-width="1.2" stroke-linecap="round" stroke-linejoin="round"></path><path d="M8.17822 0.602051L13.1993 5.36417L8.17822 10.1271" stroke-width="1.2" stroke-linecap="round" stroke-linejoin="round"></path></svg>
								</a>
							</li>
						</ul>
					</div>
				</div>
				<!-- end paginator -->
			</div>
		</div>
	</main>
	<!-- end main content -->

	<!-- modal delete -->
	<div id="modal-delete" class="zoom-anim-dialog mfp-hide modal">
		<h6 class="modal__title">Item delete</h6>

		<p class="modal__text">Are you sure to permanently delete this item?</p>

		<div class="modal__btns">
			<a href="inc/deletecontentact.php?v=<?php echo $livetv_id;?>&nxt=livetv.php" class="modal__btn modal__btn--apply">Delete</a>
			<button class="modal__btn modal__btn--dismiss" type="button">Dismiss</button>
		</div>
	</div>
	<!-- end modal delete -->

	<!-- JS -->
	<script src="js/jquery-3.5.1.min.js"></script>
	<script src="js/bootstrap.bundle.min.js"></script>
	<script src="js/jquery.magnific-popup.min.js"></script>
	<script src="js/smooth-scrollbar.js"></script>
	<script src="js/select2.min.js"></script>
	<script src="js/admin.js"></script>
</body>
</html>