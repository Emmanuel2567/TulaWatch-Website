  <?php
  // Final Injections
  $desc = "$custom_desc";
  $preview = "$custom_prev";
  // Variables
  $shorticon = "icon/favicon-32x32.png";
  $current_url = (isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? "https" : "http") . "://$_SERVER[HTTP_HOST]$_SERVER[REQUEST_URI]";
  ?>
  <meta charset="utf-8">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1, minimal-ui" />
  <meta name="author" content="Ewajju Emmanuel">
  <meta name="title" content="TulaWatch : <?php echo $title; ?>">
  <meta name="keywords" content="TulaWatch, MCF TV, Mutundwe Christian Fellowship TV, MCF Eternal Life TV, MCF TV Uganda, Watch Uganda Live TV Online, Free Uganda Live TV, Free Naija Live TV, Free Kenya Live TV, Free Congo Live TV, Free Tanzania Live TV, Free Rwanda Live TV, Free South Sudan Live TV, Free Congo Live TV, TulaWatch ,Ewajju Emmanuel, TulaWatch Live TV, Ewajju Emmanuel, Picha, Enjogerere, Firimu, VJ MK Kisuule, VJ Kriss Sweet, Kriss Sweet with a K, VJ MK Kisuule SPARK TV, VJ Junior, VJ Jingo, VJ Emmy, VJ Muba, VJ Khan Li, VJ Sammy, VJ Shao Khan, VJ Dan Dee, VJ Waza, VJ Kevo, on SPARK TV, ku SPARK TV, Series, SPARK TV Soaps, Bukedde TV Livestream, Spark TV Livestream, NTV Uganda, NBS, Ugandan translated Movies,KBS Series, SPARK TV Soaps,Spark Tv Live, Kampala, Uganda, Masaka, Live Stream, Uganda Live Stream, Baguma on TOP TV, Nabbosa Baguma, Nabbosa TOP TV, Home">
  <meta name="description" content="<?php echo $desc; ?>" />

  <!-- Open Graph  -->
  <meta property="og:type" content="video.other">
  <meta property="og:url" content="<?php echo $current_url;?>">
  <meta property="og:title" content="TulaWatch : <?php echo $title; ?>">
  <meta property="og:description" content="<?php echo $desc; ?>">
  <meta property="og:image" itemprop="image" content="<?php echo $preview; ?>">

  <!-- Twitter -->
  <meta property="twitter:card" content="summary_large_image">
  <meta property="twitter:url" content="<?php echo $current_url;?>">
  <meta property="twitter:title" content="TulaWatch : <?php echo $title; ?>">
  <meta property="twitter:description" content="<?php echo $desc; ?>">
  <meta property="twitter:image" content="<?php echo $preview; ?>">

  <!-- for ios 7 style, multi-resolution icon of 152x152 -->
  <meta name="apple-mobile-web-app-capable" content="yes">
  <meta name="apple-mobile-web-app-status-barstyle" content="black-translucent">
  <link rel="apple-touch-icon" href="<?php echo $shorticon; ?>">
  <meta name="apple-mobile-web-app-title" content="TulaWatch">

  <!-- for Chrome on Android, multi-resolution icon of 196x196 -->
  <meta name="mobile-web-app-capable" content="yes">
  <link rel="shortcut icon" sizes="196x196" href="<?php echo $shorticon; ?>">

  <!-- Robot Meta Tag -->
  <meta name="robots" content="<?php echo $title; ?> : Watch All Your Favorite Ugandan Tv Channels,Series & Movies On www.tulawatch.com">
  <!-- Canonical Tag -->
  <link rel="canonical" href="<?php echo $current_url;?>">