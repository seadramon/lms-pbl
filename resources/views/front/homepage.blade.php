<!DOCTYPE html>
<html lang="en">
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<meta name="csrf-token" content="{{ csrf_token() }}">
	<title>STIKES GO - E-Learning</title>

	<!-- Font Awesome -->
	<link rel="stylesheet" href="{{ asset('assets/plugins/fontawesome-free/css/all.min.css') }}" media="all">
	<!-- Bootstrap CSS -->
	<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css">

	<style>
		:root {
			--primary-blue: #1e40af;
			--primary-green: #15803d;
			--primary-green-hover: #166534;
			--text-gray: #6b7280;
			--text-dark: #374151;
			--text-darker: #111827;
			--bg-light: #f3f4f6;
		}

		body {
			font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
			background-color: #ffffff;
			color: var(--text-dark);
			margin: 0;
			padding: 0;
		}

		/* Navbar */
		.navbar {
			background-color: #ffffff;
			box-shadow: 0 2px 4px rgba(0,0,0,0.05);
			padding: 0.75rem 0;
		}

		.navbar-brand {
			color: var(--primary-blue);
			font-weight: bold;
			font-size: 1.5rem;
		}

		.navbar-brand:hover {
			color: var(--primary-blue);
		}

		.nav-link {
			color: var(--text-gray);
			margin: 0 0.5rem;
			transition: color 0.3s ease;
		}

		.nav-link:hover, .nav-link.active {
			color: var(--primary-blue);
		}

		.user-profile {
			display: flex;
			align-items: center;
			gap: 0.75rem;
		}

		.user-avatar {
			width: 40px;
			height: 40px;
			border-radius: 50%;
			object-fit: cover;
		}

		.user-name {
			color: var(--text-gray);
			font-size: 0.875rem;
			margin: 0;
		}

		/* Hero Section */
		.hero-section {
			padding: 4rem 1rem;
			max-width: 1200px;
			margin: 0 auto;
		}

		.hero-title {
			font-family: 'Georgia', 'Playfair Display', serif;
			font-style: italic;
			font-size: 3rem;
			color: var(--text-darker);
			line-height: 1.2;
			margin-bottom: 2rem;
		}

		.btn-primary-custom {
			background-color: var(--primary-green);
			color: #ffffff;
			padding: 1rem 2rem;
			border-radius: 0.5rem;
			font-size: 1rem;
			font-weight: 500;
			border: none;
			transition: all 0.3s ease;
			text-decoration: none;
			display: inline-block;
		}

		.btn-primary-custom:hover {
			background-color: var(--primary-green-hover);
			color: #ffffff;
			box-shadow: 0 4px 12px rgba(21, 128, 61, 0.3);
			text-decoration: none;
		}

		/* News Section */
		.news-section {
			padding: 2rem 1rem 4rem;
			max-width: 1200px;
			margin: 0 auto;
		}

		.section-title {
			font-weight: bold;
			font-size: 1.5rem;
			color: var(--text-darker);
			margin-bottom: 1.5rem;
		}

		.news-card {
			background: #ffffff;
			border-radius: 0.5rem;
			box-shadow: 0 1px 3px rgba(0,0,0,0.1);
			overflow: hidden;
			transition: all 0.3s ease;
			height: 100%;
			border: none;
			text-decoration: none;
			color: inherit;
			display: block;
		}

		.news-card:hover {
			background-color: var(--bg-light);
			box-shadow: 0 4px 12px rgba(0,0,0,0.15);
			text-decoration: none;
			color: inherit;
		}

		.news-card img {
			width: 100%;
			height: 180px;
			object-fit: cover;
		}

		.news-card-body {
			padding: 1rem;
		}

		.news-card-title {
			font-weight: bold;
			font-size: 1rem;
			color: var(--text-darker);
			margin-bottom: 0.75rem;
		}

		.news-card-text {
			color: var(--text-dark);
			font-size: 0.875rem;
			line-height: 1.5;
			margin: 0;
		}

		/* Footer */
		.footer {
			background-color: #f8f9fa;
			padding: 2rem 1rem;
			border-top: 1px solid #e5e7eb;
		}

		.footer-content {
			max-width: 1200px;
			margin: 0 auto;
			display: flex;
			justify-content: space-between;
			align-items: center;
			flex-wrap: wrap;
			gap: 1rem;
		}

		.footer-copyright {
			color: var(--text-gray);
			font-size: 0.875rem;
			margin: 0;
		}

		.footer-links {
			display: flex;
			gap: 1rem;
		}

		.footer-links a {
			color: var(--primary-blue);
			font-size: 0.875rem;
			text-decoration: none;
		}

		.footer-links a:hover {
			text-decoration: underline;
		}

		/* Responsive */
		@media (max-width: 768px) {
			.hero-title {
				font-size: 2rem;
			}

			.user-profile .user-name {
				display: none;
			}

			.footer-content {
				flex-direction: column;
				text-align: center;
			}
		}

		.dropdown-menu {
			border: none;
			box-shadow: 0 4px 12px rgba(0,0,0,0.15);
		}
	</style>
</head>
<body>
	<!-- Navigation -->
	<nav class="navbar navbar-expand-lg">
		<div class="container">
			<a class="navbar-brand" href="{{ route('home') }}">
				<i class="fas fa-graduation-cap mr-2"></i>STIKES GO
			</a>

			<button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarCollapse" aria-controls="navbarCollapse" aria-expanded="false" aria-label="Toggle navigation">
				<span class="navbar-toggler-icon"></span>
			</button>

			<div class="collapse navbar-collapse" id="navbarCollapse">
				<ul class="navbar-nav mr-auto">
					<li class="nav-item">
						<a class="nav-link active" href="{{ route('home') }}">Home</a>
					</li>
					<li class="nav-item">
						<a class="nav-link" href="#">E-Learning</a>
					</li>
					<li class="nav-item dropdown">
						<a class="nav-link dropdown-toggle" href="#" id="helpDropdown" role="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
							Help
						</a>
						<div class="dropdown-menu" aria-labelledby="helpDropdown">
							<a class="dropdown-item" href="#">FAQ</a>
							<a class="dropdown-item" href="#">Contact</a>
						</div>
					</li>
				</ul>
			</div>

			<ul class="navbar-nav">
				<li class="nav-item dropdown">
					<a class="nav-link dropdown-toggle" href="#" id="userDropdown" role="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
						<div class="user-profile">
							<img src="{{ asset('assets/img/user1-128x128.jpg') }}" alt="User Avatar" class="user-avatar">
							<span class="user-name">{{ 'username' }}</span>
						</div>
					</a>
					<div class="dropdown-menu dropdown-menu-right" aria-labelledby="userDropdown">
						<a class="dropdown-item" href="#">
							<div class="media">
								<img src="{{ asset('assets/img/user1-128x128.jpg') }}" alt="User Avatar" class="user-avatar mr-2">
								<div class="media-body">
									<h6 class="dropdown-item-title mb-0">{{ 'username' }}</h6>
									<small class="text-muted">{{ 'role' }}</small>
								</div>
							</div>
						</a>
						<div class="dropdown-divider"></div>
						<a class="dropdown-item" href="{{ route('signout') }}">
							<i class="fas fa-sign-out-alt"></i> Log Out
						</a>
					</div>
				</li>
			</ul>
		</div>
	</nav>

	<!-- Hero Section -->
	<section class="hero-section">
		<div class="container">
			<h1 class="hero-title">
				"Neque porro quisquam est qui dolore quia dolor sit amet, consectetur."
			</h1>
			<a href="#" class="btn-primary-custom">Browse our shop</a>
		</div>
	</section>

	<!-- News Section -->
	<section class="news-section">
		<div class="container">
			<h2 class="section-title">Berita</h2>
			<div class="row">
				<!-- Card 1 -->
				<div class="col-md-4 mb-4">
					<a href="#" class="news-card">
						<img src="https://images.unsplash.com/photo-1498050108023-c5249f4df085?w=400&h=200&fit=crop" alt="News 1">
						<div class="news-card-body">
							<h5 class="news-card-title">Card with top image</h5>
							<p class="news-card-text">Lorem ipsum dolor sit amet, consectetur adipiscing elit. Sed do eiusmod tempor incididunt ut labore.</p>
						</div>
					</a>
				</div>
				<!-- Card 2 -->
				<div class="col-md-4 mb-4">
					<a href="#" class="news-card">
						<img src="https://images.unsplash.com/photo-1434030216411-0b793f4b4173?w=400&h=200&fit=crop" alt="News 2">
						<div class="news-card-body">
							<h5 class="news-card-title">Card with top image</h5>
							<p class="news-card-text">Lorem ipsum dolor sit amet, consectetur adipiscing elit. Sed do eiusmod tempor incididunt ut labore.</p>
						</div>
					</a>
				</div>
				<!-- Card 3 -->
				<div class="col-md-4 mb-4">
					<a href="#" class="news-card">
						<img src="https://images.unsplash.com/photo-1511882150382-421056c89033?w=400&h=200&fit=crop" alt="News 3">
						<div class="news-card-body">
							<h5 class="news-card-title">Card with top image</h5>
							<p class="news-card-text">Lorem ipsum dolor sit amet, consectetur adipiscing elit. Sed do eiusmod tempor incididunt ut labore.</p>
						</div>
					</a>
				</div>
			</div>
		</div>
	</section>

	<!-- Footer -->
	<footer class="footer">
		<div class="footer-content">
			<p class="footer-copyright">Copyright © {{ date('Y') }} Stikes Banyuwangi. All rights reserved. v1.0</p>
			<div class="footer-links">
				<a href="#">Documentation</a>
				<span>•</span>
				<a href="#">License</a>
			</div>
		</div>
	</footer>

	<!-- jQuery -->
	<script src="{{ asset('assets/plugins/jquery/jquery.min.js') }}"></script>
	<!-- Bootstrap 4 -->
	<script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
