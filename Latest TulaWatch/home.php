<?php
// Meta defaults
include 'inc/meta_defaults.php';
$title = "TulaWatch"; // This title will appear in the browser tab
$custom_desc = $org_desc;
$custom_prev = $org_prev;
include 'inc/head.php';
?>

<style>
  /* Global Reset */
  body {
    margin: 0;
    font-family: Arial, sans-serif;
    background: #0f0f10;
    color: #fff;
    overflow-x: hidden;
  }

  /* Section Spacing */
  .section {
    margin: 0 !important;
    padding: 0 !important;
  }

  /* Section Title */
  .section__title {
    font-size: 1.1rem;
    padding: 8px 15px;
    margin: 0;
    display: flex;
    justify-content: space-between;
    align-items: center;
  }

  .see-all-link {
    font-size: 1.1rem;
    padding: 0 6px;
    color: #ccc;
    text-decoration: none;
    opacity: 0.8;
  }

  /* Hero Banner */
  .hero {
    position: relative;
    width: 100%;
    height: 80vh; /* larger height for better image view */
    background-size: cover;
    background-position: center;
    margin: 0 !important;
    cursor: pointer;
  }
  .hero::before {
    content: "";
    position: absolute;
    top: 0; left: 0;
    width: 100%; height: 100%;
    background: rgba(0,0,0,0.35); /* lighter overlay */
    z-index: 1;
  }
  .hero__content {
    position: absolute;
    bottom: 20px;
    left: 20px;
    z-index: 2;
    color: white;
  }
  .hero__title {
    font-size: 2rem;
    margin-bottom: 5px;
    font-weight: bold;
  }
  .hero__desc {
    font-size: 1.1rem;
  }

  /* Hero Controls */
  .hero-controls button {
    position: absolute;
    top: 50%;
    transform: translateY(-50%);
    background: rgba(0, 0, 0, 0.5);
    color: #fff;
    font-size: 1.5rem;
    padding: 6px 12px;
    border: none;
    cursor: pointer;
    z-index: 3;
    border-radius: 4px;
  }
  .hero-controls .left { left: 10px; }
  .hero-controls .right { right: 10px; }

  /* Hero Dots */
  .hero-dots {
    position: absolute;
    bottom: 15px;
    left: 50%;
    transform: translateX(-50%);
    display: flex;
    gap: 8px;
    z-index: 4;
  }
  .hero-dot {
    width: 12px;
    height: 12px;
    border-radius: 50%;
    background: #999;
    cursor: pointer;
    transition: background 0.3s ease;
  }
  .hero-dot.active {
    background: #fff;
  }

  /* Carousel */
  .carousel-wrapper {
    position: relative;
    margin: 0 !important;
    padding: 0 !important;
  }
  .carousel {
    display: flex;
    overflow-x: auto;
    scroll-behavior: smooth;
    gap: 8px;
    padding: 0 10px !important;
  }
  .carousel::-webkit-scrollbar { display: none; }

  /* Cards */
  .card {
    flex: 0 0 auto;
    width: 160px;
    height: 220px;
    background-color: #111;
    border-radius: 6px;
    overflow: hidden;
    position: relative;
  }
  .card img {
    width: 100%;
    height: 100%;
    object-fit: cover;
  }
  .card__badge, .vj__badge {
    position: absolute;
    top: 5px;
    left: 5px;
    font-size: 0.6rem;
    padding: 2px 5px;
    border-radius: 3px;
    color: #fff;
    text-transform: uppercase;
  }
  .card__badge { background: red; }
  .vj__badge { background: #0055cc; }
  .card__title {
    position: absolute;
    bottom: 0;
    left: 0;
    right: 0;
    background: rgba(0,0,0,0.5);
    padding: 3px 5px;
    font-size: 0.75rem;
  }

  /* Carousel Buttons */
  .carousel-btn-left,
  .carousel-btn-right {
    position: absolute;
    top: 50%;
    transform: translateY(-50%);
    background: rgba(0, 0, 0, 0.5);
    color: #fff;
    font-size: 1.2rem;
    padding: 4px 8px;
    border: none;
    cursor: pointer;
    z-index: 2;
    display: none;
    border-radius: 4px;
  }
  .carousel-wrapper:hover .carousel-btn-left,
  .carousel-wrapper:hover .carousel-btn-right {
    display: block;
  }
  .carousel-btn-left { left: 0; }
  .carousel-btn-right { right: 0; }

  /* Subscription Plans - alternating container backgrounds */
  .plan {
    color: white;
    border-radius: 10px;
    padding: 20px;
    text-align: center;
    box-shadow: 0 4px 8px rgba(0,0,0,0.3);
    margin-bottom: 15px;
  }
  /* Dark blue background */
  .plan:nth-child(odd) {
    background-color: #003366;
  }
  /* Orange background */
  .plan:nth-child(even) {
    background-color: #ff6600;
  }

  .plan__title {
    font-size: 1.4rem;
    margin-bottom: 10px;
    font-weight: 700;
  }
  .plan__list {
    list-style: none;
    padding: 0;
    margin: 0 0 15px 0;
    text-align: left;
  }
  .plan__list li {
    color: white !important;
    margin: 5px 0;
  }
  .plan__price {
    font-size: 1.2rem;
    font-weight: bold;
  }
  .plan__price span {
    font-size: 0.8rem;
    font-weight: normal;
  }

  /* Buttons in Subscription Plans - alternate colors based on container */
  .plan:nth-child(odd) .plan-action-btn {
    background: #ff6600;
    color: white;
    border: none;
    padding: 12px 24px;
    font-size: 14px;
    font-weight: bold;
    border-radius: 6px;
    cursor: pointer;
    transition: background 0.3s ease, transform 0.2s ease;
    text-transform: uppercase;
    box-shadow: 0 4px 10px rgba(255, 102, 0, 0.3);
    width: 100%;
    margin-top: 15px;
  }
  .plan:nth-child(odd) .plan-action-btn:hover {
    background: #cc2200;
    transform: scale(1.05);
  }

  .plan:nth-child(even) .plan-action-btn {
    background: #003366;
    color: white;
    border: none;
    padding: 12px 24px;
    font-size: 14px;
    font-weight: bold;
    border-radius: 6px;
    cursor: pointer;
    transition: background 0.3s ease, transform 0.2s ease;
    text-transform: uppercase;
    box-shadow: 0 4px 10px rgba(0, 51, 102, 0.6);
    width: 100%;
    margin-top: 15px;
  }
  .plan:nth-child(even) .plan-action-btn:hover {
    background: #001933;
    transform: scale(1.05);
  }

  /* Responsive */
  @media (max-width: 768px) {
    .hero { height: 60vh; }
    .carousel { gap: 4px !important; padding: 0 6px !important; }
    .section__title { font-size: 1rem; padding: 6px 10px; }
    .plan { margin: 5px 0 !important; }
  }

  /* Space between subscription and previous section */
  .subscription-section {
    margin-top: 50px;
    margin-bottom: 50px;
  }
</style>

<body>
  <header class="header header--static">
    <?php include 'inc/header_nav.php'; ?>
  </header>

  <?php
  $heroQuery = $link->query("SELECT * FROM tula_movies ORDER BY created_at DESC LIMIT 4");
  $heroMovies = [];
  while ($row = $heroQuery->fetch_assoc()) {
    $heroMovies[] = $row;
  }
  ?>

  <section class="hero" id="hero-banner" onclick="window.location.href='watch?v=<?php echo $heroMovies[0]['movie_id']; ?>'" style="background-image: url('<?php echo $heroMovies[0]['movie_cover']; ?>');">
    <div class="hero__content">
      <h1 class="hero__title"><?php echo $heroMovies[0]['movie_title']; ?> By <?php echo $heroMovies[0]['movie_vj']; ?></h1>
      <p class="hero__desc">Enjoy the latest entertainment only on TulaWatch</p>
    </div>
    <div class="hero-controls">
      <button class="left" onclick="event.stopPropagation(); changeHero(-1)">❮</button>
      <button class="right" onclick="event.stopPropagation(); changeHero(1)">❯</button>
    </div>
    <div class="hero-dots" id="hero-dots"></div>
  </section>

  <script>
    const heroMovies = <?php echo json_encode($heroMovies); ?>;
    let currentHero = 0;
    const heroEl = document.getElementById("hero-banner");
    const dotsEl = document.getElementById("hero-dots");

    function changeHero(dir) {
      currentHero = (currentHero + dir + heroMovies.length) % heroMovies.length;
      updateHero();
    }

    function goToHero(index) {
      currentHero = index;
      updateHero();
    }

    function updateHero() {
      const movie = heroMovies[currentHero];
      heroEl.style.backgroundImage = `url('${movie.movie_cover}')`;
      heroEl.setAttribute("onclick", `window.location.href='watch?v=${movie.movie_id}'`);
      heroEl.querySelector(".hero__title").textContent = `${movie.movie_title} By ${movie.movie_vj}`;
      document.querySelectorAll(".hero-dot").forEach((dot, i) => dot.classList.toggle("active", i === currentHero));
    }

    heroMovies.forEach((_, index) => {
      const dot = document.createElement("div");
      dot.classList.add("hero-dot");
      if (index === 0) dot.classList.add("active");
      dot.addEventListener("click", (e) => {
        e.stopPropagation();
        goToHero(index);
      });
      dotsEl.appendChild(dot);
    });

    setInterval(() => changeHero(1), 5000);

    let startX = 0;
    heroEl.addEventListener("touchstart", (e) => startX = e.touches[0].clientX);
    heroEl.addEventListener("touchend", (e) => {
      const endX = e.changedTouches[0].clientX;
      if (startX - endX > 50) changeHero(1);
      else if (endX - startX > 50) changeHero(-1);
    });

    function scrollCarousel(id, dir) {
      const el = document.querySelector(id);
      if (el) el.scrollBy({ left: dir * 200, behavior: 'smooth' });
    }
  </script>

  <?php
  function renderCarousel($title, $query, $type = 'movie', $pageLink = '#') {
    global $link;
    $id = strtolower(str_replace(' ', '-', $title));
    echo '<section class="section">
      <div class="section__title">
        <span>' . $title . '</span>
        <div class="section-controls">
          <a href="' . $pageLink . '" class="see-all-link">›</a>
        </div>
      </div>
      <div class="carousel-wrapper">
        <button class="carousel-btn-left" onclick="scrollCarousel(\'#carousel-' . $id . '\', -1)">❮</button>
        <div class="carousel" id="carousel-' . $id . '">' ;

    if ($result = $link->query($query)) {
      while ($row = $result->fetch_assoc()) {
        $cover = $type === 'tv' ? $row['livetv_cover'] : ($type === 'series' ? $row['serie_cover'] : $row['movie_cover']);
        $titleItem = $type === 'tv' ? $row['livetv_title'] : ($type === 'series' ? $row['serie_title'] : $row['movie_title']);
        $vj = $row['movie_vj'] ?? $row['serie_vj'] ?? '';
        $genre = $type === 'movie' ? ($row['genre'] ?? '') : '';
        $linkTo = $type === 'tv' ? 'tele?Ch=' . $row['livetv_id'] : ($type === 'series' ? 'episodes?v=' . $row['serie_id'] : 'watch?v=' . $row['movie_id']);

        echo '<div class="card">
          <a href="' . $linkTo . '">
            <img src="' . $cover . '" alt="">
            ' . ($type === 'tv' ? '<div class="card__badge">Live</div>' : '<div class="vj__badge">' . $vj . '</div>') . '
            <div class="card__title">' . $titleItem . ($genre !== 'animation' && $genre !== '' ? ' | ' . $genre : '') . '</div>
          </a>
        </div>';
      }
    }

    echo '</div>
        <button class="carousel-btn-right" onclick="scrollCarousel(\'#carousel-' . $id . '\', 1)">❯</button>
      </div>
    </section>';
  }

  // Carousels
  renderCarousel("Spark TV Soaps", "SELECT * FROM tula_series WHERE series_type='sparktvsoaps' ORDER BY created_at DESC LIMIT 10", 'series', 'spark-tv-soaps.php');
  renderCarousel("Live TV Channels", "SELECT * FROM tula_tv ORDER BY RAND() LIMIT 10", 'tv','livetv.php');
  renderCarousel("Latest Series", "SELECT * FROM tula_series ORDER BY created_at DESC LIMIT 10", 'series', 'series.php');
  renderCarousel("Translated Movies", "SELECT * FROM tula_movies WHERE is_trans='0' ORDER BY RAND() LIMIT 10", 'movie', 'movies.php');
  renderCarousel("Novela E Plus Soaps & Sino Drama", "SELECT * FROM tula_series WHERE series_type='novela' ORDER BY created_at DESC LIMIT 10", 'series', 'novela.php');
  renderCarousel("Animations", "SELECT * FROM tula_movies WHERE genre='animation' ORDER BY RAND() LIMIT 10", 'movie', 'movies.php');
  ?>

  <!-- Subscription Plans Section -->
  <section class="section subscription-section" style="padding: 40px 0;">
    <div class="container" style="max-width: 1200px; margin: 0 auto;">
      <div style="text-align: center; margin-bottom: 30px; color: white;">
        <h2 class="section__title" style="justify-content: center;">Choose Your Preferred TulaWatch Subscription Now to Stream All Your TV Soaps, Movies, Series & Live Channels</h2>
        <p style="max-width: 700px; margin: 0 auto; font-size: 1rem; opacity: 0.8;">Select from flexible subscription plans designed to suit your entertainment needs.</p>
      </div>
      <div class="row" style="display: flex; flex-wrap: wrap; gap: 20px; justify-content: center;">
        <div class="col-12 col-md-4">
          <div class="plan">
            <h3 class="plan__title">A DAY</h3>
            <ul class="plan__list">
              <li>TulaWatch Originals</li>
              <li>Unlimited Access To Downloads + Streams</li>
              <li>Limited Access to only 24 Hrs</li>
              <li>TV channels</li>
            </ul>
            <span class="plan__price">UGX 2,000 <span>Per Day</span></span>
            <a href="pay_money?s=TulaWatchPay1">
              <button class="plan-action-btn" type="button">CLICK TO PAY NOW</button>
            </a>
          </div>
        </div>
        <div class="col-12 col-md-4">
          <div class="plan">
            <h3 class="plan__title">A WEEK</h3>
            <ul class="plan__list">
              <li>TulaWatch Originals</li>
              <li>Switch plans or cancel anytime</li>
              <li>Stream 65+ top Live</li>
              <li>Limited to only to 7 Days Access</li>
            </ul>
            <span class="plan__price">UGX 8,000<span> Per Week</span></span>
            <a href="pay_money?s=TulaWatchPay2">
              <button class="plan-action-btn" type="button">CLICK TO PAY NOW</button>
            </a>
          </div>
        </div>
        <div class="col-12 col-md-4">
          <div class="plan">
            <h3 class="plan__title">A MONTH</h3>
            <ul class="plan__list">
              <li>TulaWatch Originals</li>
              <li>Switch plans or cancel anytime</li>
              <li>Stream 65+ top Live</li>
              <li>TV channels</li>
            </ul>
            <span class="plan__price">UGX 25,000<span> Per Month</span></span>
            <a href="pay_money?s=TulaWatchPay3">
              <button class="plan-action-btn" type="button">CLICK TO PAY NOW</button>
            </a>
          </div>
        </div>
        <div class="col-12 col-md-4">
          <div class="plan">
            <h3 class="plan__title">3 MONTHS</h3>
            <ul class="plan__list">
              <li>TulaWatch Originals</li>
              <li>3 Months - <strike><b>UGX 5,000</b></strike></li>
              <li>Stream 65+ top Live</li>
              <li>TV channels</li>
            </ul>
            <span class="plan__price">UGX 70,000<span> Per 3 Month</span></span>
            <a href="pay_money?s=TulaWatchPay4">
              <button class="plan-action-btn" type="button">CLICK TO PAY NOW</button>
            </a>
          </div>
        </div>
        <div class="col-12 col-md-4">
          <div class="plan">
            <h3 class="plan__title">6 MONTHS</h3>
            <ul class="plan__list">
              <li>TulaWatch Originals</li>
              <li>5 Months + 1 Month Free (6 Months).</li>
              <li>Stream 65+ top Live</li>
              <li>TV channels</li>
            </ul>
            <span class="plan__price">UGX 125,000<span> Per 6 Month & Get 1 Month Free.</span></span>
            <a href="pay_money?s=TulaWatchPay5">
              <button class="plan-action-btn" type="button">CLICK TO PAY NOW</button>
            </a>
          </div>
        </div>
        <div class="col-12 col-md-4">
          <div class="plan">
            <h3 class="plan__title">A YEAR</h3>
            <ul class="plan__list">
              <li>10 Months + 2 Months free</li>
              <li>Switch plans or cancel anytime</li>
              <li>Unlimited Downloads + streaming</li>
              <li>All TV channels + Movies & Series</li>
            </ul>
            <span class="plan__price">UGX 225,000<span> Per Year.</span></span>
            <a href="pay_money?s=TulaWatchPay6">
              <button class="plan-action-btn" type="button">CLICK TO PAY NOW</button>
            </a>
          </div>
        </div>
      </div>
    </div>
  </section>

  <?php include 'inc/footer.php'; ?>
</body>
