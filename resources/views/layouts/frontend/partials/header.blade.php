<header>
	<div class="header-area">
		<div class="main-header header-sticky">
			<div class="header-left">
				<div class="logo">
					<a href="{{ url('/') }}"><img src="{{ asset('frontend/assets/img/logo/logo.png') }}" alt=""></a>
				</div>
				<div class="menu-wrapper d-flex align-items-center">
					<div class="main-menu d-none d-lg-block">
						<nav>
							<ul id="navigation">
								<li class="active"><a href="{{ url('/') }}">Home</a></li>
								<li><a href="{{ url('/about') }}">About</a></li>
								<li><a href="{{ url('/services') }}">Services</a></li>
								<li><a href="{{ url('/blog') }}">Blog</a>
									<ul class="submenu">
										<li><a href="{{ url('/blog') }}">Blog</a></li>
										<li><a href="{{ url('/blog/details') }}">Blog Details</a></li>
										<li><a href="{{ url('/elements') }}">Element</a></li>
									</ul>
								</li>
								<li><a href="{{ url('/contact') }}">Contact</a></li>
							</ul>
						</nav>
					</div>
				</div>
			</div>
			<div class="header-right d-none d-lg-block">
				<a href="#" class="header-btn1"><img src="{{ asset('frontend/assets/img/icon/call.png') }}" alt=""> (08) 728 256 266</a>
				<a href="#" class="header-btn2">Make an Appointment</a>
			</div>
			<div class="col-12">
				<div class="mobile_menu d-block d-lg-none"></div>
			</div>
		</div>
	</div>
</header>


