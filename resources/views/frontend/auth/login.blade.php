@extends('layouts.frontend.app')

@section('title', 'Login')

@section('content')
	<div class="slider-area2 section-bg2 hero-overly" data-background="{{ asset('frontend/assets/img/hero/hero2.png') }}">
		<div class="slider-height2 d-flex align-items-center">
			<div class="container">
				<div class="row">
					<div class="col-xl-12">
						<div class="hero-cap hero-cap2">
							<h2>Login</h2>
						</div>
					</div>
				</div>
			</div>
		</div>
	</div>
	<section class="contact-section">
		<div class="container">
			<div class="row justify-content-center">
				<div class="col-lg-6">
					<form class="form-contact contact_form" action="{{ route('login') }}" method="post" novalidate="novalidate">
						@csrf
						<div class="row">
							<div class="col-12">
								<div class="form-group">
									<input class="form-control" name="email" type="email" placeholder="Email" value="{{ old('email') }}" required>
									@error('email')<small class="text-danger">{{ $message }}</small>@enderror
								</div>
							</div>
							<div class="col-12">
								<div class="form-group">
									<input class="form-control" name="password" type="password" placeholder="Password" required>
									@error('password')<small class="text-danger">{{ $message }}</small>@enderror
								</div>
							</div>
							<div class="col-12">
								<div class="form-group d-flex align-items-center">
									<input type="checkbox" id="remember" name="remember" class="mr-2">
									<label for="remember" class="mb-0 ml-2">Ingat saya</label>
								</div>
							</div>
						</div>
						<div class="form-group mt-3">
							<button type="submit" class="button button-contactForm boxed-btn">Login</button>
							<a href="{{ route('register.form') }}" class="ml-3">Belum punya akun? Daftar</a>
						</div>
					</form>
				</div>
			</div>
		</div>
	</section>
@endsection


