@extends('layouts.frontend.app')

@section('title', 'Home')

@section('content')
	<section class="slider-area hero-overly">
		<div class="slider-active">
			<div class="single-slider slider-height d-flex align-items-center">
				<div class="container">
					<div class="row">
						<div class="col-xl-7 col-lg-9 col-md-10 col-sm-9">
							<div class="hero__caption">
								<h1 data-animation="fadeInLeft" data-delay="0.2s">Quality laundry service in your city</h1>
								<p data-animation="fadeInLeft" data-delay="0.4s">We take care about cleenness of your cloth</p>
								<a href="#" class="btn hero-btn" data-animation="fadeInLeft" data-delay="0.7s">Explore Services</a>
							</div>
						</div>
					</div>
				</div>
			</div>
		</div>
	</section>
	<section class="services-area pt-top border-bottom pb-20 mb-60">
		<div class="container">
			<div class="row justify-content-center">
				<div class="col-xl-7 col-lg-8">
					<div class="section-tittle text-center mb-55">
						<span class="element">Our Process</span>
						<h2>This is how we work</h2>
					</div>
				</div>
			</div>
			<div class="row">
				<div class="col-lg-4 col-md-6 col-sm-6">
					<div class="single-cat text-center">
						<div class="cat-icon">
							<img src="{{ asset('frontend/assets/img/icon/services-icon1.svg') }}" alt="">
						</div>
						<div class="cat-cap">
							<h5><a href="{{ url('/services') }}">We collect your clothes</a></h5>
							<p>The automated process starts as soon as your clothes go into the machine. The outcome is gleaming clothes!</p>
						</div>
					</div>
				</div>
				<div class="col-lg-4 col-md-6 col-sm-6">
					<div class="single-cat text-center">
						<div class="cat-icon">
							<img src="{{ asset('frontend/assets/img/icon/services-icon2.svg') }}" alt="">
						</div>
						<div class="cat-cap">
							<h5><a href="{{ url('/services') }}">Wash your clothes</a></h5>
							<p>The automated process starts as soon as your clothes go into the machine. The outcome is gleaming clothes!</p>
						</div>
					</div>
				</div>
				<div class="col-lg-4 col-md-6 col-sm-6">
					<div class="single-cat text-center">
						<div class="cat-icon">
							<img src="{{ asset('frontend/assets/img/icon/services-icon3.svg') }}" alt="">
						</div>
						<div class="cat-cap">
							<h5><a href="{{ url('/services') }}">Get delivery</a></h5>
							<p>The automated process starts as soon as your clothes go into the machine. The outcome is gleaming clothes!</p>
						</div>
					</div>
				</div>
			</div>
		</div>
	</section>
	<section class="offer-services pb-bottom2">
		<div class="container">
			<div class="row justify-content-center">
				<div class="col-xl-7 col-lg-8">
					<div class="section-tittle text-center mb-55">
						<span class="element">Services</span>
						<h2>Services we offer</h2>
					</div>
				</div>
			</div>
			<div class="row no-gutters">
				<div class="col-lg-6 col-md-6">
					<div class="single-offers">
						<img src="{{ asset('frontend/assets/img/gallery/offers1.png') }}" alt="" class="w-100">
					</div>
				</div>
				<div class="col-lg-6 col-md-6">
					<div class="single-offers">
						<img src="{{ asset('frontend/assets/img/gallery/offers2.png') }}" alt="" class="w-100">
						<div class="offers-caption text-center">
							<div class="cat-icon">
								<img src="{{ asset('frontend/assets/img/icon/offers-icon1.png') }}" alt="">
							</div>
							<div class="cat-cap">
								<h5><a href="{{ url('/services') }}">Cloth laundry</a></h5>
								<p>The automated process starts as soon as your clothes go into the machine. The outcome is gleaming clothes!!</p>
							</div>
						</div>
					</div>
				</div>
				<div class="col-lg-6 col-md-6">
					<div class="single-offers">
						<img src="{{ asset('frontend/assets/img/gallery/offers2.png') }}" alt="" class="w-100">
						<div class="offers-caption text-center">
							<div class="cat-icon">
								<img src="{{ asset('frontend/assets/img/icon/offers-icon1.png') }}" alt="">
							</div>
							<div class="cat-cap">
								<h5><a href="{{ url('/services') }}">Cloth ironing</a></h5>
								<p>The automated process starts as soon as your clothes go into the machine. The outcome is gleaming clothes!!</p>
							</div>
						</div>
					</div>
				</div>
				<div class="col-lg-6 col-md-6">
					<div class="single-offers">
						<img src="{{ asset('frontend/assets/img/gallery/offers4.png') }}" alt="" class="w-100">
					</div>
				</div>
			</div>
		</div>
	</section>
	<section class="container">
		<section class="wantToWork-area" data-background="{{ asset('frontend/assets/img/gallery/section_bg01.png') }}">
			<div class="wants-wrapper w-padding2">
				<div class="row align-items-center justify-content-between">
					<div class="col-xl-8 col-lg-9 col-md-7">
						<div class="wantToWork-caption wantToWork-caption2">
							<h2>Call us for a service</h2>
							<p>We deliver the goods to the most complicated places on earth</p>
						</div>
					</div>
					<div class="col-xl-3 col-lg-3 col-md-5">
						<a href="#" class="btn wantToWork-btn"><img src="{{ asset('frontend/assets/img/icon/call2.png') }}" alt=""> Learn More</a>
					</div>
				</div>
			</div>
		</section>
	</section>
	<section class="testimonials-area testimonials-overly position-relative">
		<div class="container">
			<div class="border-bottom section-padding40">
				<div class="row">
					<div class="col-xl-12 ">
						<div class="testmonial-nav text-center">
							<div class="testmonial-thumb">
								<img src="{{ asset('frontend/assets/img/gallery/testimonila1.png') }}" alt="">
							</div>
							<div class="testmonial-thumb">
								<img src="{{ asset('frontend/assets/img/gallery/testimonila2.png') }}" alt="">
							</div>
							<div class="testmonial-thumb">
								<img src="{{ asset('frontend/assets/img/gallery/testimonila3.png') }}" alt="">
							</div>
							<div class="testmonial-thumb">
								<img src="{{ asset('frontend/assets/img/gallery/testimonila2.png') }}" alt="">
							</div>
						</div>
						<div class="testmonial-item-active text-center">
							<div class="testmonial-item">
								<p class="pera">The automated process starts as soon as your clothes go into the<br> machine. The outcome is gleaming clothes!</p>
								<div class="rating">
									<i class="fas fa-star"></i>
									<i class="fas fa-star"></i>
									<i class="fas fa-star"></i>
									<i class="fas fa-star"></i>
									<i class="fas fa-star"></i>
								</div>
								<p> - Rupaya</p>
							</div>
							<div class="testmonial-item">
								<p class="pera">The automated process starts as soon as your clothes go into the<br> machine. The outcome is gleaming clothes!</p>
								<div class="rating">
									<i class="fas fa-star"></i>
									<i class="fas fa-star"></i>
									<i class="fas fa-star"></i>
									<i class="fas fa-star"></i>
									<i class="fas fa-star"></i>
								</div>
								<p> - Rupaya</p>
							</div>
							<div class="testmonial-item">
								<p class="pera">The automated process starts as soon as your clothes go into the<br> machine. The outcome is gleaming clothes!</p>
								<div class="rating">
									<i class="fas fa-star"></i>
									<i class="fas fa-star"></i>
									<i class="fas fa-star"></i>
									<i class="fas fa-star"></i>
									<i class="fas fa-star"></i>
								</div>
								<p> - Rupaya</p>
							</div>
						</div>
					</div>
				</div>
			</div>
		</div>
	</section>
	<section class="services-area section-padding40 fix">
		<div class="container">
			<div class="row justify-content-center">
				<div class="col-xl-7 col-lg-8">
					<div class="section-tittle text-center mb-55">
						<span class="element">Fun Fact</span>
						<h2>Company achievement</h2>
					</div>
				</div>
			</div>
			<div class="row">
				<div class="col-lg-4 col-md-6 col-sm-6">
					<div class="single-cat text-center">
						<div class="cat-cap">
							<span>4000</span>
							<p>The automated process starts as soon as your clothes go into the machine.</p>
						</div>
					</div>
				</div>
				<div class="col-lg-4 col-md-6 col-sm-6">
					<div class="single-cat text-center">
						<div class="cat-cap">
							<span>300+</span>
							<p>The automated process starts as soon as your clothes go into the machine.</p>
						</div>
					</div>
				</div>
				<div class="col-lg-4 col-md-6 col-sm-6">
					<div class="single-cat text-center">
						<div class="cat-cap">
							<span>95%</span>
							<p>The automated process starts as soon as your clothes go into the machine.</p>
						</div>
					</div>
				</div>
				<div class="row">
					<div class="col-lg-12">
						<div class="bottom-bt">
							<img src="{{ asset('frontend/assets/img/gallery/company-bg.png') }}" alt="">
						</div>
					</div>
				</div>
			</div>
		</div>
	</section>
	<section class="about-area2 pb-bottom mt-30">
		<div class="container">
			<div class="row align-items-center">
				<div class="col-lg-6 col-md-12">
					<div class="about-img">
						<img src="{{ asset('frontend/assets/img/gallery/about1.png') }}" alt="">
					</div>
				</div>
				<div class="col-lg-4 col-md-12">
					<div class="about-caption mb-50">
						<div class="section-tittle mb-25">
							<h2>About company</h2>
						</div>
						<p class="mb-20">The automated process starts as soon as your clothes go into the machine. The outcome is gleaming clothes!</p>
						<p class="mb-30">The automated process starts as soon as your clothes go into the machine. The outcome is gleaming clothes!</p>
						<a href="{{ url('/about') }}" class="btn">About Us</a>
					</div>
				</div>
			</div>
		</div>
	</section>
	<div class="Map-area">
		<img src="{{ asset('frontend/assets/img/gallery/Map.png') }}" alt="" class="w-100">
	</div>
@endsection


