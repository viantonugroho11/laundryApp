<!doctype html>
<html class="no-js" lang="{{ app()->getLocale() }}">
<head>
	<meta charset="utf-8">
	<meta http-equiv="x-ua-compatible" content="ie=edge">
	<title>@yield('title', 'Laundry')</title>
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<link rel="shortcut icon" type="image/x-icon" href="{{ asset('frontend/assets/img/favicon.ico') }}">
	<link rel="stylesheet" href="{{ asset('frontend/assets/css/bootstrap.min.css') }}">
	<link rel="stylesheet" href="{{ asset('frontend/assets/css/owl.carousel.min.css') }}">
	<link rel="stylesheet" href="{{ asset('frontend/assets/css/slicknav.css') }}">
	<link rel="stylesheet" href="{{ asset('frontend/assets/css/flaticon.css') }}">
	<link rel="stylesheet" href="{{ asset('frontend/assets/css/progressbar_barfiller.css') }}">
	<link rel="stylesheet" href="{{ asset('frontend/assets/css/gijgo.css') }}">
	<link rel="stylesheet" href="{{ asset('frontend/assets/css/animate.min.css') }}">
	<link rel="stylesheet" href="{{ asset('frontend/assets/css/animated-headline.css') }}">
	<link rel="stylesheet" href="{{ asset('frontend/assets/css/magnific-popup.css') }}">
	<link rel="stylesheet" href="{{ asset('frontend/assets/css/fontawesome-all.min.css') }}">
	<link rel="stylesheet" href="{{ asset('frontend/assets/css/themify-icons.css') }}">
	<link rel="stylesheet" href="{{ asset('frontend/assets/css/slick.css') }}">
	<link rel="stylesheet" href="{{ asset('frontend/assets/css/nice-select.css') }}">
	<link rel="stylesheet" href="{{ asset('frontend/assets/css/style.css') }}">
	@stack('styles')
</head>
<body>
	@include('layouts.frontend.partials.header')
	<main>
		@yield('content')
	</main>
	@include('layouts.frontend.partials.footer')
	<div id="back-top">
		<a title="Go to Top" href="#"><i class="fas fa-level-up-alt"></i></a>
	</div>
	<script src="{{ asset('frontend/assets/js/vendor/modernizr-3.5.0.min.js') }}"></script>
	<script src="{{ asset('frontend/assets/js/vendor/jquery-1.12.4.min.js') }}"></script>
	<script src="{{ asset('frontend/assets/js/popper.min.js') }}"></script>
	<script src="{{ asset('frontend/assets/js/bootstrap.min.js') }}"></script>
	<script src="{{ asset('frontend/assets/js/jquery.slicknav.min.js') }}"></script>
	<script src="{{ asset('frontend/assets/js/owl.carousel.min.js') }}"></script>
	<script src="{{ asset('frontend/assets/js/slick.min.js') }}"></script>
	<script src="{{ asset('frontend/assets/js/wow.min.js') }}"></script>
	<script src="{{ asset('frontend/assets/js/animated.headline.js') }}"></script>
	<script src="{{ asset('frontend/assets/js/jquery.magnific-popup.js') }}"></script>
	<script src="{{ asset('frontend/assets/js/gijgo.min.js') }}"></script>
	<script src="{{ asset('frontend/assets/js/jquery.nice-select.min.js') }}"></script>
	<script src="{{ asset('frontend/assets/js/jquery.sticky.js') }}"></script>
	<script src="{{ asset('frontend/assets/js/jquery.barfiller.js') }}"></script>
	<script src="{{ asset('frontend/assets/js/jquery.counterup.min.js') }}"></script>
	<script src="{{ asset('frontend/assets/js/waypoints.min.js') }}"></script>
	<script src="{{ asset('frontend/assets/js/jquery.countdown.min.js') }}"></script>
	<script src="{{ asset('frontend/assets/js/hover-direction-snake.min.js') }}"></script>
	<script src="{{ asset('frontend/assets/js/contact.js') }}"></script>
	<script src="{{ asset('frontend/assets/js/jquery.form.js') }}"></script>
	<script src="{{ asset('frontend/assets/js/jquery.validate.min.js') }}"></script>
	<script src="{{ asset('frontend/assets/js/mail-script.js') }}"></script>
	<script src="{{ asset('frontend/assets/js/jquery.ajaxchimp.min.js') }}"></script>
	<script src="{{ asset('frontend/assets/js/plugins.js') }}"></script>
	<script src="{{ asset('frontend/assets/js/main.js') }}"></script>
	@stack('scripts')
</body>
</html>


