<?php
  // Meta Injections
  include 'inc/meta_defaults.php';
  $title = "TulaShop";
  $custom_desc = $org_desc;
  $custom_prev = $org_prev;
  // End Meta Injections
  include 'inc/head.php';
?>

<body>
	<!-- header (hidden style) -->
	<!-- header (hidden style) -->
<?php include 'inc/header.php';?>
	<!-- end header -->
	
	<!-- head -->
<?php include 'inc/breadcrumb.php';?>
	<!-- end head -->
	
	<!-- about -->
	<section class="section section--pb0">
		<div class="container">
			<div class="row">
				<!-- section text -->
				<div class="col-12"
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>TulaShop</title>
    <style>
        body {
            font-family: 'Arial', sans-serif;
            margin: 20px;
            color: white;
        }

       .unique-header {
            text-align: center;
            margin-bottom: 20px;
        }
        
        .unique-section {
            text-align: center;
            margin-bottom: 20px;
        }

        .product {
            border: 1px solid #ccc;
            padding: 10px;
            margin-bottom: 20px;
        }

        img {
            max-width: 100%;
            height: auto;
            margin-bottom: 10px;
        }

        .unique-button {
            background-color: green;
            color: white;
            padding: 10px;
            border: none;
            border-radius: 5px;
            cursor: pointer
            margin: center;
        }

        }
    </style>
</head>
<body>

    <header class="unique-header">
        <h1>Welcome to the Tula Shop.</h1>
    </header>

    <section class="unique-section">
        <h2>Featured Products:</h2>

        <div class="product">
            <img src="https://i.ibb.co/HYyVH5k/Prima-Donnas-T-shirt-Tula-Watch.jpg" alt="T-Shirt 1">
            <h3>Prima Donnas Classic T-Shirt</h3>
            <p>High-quality cotton T-shirt with the TulaWatch logo we do delivery anywhere within Ugaanda.</p>
            <p>Price: UGX 30,000</p>
      <button class="unique-button" onclick="purchaseViaWhatsApp('+256700204316')">Buy Now on WhatsApp</button>

<script>
    function purchaseViaWhatsApp(whatsappNumber) {
        // Customize the message with additional details if needed
        let message = "Hello TulaWatch, I'm interested in your products. I found them on your website: ";
        
        // Replace 'YOUR_WEBSITE_LINK' with the actual link to your webpage
        let webpageLink = 'https://www.tulawatch.com/shop';
        
        // Append the webpage link to the message
        message += webpageLink;

        // Create a WhatsApp link with the pre-filled message
        let whatsappLink = `https://wa.me/${256700204316}?text=${encodeURIComponent(message)}`;

        // Open the WhatsApp link in a new tab
        window.open(whatsappLink, '_blank');
    }
</script>


</body>
</html>

</div>
				<!-- end section text -->
			</div>
		</div>
	</section>
	<!-- end about -->

	<!-- footer -->
	<?php include 'inc/footer.php';?>
