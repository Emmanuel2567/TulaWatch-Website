<?php
$current_url = strtok($current_url, '?'); // base path
$query_params = $_GET;
?>
<div class="row">
	<div class="col-12 col-xl-8">
		<!-- comments and reviews -->
		<?php
		// Set up pagination
		$limit = 5; // comments per page
		$page = isset($_GET['page']) && is_numeric($_GET['page']) ? (int) $_GET['page'] : 1;
		$offset = ($page - 1) * $limit;

		// Count total comments
		$stmt_total = $link->prepare("SELECT COUNT(*) FROM comments WHERE comment_content_type = ? AND comment_content_id = ?");
		$stmt_total->bind_param("si", $content_type, $content_id);
		$stmt_total->execute();
		$stmt_total->bind_result($total_comments);
		$stmt_total->fetch();
		$stmt_total->close();

		$total_pages = ceil($total_comments / $limit);

		// Fetch paginated comments
		$comments = [];
		$stmt = $link->prepare("SELECT c.*, u.username, u.profile_image FROM comments c JOIN users u ON c.comment_user_id = u.id WHERE c.comment_content_type = ? AND c.comment_content_id = ? ORDER BY c.comment_created_at DESC LIMIT ?, ?");
		$stmt->bind_param("siii", $content_type, $content_id, $offset, $limit);
		$stmt->execute();
		$result = $stmt->get_result();
		while ($row = $result->fetch_assoc()) {
		    $comments[] = $row;
		}
		?>
		<div class="comments">
			<!-- tabs nav -->
			<ul class="nav nav-tabs comments__title comments__title--tabs" id="comments__tabs" role="tablist">
				<li class="nav-item">
					<a class="nav-link" data-toggle="tab" href="#tab-2" role="tab" aria-controls="tab-2" aria-selected="false">
						<h4>Comments on <?= $content_title;?></h4>
					</a>
				</li>
			</ul>
			<!-- end tabs nav -->
			<!-- reviews -->
			<div>
				<ul class="reviews__list">
					<?php if (count($comments) > 0): ?>
					<?php foreach ($comments as $comment): ?>
					<li class="reviews__item">
						<div class="reviews__autor">
							<img class="reviews__avatar" src="<?= $comment['profile_image'] ?? 'img/avatar.svg'; ?>" alt="">
							<span class="reviews__name"><?= htmlspecialchars($comment['username']); ?></span>
							<span class="reviews__time"><?= date('d.m.Y, H:i', strtotime($comment['comment_created_at'])); ?></span>
						</div>
						<p class="reviews__text"><?= nl2br(htmlspecialchars($comment['comment_text'])); ?></p>
					</li>
					<?php endforeach; ?>
					<?php else: ?>
						<li><p class="text-muted">No comments yet. Be the first to comment!</p></li>
					<?php endif; ?>
				</ul>

				<div class="catalog__paginator-wrap catalog__paginator-wrap--comments">
				    <span class="catalog__pages"><?= $page; ?> of <?= $total_pages; ?></span>
				    <ul class="catalog__paginator">

				        <?php
				        // Preserve existing GET parameters except "page"
				        unset($query_params['page']);
				        $base_url = $current_url . '?' . http_build_query($query_params);
				        $separator = empty($query_params) ? '' : '&';
				        ?>

				        <?php if ($page > 1): ?>
				            <li>
				                <a href="<?= $base_url . $separator . 'page=' . ($page - 1); ?>">
				                    <i class="fa-regular fa-arrow-left"></i>
				                </a>
				            </li>
				        <?php endif; ?>

				        <?php for ($i = 1; $i <= $total_pages; $i++): ?>
				            <li class="<?= $i === $page ? 'active' : ''; ?>">
				                <a href="<?= $base_url . $separator . 'page=' . $i; ?>"><?= $i; ?></a>
				            </li>
				        <?php endfor; ?>

				        <?php if ($page < $total_pages): ?>
				            <li>
				                <a href="<?= $base_url . $separator . 'page=' . ($page + 1); ?>">
				                    <i class="fa-regular fa-arrow-right"></i>
				                </a>
				            </li>
				        <?php endif; ?>

				    </ul>
				</div>

				<form action="qw/new-comment.php" method="POST" class="reviews__form">
					<input type="hidden" name="comment_content_id" value="<?= $content_id; ?>">
					<input type="hidden" name="comment_user_id" value="<?= $_SESSION['id']; ?>">
					<input type="hidden" name="comment_content_type" value="<?= $content_type; ?>">
					<div class="row">
						<div class="col-12">
							<div class="sign__group">
								<textarea name="comment_text" class="sign__textarea" placeholder="Write a comment about <?= strtolower($content_title); ?>" required></textarea>
							</div>
						</div>
						<div class="col-12">
							<button type="submit" name="submit_comment" class="sign__btn">Publish</button>
						</div>
					</div>
				</form>
			</div>
			<!-- end reviews -->	
		</div>
		<!-- end comments and reviews -->
	</div>

	<div class="col-12 col-xl-4">
		<div class="sidebar sidebar--mt">
			<!-- new items -->
			<div class="row row--grid">
				<div class="col-12">
					<h5 class="sidebar__title">Recommended</h5>
				</div>
				<?php 
					$query = "
							SELECT 'live' AS content_type, livetv_id AS id, livetv_cover AS cover, livetv_title AS title, livetv_desc AS description 
								  FROM tula_tv
								  UNION
								  SELECT 'movie' AS content_type, movie_id AS id, movie_cover AS cover, movie_title AS title, movie_desc AS description 
								  FROM tula_movies
								  UNION
								  SELECT 'series' AS content_type, serie_id AS id, serie_cover AS cover, serie_title AS title, serie_desc AS description 
								  FROM tula_series
								  ORDER BY RAND()
								  LIMIT 6
								";
								if ($result = $link->query($query)) {
								    while ($row = $result->fetch_assoc()) {
								        $type = $row['content_type'];
								        $id = $row['id'];
								        $cover = $row['cover'];
								        $title = $row['title'];
								        $desc = $row['description'];

								        // Generate link depending on content type
								        if ($type == 'live') {
								            $link_url = "tele?Ch=" . $id;
								            $label = "LIVE";
								            $tag = "Live TV";
								            $icon = '<i class="fa-light fa-tv-retro mr-2"></i>';
								        } elseif ($type == 'movie') {
								            $link_url = "watch?v=" . $id . "&title=" . urlencode($title);
								            $label = "MOVIE";
								            $tag = "Movie";
								            $icon = '<i class="fa-light fa-film mr-2"></i>';
								        } else {
								            $link_url = "episodes?v=" . $id . "&title=" . urlencode($title);
								            $label = "SERIES";
								            $tag = "Series";
								            $icon = '<i class="fa-light fa-clapperboard mr-2"></i>';
								        }
					            ?>
								<div class="col-6 col-sm-4 col-md-3 col-xl-6">
						            <div class="card">
						                <a href="<?php echo $link_url; ?>" class="card__cover">
						                    <div class="position-relative w-100">
						                        <img src="<?php echo $cover; ?>" alt="<?php echo $title; ?>" class="position-absolute w-100" style="object-fit: cover;">
						                    </div>
						                </a>
						                <span class="card__rating"><?php echo $icon; ?> <?php echo $label; ?></span>
						                <h3 class="card__title"><a href="<?php echo $link_url; ?>"><?php echo $title; ?></a></h3>
						                <ul class="card__list">
						                    <li><?php echo $tag; ?></li>
						                </ul>
						            </div>
						        </div>
								<?php } $result->free(); } ?>

							</div>
							<!-- end new items -->
						</div>
	</div>
</div>