@extends('layouts.frontend.app')

@section('title', 'Register')

@section('content')
	<div class="slider-area2 section-bg2 hero-overly" data-background="{{ asset('frontend/assets/img/hero/hero2.png') }}">
		<div class="slider-height2 d-flex align-items-center">
			<div class="container">
				<div class="row">
					<div class="col-xl-12">
						<div class="hero-cap hero-cap2">
							<h2>Register</h2>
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
					<form class="form-contact contact_form" action="{{ route('register') }}" method="post" novalidate="novalidate">
						@csrf
						<div class="row">
							<div class="col-12">
								<div class="form-group">
									<input class="form-control" name="name" type="text" placeholder="Nama lengkap" value="{{ old('name') }}" required>
									@error('name')<small class="text-danger">{{ $message }}</small>@enderror
								</div>
							</div>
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
								<div class="form-group">
									<input class="form-control" name="password_confirmation" type="password" placeholder="Konfirmasi password" required>
								</div>
							</div>
						</div>
						<div class="form-group mt-3">
							<button type="submit" class="button button-contactForm boxed-btn">Daftar</button>
							<a href="{{ route('login.form') }}" class="ml-3">Sudah punya akun? Login</a>
						</div>
					</form>
				</div>
			</div>
		</div>
	</section>
@endsection


