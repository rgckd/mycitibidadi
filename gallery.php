<!DOCTYPE html>
<html lang="en">
<head>
	<meta charset="UTF-8">
	<title>Gallery - MyCiti Layout, Bidadi</title>
	<meta name="author" content="MyCiti Layout, Bidadi">
	<meta name="description" content="Photo gallery of MyCiti Layout, Bidadi - events, facilities, and community life">
	<meta name="keywords" content="MyCiti Layout, Bidadi, Gallery, Photos, Community Events">
	<!-- Mobile Specific Meta -->
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<link rel="shortcut icon" href="assets/img/fv.png" type="image/x-icon">
	<link rel="stylesheet" href="assets/css/owl.carousel.css">
	<link rel="stylesheet" href="assets/css/fontawesome-all.css">
	<link rel="stylesheet" href="assets/css/flaticon.css">
	<link rel="stylesheet" href="assets/css/animate.css">
	<link rel="stylesheet" href="assets/css/bootstrap.min.css">
	<link rel="stylesheet" href="assets/css/video.min.css">
	<link rel="stylesheet" href="assets/css/it-source.css">
	<link rel="stylesheet" href="assets/css/mcoa-promo.css?v=20261205b">
	<style>
		.gallery-container {
			background: #f8f9fa;
			padding: 120px 0 80px;
			min-height: calc(100vh - 300px);
			margin-top: 0;
			position: relative;
			z-index: 2;
		}

		#it-up-footer {
			position: relative;
			z-index: 1;
			overflow: hidden;
		}

		#it-up-footer:before {
			top: 0;
			height: 100%;
		}
		
		.gallery-content-wrapper {
			background: white;
			padding: 60px 40px;
			border-radius: 15px;
			box-shadow: 0 10px 40px rgba(0,0,0,0.1);
			text-align: center;
			max-width: 900px;
			margin: 0 auto;
		}
		
		.gallery-icon {
			width: 120px;
			height: 120px;
			background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
			border-radius: 50%;
			margin: 0 auto 30px;
			display: flex;
			align-items: center;
			justify-content: center;
			box-shadow: 0 10px 30px rgba(102, 126, 234, 0.3);
		}
		
		.gallery-icon i {
			font-size: 60px;
			color: white;
		}
		
		.gallery-header h1 {
			font-size: 42px;
			font-weight: 700;
			color: #333;
			margin-bottom: 20px;
		}
		
		.gallery-header p {
			font-size: 18px;
			color: #666;
			line-height: 1.8;
			margin-bottom: 40px;
		}
		
		.gallery-features {
			display: grid;
			grid-template-columns: repeat(2, 1fr);
			gap: 25px;
			margin: 40px 0;
			text-align: left;
		}
		
		.feature-item {
			padding: 25px;
			background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
			border-radius: 12px;
			color: white;
			transition: transform 0.3s, box-shadow 0.3s;
		}
		
		.feature-item:hover {
			transform: translateY(-5px);
			box-shadow: 0 15px 40px rgba(102, 126, 234, 0.3);
		}
		
		.feature-item i {
			font-size: 32px;
			color: white;
			margin-bottom: 15px;
			display: block;
		}
		
		.feature-item h4 {
			font-size: 18px;
			font-weight: 600;
			color: white;
			margin-bottom: 10px;
		}
		
		.feature-item p {
			font-size: 15px;
			color: rgba(255, 255, 255, 0.9);
			margin: 0;
			line-height: 1.6;
		}
		
		.gallery-btn-container {
			margin-top: 50px;
			padding: 40px 30px;
			background: linear-gradient(135deg, rgba(102, 126, 234, 0.05) 0%, rgba(118, 75, 162, 0.05) 100%);
			border-radius: 20px;
			border: 2px dashed rgba(102, 126, 234, 0.3);
		}
		
		.gallery-btn-label {
			font-size: 18px;
			font-weight: 600;
			color: #667eea;
			margin-bottom: 20px;
			text-transform: uppercase;
			letter-spacing: 1px;
		}
		
		.gallery-btn {
			display: inline-block;
			padding: 28px 70px;
			background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
			color: white;
			text-decoration: none;
			border-radius: 50px;
			font-size: 22px;
			font-weight: 800;
			text-transform: uppercase;
			letter-spacing: 1px;
			transition: all 0.3s;
			box-shadow: 0 15px 50px rgba(102, 126, 234, 0.5);
			position: relative;
			animation: pulse 2s infinite;
		}
		
		@keyframes pulse {
			0%, 100% {
				box-shadow: 0 15px 50px rgba(102, 126, 234, 0.5);
			}
			50% {
				box-shadow: 0 15px 60px rgba(102, 126, 234, 0.7), 0 0 30px rgba(102, 126, 234, 0.4);
			}
		}
		
		.gallery-btn:hover {
			transform: translateY(-5px) scale(1.05);
			box-shadow: 0 20px 60px rgba(102, 126, 234, 0.6);
			color: white;
			text-decoration: none;
			animation: none;
		}
		
		.gallery-btn i {
			margin-left: 12px;
			transition: transform 0.3s;
			font-size: 20px;
		}
		
		.gallery-btn:hover i {
			transform: translateX(8px);
		}
		
		@media (max-width: 768px) {
			.gallery-container {
				padding: 60px 0 40px;
			}
			
			.gallery-content-wrapper {
				padding: 40px 30px;
			}
			
			.gallery-header h1 {
				font-size: 32px;
			}
			
			.gallery-icon {
				width: 100px;
				height: 100px;
			}
			
			.gallery-icon i {
				font-size: 50px;
			}
			
			.gallery-features {
				grid-template-columns: 1fr;
			}
		}
		
		@media (max-width: 576px) {
			.gallery-content-wrapper {
				padding: 30px 20px;
			}
			
			.gallery-header h1 {
				font-size: 28px;
			}
			
			.gallery-btn-container {
				padding: 30px 20px;
				margin-top: 30px;
			}
			
			.gallery-btn {
				padding: 20px 40px;
				font-size: 18px;
			}
		}
		
		@media (prefers-color-scheme: dark) {
			.gallery-container {
				background: #131924;
			}

			.gallery-content-wrapper {
				background: #1a2235;
				box-shadow: 0 10px 40px rgba(0,0,0,0.4);
			}

			.gallery-header h1 {
				color: #e8e8e8;
			}

			.gallery-header p {
				color: #a0a0a0;
			}

			.gallery-btn-container {
				background: linear-gradient(135deg, rgba(102, 126, 234, 0.08) 0%, rgba(118, 75, 162, 0.08) 100%);
				border-color: rgba(102, 126, 234, 0.2);
			}
		}

		/* Fix header alignment */
		.it-up-main-menu-wrap {
			display: flex;
			align-items: center;
			justify-content: space-between;
			flex-wrap: nowrap;
		}
		
		.it-up-main-navigation {
			flex: 1;
		}
		
		.it-up-main-navigation ul {
			display: flex;
			flex-wrap: nowrap;
			align-items: center;
		}
		
		.it-up-main-navigation ul li {
			white-space: nowrap;
		}
		
		.it-up-header-cta-btn {
			margin-left: 20px;
			flex-shrink: 0;
		}
	</style>
</head>

<body class="s-it">
	<div id="preloader"></div>
	<div class="up">
		<a href="#" class="scrollup text-center"><i class="fas fa-chevron-up"></i></a>
	</div>
	
<!-- Start of header section ============================================= -->
	<header id="it-header-up" class="it-header-up-seaction">
		<div class="it-header-up-top clearfix"> 
			<div class="container">
				<div class="it-header-top-cta float-left">
					<a href="#"><i class="fas fa-envelope"></i> mycitilayout@gmail.com</a>
					<a href="#"><i class="fas fa-phone"></i> +91 9900742192 </a>
					<a href="https://maps.app.goo.gl/tZtpYUEQc9pqepqR9" target="_blank" rel="noopener noreferrer">  <i class="fas fa-map-marker-alt"></i> MyCiti Layout, Bidadi, Bengaluru </a>
				</div>
				<div class="it-header-top-social float-right">
					<a href="https://www.facebook.com/profile.php?id=61582301592288" target="_blank"><i class="fab fa-facebook-f"></i></a>
					<a href="https://x.com/myciti_bidadi" target="_blank"><i class="fab fa-twitter"></i></a>
					<a href="https://www.instagram.com/myciti.bidadi" target="_blank"><i class="fab fa-instagram"></i></a>
					<a href="https://youtube.com/@mycitibidadi" target="_blank"><i class="fab fa-youtube"></i></a>
					<a href="https://threads.net/mycitibidadi" target="_blank"><i class="fab fa-threads"></i></a>
				</div>
			</div>
		</div>
		<div class="it-up-header-main">
			<div class="container">
				<div class="it-up-brand-logo float-left">
					<a href="index.html"><img src="assets/img/fv.png" alt="Home" style="width:125px;height:60px; border:0;"></a>
				</div>
				<div class="it-up-main-menu-wrap clearfix">
					<nav class="it-up-main-navigation float-left ul-li">
						<ul id="main-nav" class="navbar-nav text-capitalize clearfix">
						<li><a class="nav-link" href="layout.php">Layout</a></li>
						<li><a class="nav-link" href="owners.html">Owners</a></li>
						<li><a class="nav-link" href="association.php">Association</a></li>
						<li><a class="nav-link active" href="https://mycitibidadi.com/gallery.php">Gallery</a></li>
							<li><a class="nav-link" href="association.php#it-up-contact">Contact Us</a></li>
						</ul>
					</nav>
					<div class="it-up-header-cta-btn float-right text-center">
						<a href="news.php">News Updates</a>
					</div>
				</div>
				<div class="mobile_menu relative-position">
					<div class="mobile_menu_button it-up-open_mobile_menu">
						<i class="fas fa-bars"></i>
					</div>
					<div class="it-up-mobile_menu_wrap">
						<div class="mobile_menu_overlay it-up-open_mobile_menu"></div>
						<div class="mobile_menu_content">
							<div class="mobile_menu_close it-up-open_mobile_menu">
								<i class="far fa-times-circle"></i>
							</div>
							<div class="m-brand-logo text-center">
								<a href="index.html"><img src="assets/img/fv.png" style="width:125px;height:60px"></a>
							</div>
							<nav class="main-navigation mobile_menu-dropdown clearfix ul-li">
								<ul id="main-nav" class="navbar-nav text-capitalize clearfix">
									<li><a class="nav-link" href="index.html">Home</a></li>
									<li><a class="nav-link" href="layout.php">Layout</a></li>
									<li><a class="nav-link" href="owners.html">Owners</a></li>
									<li><a class="nav-link" href="association.php">Association</a></li>
									<li><a class="nav-link" href="https://mycitibidadi.com/gallery.php">Gallery</a></li>
								<li><a class="nav-link" href="association.php#it-up-contact">Contact Us</a></li>
								<li><a class="nav-link" href="news.php">News Updates</a></li>
								</ul>
							</nav>
						</div>
					</div>
				</div>
			</div>
		</div>
	</header>
<!-- End of header section ============================================= -->

<!-- Sell/Buy banner + social strip (shared, see assets/js/mcoa-promo.js) -->
	<script src="assets/js/mcoa-promo.js?v=20261205b"></script>

<!-- Start of gallery section ============================================= -->
	<section class="gallery-container">
		<div class="container">
			<div class="gallery-content-wrapper">
				<div class="gallery-icon">
					<i class="fas fa-images"></i>
				</div>
				
				<div class="gallery-header">
					<h1>MyCiti Layout Photo Gallery</h1>
					<p>Explore our collection of photos showcasing community events, facilities, celebrations, and the vibrant life at MyCiti Layout, Bidadi. View memories from our various activities, gatherings, and the beautiful moments that make our community special.</p>
				</div>
				
				<div class="gallery-features">
					<div class="feature-item">
						<i class="fas fa-calendar-alt"></i>
						<h4>Community Events</h4>
						<p>Photos from festivals, celebrations, and special occasions</p>
					</div>
					<div class="feature-item">
						<i class="fas fa-building"></i>
						<h4>Facilities & Amenities</h4>
						<p>Our infrastructure, parks, and common areas</p>
					</div>
					<div class="feature-item">
						<i class="fas fa-users"></i>
						<h4>Community Life</h4>
						<p>Daily activities and social gatherings</p>
					</div>
					<div class="feature-item">
						<i class="fas fa-sync-alt"></i>
						<h4>Always Updated</h4>
						<p>New photos added regularly from recent events</p>
					</div>
				</div>
				
				<div class="gallery-btn-container">
					<div class="gallery-btn-label">📸 Click Below to View Our Gallery</div>
					<a href="https://photos.app.goo.gl/WTHeFcjoUmtyfzB86" target="_blank" rel="noopener noreferrer" class="gallery-btn">
						View Photo Gallery <i class="fas fa-arrow-right"></i>
					</a>
				</div>
			</div>
		</div>
	</section>
<!-- End of gallery section ============================================= -->

<?php include 'includes/footer.php'; ?>


