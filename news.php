<!DOCTYPE html>
<html lang="en">
<head>
	<meta charset="UTF-8">
	<title>News Updates - MyCiti Layout, Bidadi</title>
	<meta name="author" content="MyCiti Layout, Bidadi">
	<meta name="description" content="Latest news and updates from MyCiti Layout, Bidadi - community announcements, events, and developments">
	<meta name="keywords" content="MyCiti Layout, Bidadi, News, Updates, Community Events, Announcements">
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
		.news-container {
			background: #f8f9fa;
			padding: 160px 0 80px;
			min-height: calc(100vh - 300px);
			position: relative;
			z-index: 2;
		}

		#it-up-footer {
			position: relative;
			z-index: 1;
		}
		
		.news-header {
			text-align: center;
			margin-bottom: 60px;
		}
		
		.news-header h1 {
			font-size: 42px;
			font-weight: 700;
			color: #333;
			margin-bottom: 15px;
		}
		
		.news-header p {
			font-size: 18px;
			color: #666;
			max-width: 700px;
			margin: 0 auto;
		}
		
		.news-grid {
			display: grid;
			grid-template-columns: repeat(auto-fill, minmax(350px, 1fr));
			gap: 30px;
			margin-bottom: 40px;
		}
		
		.news-card {
			background: white;
			border-radius: 12px;
			overflow: hidden;
			box-shadow: 0 5px 20px rgba(0,0,0,0.1);
			transition: transform 0.3s, box-shadow 0.3s;
			display: flex;
			flex-direction: column;
		}
		
		.news-card:hover {
			transform: translateY(-5px);
			box-shadow: 0 10px 30px rgba(0,0,0,0.15);
		}
		
		.news-card-image {
			width: 100%;
			height: 200px;
			object-fit: cover;
			background: #f0f0f0;
		}
		
		.news-card-header {
			background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
			padding: 20px;
			color: white;
		}
		
		.news-date {
			font-size: 14px;
			opacity: 0.9;
			margin-bottom: 10px;
			display: flex;
			align-items: center;
		}
		
		.news-date i {
			margin-right: 8px;
		}
		
		.news-card-header h3 {
			font-size: 22px;
			font-weight: 600;
			margin: 0;
			color: white;
		}
		
		.news-card-body {
			padding: 25px;
		}
		
		.news-card-body p {
			color: #666;
			line-height: 1.8;
			margin-bottom: 15px;
		}
		
		.news-badge {
			display: inline-block;
			padding: 5px 15px;
			background: #667eea;
			color: white;
			border-radius: 20px;
			font-size: 12px;
			font-weight: 600;
			text-transform: uppercase;
			margin-top: 10px;
		}
		
		.news-badge.event {
			background: #28a745;
		}
		
		.news-badge.announcement {
			background: #ffc107;
		}
		
		.news-badge.maintenance {
			background: #dc3545;
		}
		
		.external-updates {
			background: white;
			padding: 40px;
			border-radius: 12px;
			box-shadow: 0 5px 20px rgba(0,0,0,0.1);
			text-align: center;
			margin-top: 40px;
		}
		
		.external-updates h3 {
			font-size: 24px;
			font-weight: 600;
			color: #333;
			margin-bottom: 15px;
		}
		
		.external-updates p {
			color: #666;
			margin-bottom: 25px;
		}
		
		.external-link-btn {
			display: inline-block;
			padding: 15px 40px;
			background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
			color: white;
			text-decoration: none;
			border-radius: 50px;
			font-size: 16px;
			font-weight: 600;
			transition: all 0.3s;
			box-shadow: 0 5px 20px rgba(102, 126, 234, 0.3);
		}
		
		.external-link-btn:hover {
			transform: translateY(-3px);
			box-shadow: 0 10px 30px rgba(102, 126, 234, 0.4);
			color: white;
			text-decoration: none;
		}
		
		.external-link-btn i {
			margin-left: 8px;
		}
		
		@media (max-width: 768px) {
			.news-container {
				padding: 80px 0 60px;
			}
			
			.news-header h1 {
				font-size: 32px;
			}
			
			.news-grid {
				grid-template-columns: 1fr;
			}
			
			.external-updates {
				padding: 30px 20px;
			}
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
							<li><a class="nav-link" href="index.html">Home</a></li>
							<li><a class="nav-link" href="layout.php">Layout</a></li>
							<li><a class="nav-link" href="owners.html">Owners</a></li>
							<li><a class="nav-link" href="association.php">Association</a></li>
								<li><a class="nav-link" href="https://mycitibidadi.com/gallery.php">Gallery</a></li>
							<li><a class="nav-link" href="association.php#it-up-contact">Contact Us</a></li>
						</ul>
					</nav>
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
									<li><a class="nav-link active" href="news.php">News Updates</a></li>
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

<!-- Start of news section ============================================= -->
	<section class="news-container">
		<div class="container">
			<div class="news-header">
				<h1>Latest News & Updates</h1>
				<p>Stay informed about the latest happenings, events, and announcements from MyCiti Layout, Bidadi</p>
			</div>
			
			<div class="news-grid">
				<!-- News Item 0 - Deccan Herald Bidadi Township Update -->
				<div class="news-card">
					<img src="assets/img/deccanherald_bidadi_2026.avif" alt="Bidadi Township Land Acquisition Update" class="news-card-image">
					<div class="news-card-header">
						<div class="news-date">
							<i class="fas fa-calendar-alt"></i>
							<span>March 16, 2026</span>
						</div>
						<h3>Bengaluru: Notice to Acquire Over 7,000 Acres for Bidadi Township Soon</h3>
					</div>
					<div class="news-card-body">
						<p>According to Deccan Herald, the final notification to acquire around 7,400 acres across nine villages in Bengaluru South district for the proposed Bidadi Integrated Township is expected soon, with cabinet approval awaited.</p>
						<p style="margin-top: 10px;"><a href="https://www.deccanherald.com/india/karnataka/bengaluru/bengaluru-notice-to-acquire-over-7000-acres-for-bidadi-township-soon-3933038" target="_blank" rel="noopener noreferrer" style="color: #667eea; text-decoration: none; font-weight: 600;">Read Full Deccan Herald Article <i class="fas fa-external-link-alt" style="font-size: 12px;"></i></a></p>
						<span class="news-badge announcement">Government Update</span>
					</div>
				</div>

				<!-- News Item 0 - Bidadi Corridor News -->
				<div class="news-card">
					<img src="assets/img/shot_251220_095822.png" alt="Bidadi Corridor Development" class="news-card-image">
					<div class="news-card-header">
						<div class="news-date">
							<i class="fas fa-calendar-alt"></i>
							<span>December 20, 2025</span>
						</div>
						<h3>In the News: Bidadi Corridor Development Update</h3>
					</div>
					<div class="news-card-body">
						<p>Important news regarding the Bidadi corridor development and infrastructure projects that will benefit MyCiti Layout residents.</p>
						<p style="margin-top: 10px;"><a href="assets/img/shot_251220_092309.png" target="_blank" style="color: #FF6B35; font-weight: bold;"><i class="fas fa-image"></i> View Full News Article</a></p>
						<span class="news-badge announcement">Area Development</span>
					</div>
				</div>
				
				<!-- News Item 1 - AGM 2025 Completed -->
				<div class="news-card">
					<img src="assets/img/agm_2025_meeting.jpg" alt="AGM 2025 Completed" class="news-card-image">
					<div class="news-card-header">
						<div class="news-date">
							<i class="fas fa-calendar-alt"></i>
							<span>November 16, 2025</span>
						</div>
						<h3>AGM 2025 Successfully Completed</h3>
					</div>
					<div class="news-card-body">
						<p>The Annual General Meeting 2025 was successfully held on November 16, 2025, at the MyCiti site. Key highlights include: financial report presentation, committee elections, approval of budget for 2026, discussion on pending infrastructure projects, and resident concerns addressed.</p>
						<p style="margin-top: 10px;"><a href="assets/documents/AGM_Minutes_16Nov2025.pdf" target="_blank" style="color: #FF6B35; font-weight: bold;"><i class="fas fa-file-pdf"></i> View Complete Meeting Minutes (PDF)</a></p>
						<span class="news-badge event">Event Completed</span>
					</div>
				</div>
				
				<!-- News Item 2 - Office Renovation -->
				<div class="news-card">
					<img src="assets/img/myciti_entrance_gate.jpg" alt="Office Renovation" class="news-card-image">
					<div class="news-card-header">
						<div class="news-date">
							<i class="fas fa-calendar-alt"></i>
							<span>November 2025</span>
						</div>
						<h3>MyCiti Layout Front Office Renovation Work</h3>
					</div>
					<div class="news-card-body">
						<p>The Association has taken up the Office renovation work to improve facilities and provide better service to all residents. Work is currently in progress.</p>
						<span class="news-badge announcement">Updates</span>
					</div>
				</div>
				
				<!-- News Item 3 - Updated Bylaws -->
				<div class="news-card">
					<div class="news-card-header">
						<div class="news-date">
							<i class="fas fa-calendar-alt"></i>
							<span>Recent</span>
						</div>
						<h3>Updated Society Bylaws Released</h3>
					</div>
					<div class="news-card-body">
						<p>The Association has released the Updated Society Bylaws for Owners Benefit. All residents are encouraged to review the updated guidelines.</p>
						<span class="news-badge">General</span>
					</div>
				</div>
				
				<!-- News Item 4 - Mobile Toilets -->
				<div class="news-card">
					<img src="assets/img/mobile_toilets.jpg" alt="Mobile Toilets" class="news-card-image">
					<div class="news-card-header">
						<div class="news-date">
							<i class="fas fa-calendar-alt"></i>
							<span>Recent</span>
						</div>
						<h3>Installation Of Mobile Toilets</h3>
					</div>
					<div class="news-card-body">
						<p>The Association has completed the installation of mobile toilets at the site for the convenience of residents and visitors during construction activities.</p>
						<span class="news-badge announcement">Updates</span>
					</div>
				</div>
				
				<!-- News Item 5 - AI City Bidadi -->
				<div class="news-card">
					<img src="assets/img/bidadi_it_city.png" alt="AI City Bidadi" class="news-card-image">
					<div class="news-card-header">
						<div class="news-date">
							<i class="fas fa-calendar-alt"></i>
							<span>2025</span>
						</div>
						<h3>Karnataka to Establish AI-Powered City at Bidadi</h3>
					</div>
					<div class="news-card-body">
						<p>Karnataka government plans to establish Greater Bengaluru Integrated Township - India's first AI-powered city at Bidadi, bringing significant development to the region.</p>
						<a href="https://indianexpress.com/article/cities/bangalore/karnataka-to-establish-greater-bengaluru-integrated-township-indias-first-ai-powered-city-at-bidadi-10230848/" target="_blank" style="color: #667eea; text-decoration: none; font-weight: 600;">Read More <i class="fas fa-external-link-alt" style="font-size: 12px;"></i></a>
					</div>
				</div>
				
				<!-- News Item 6 - Metro Extension -->
				<div class="news-card">
					<img src="assets/img/bidadi_station.png" alt="Metro Extension" class="news-card-image">
					<div class="news-card-header">
						<div class="news-date">
							<i class="fas fa-calendar-alt"></i>
							<span>2025</span>
						</div>
						<h3>Bengaluru Metro Rail Extension to Bidadi</h3>
					</div>
					<div class="news-card-body">
						<p>Karnataka Government is contemplating to extend Bengaluru Metro Rail up to Hoskote, Nelamangala and Bidadi, improving connectivity to the area.</p>
						<a href="https://economictimes.indiatimes.com/news/india/ktaka-govt-contemplating-to-extend-bengaluru-metro-rail-up-to-hoskote-nelamangala-and-bidadi-shivakumar/articleshow/116449276.cms" target="_blank" style="color: #667eea; text-decoration: none; font-weight: 600;">Read More <i class="fas fa-external-link-alt" style="font-size: 12px;"></i></a>
					</div>
				</div>
				
				<!-- News Item 7 - IT Park -->
				<div class="news-card">
					<img src="assets/img/myciti_layout.jpeg" alt="IT Park" class="news-card-image">
					<div class="news-card-header">
						<div class="news-date">
							<i class="fas fa-calendar-alt"></i>
							<span>2025</span>
						</div>
						<h3>Karnataka Govt Plans IT Park In Bidadi</h3>
					</div>
					<div class="news-card-body">
						<p>Karnataka's new IT city plans spark excitement. Bidadi dream aims to lure global tech giants and establish a major technology hub in the region.</p>
						<a href="https://timesofindia.indiatimes.com/city/bengaluru/karnatakas-new-it-city-plans-spark-excitement-bidadi-dream-aims-to-lure-global-tech-giants/photostory/125433690.cms" target="_blank" style="color: #667eea; text-decoration: none; font-weight: 600;">Read More <i class="fas fa-external-link-alt" style="font-size: 12px;"></i></a>
					</div>
				</div>
				
				<!-- News Item 8 - Waste-to-Energy Plant -->
				<div class="news-card">
					<img src="assets/img/myciti_tree_plantation.png" alt="Environment" class="news-card-image">
					<div class="news-card-header">
						<div class="news-date">
							<i class="fas fa-calendar-alt"></i>
							<span>2024</span>
						</div>
						<h3>Karnataka's First Waste-To-Energy Plant in Bidadi</h3>
					</div>
					<div class="news-card-body">
						<p>Karnataka's first waste-to-energy plant has begun operations in Bidadi, marking a significant milestone in sustainable waste management for the state.</p>
						<a href="https://newsfirstprime.com/top-news/karnatakas-first-waste-to-energy-plant-begins-operations-in-bidadi-10628979" target="_blank" style="color: #667eea; text-decoration: none; font-weight: 600;">Read More <i class="fas fa-external-link-alt" style="font-size: 12px;"></i></a>
					</div>
				</div>
			</div>
		</div>
	</section>
<!-- End of news section ============================================= -->

<?php include 'includes/footer.php'; ?>


