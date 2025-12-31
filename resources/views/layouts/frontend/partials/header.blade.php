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
								<li class="{{ request()->routeIs('frontend.home') ? 'active' : '' }}"><a href="{{ route('frontend.home') }}">{{ __('frontend.nav.home') }}</a></li>
								<li class="{{ request()->routeIs('frontend.about') ? 'active' : '' }}"><a href="{{ route('frontend.about') }}">{{ __('frontend.nav.about') }}</a></li>
								<li class="{{ request()->routeIs('frontend.services') ? 'active' : '' }}"><a href="{{ route('frontend.services') }}">{{ __('frontend.nav.services') }}</a></li>
								<li class="{{ (request()->routeIs('frontend.blog*') || request()->routeIs('frontend.elements')) ? 'active' : '' }}"><a href="{{ route('frontend.blog') }}">{{ __('frontend.nav.blog') }}</a>
									<ul class="submenu">
										<li class="{{ request()->routeIs('frontend.blog') ? 'active' : '' }}"><a href="{{ route('frontend.blog') }}">{{ __('frontend.nav.blog') }}</a></li>
										<li class="{{ request()->routeIs('frontend.blog.details') ? 'active' : '' }}"><a href="{{ route('frontend.blog.details') }}">{{ __('frontend.nav.blog_details') }}</a></li>
										<li class="{{ request()->routeIs('frontend.elements') ? 'active' : '' }}"><a href="{{ route('frontend.elements') }}">{{ __('frontend.nav.element') }}</a></li>
									</ul>
								</li>
								<li class="{{ request()->routeIs('frontend.contact') ? 'active' : '' }}"><a href="{{ route('frontend.contact') }}">{{ __('frontend.nav.contact') }}</a></li>
							</ul>
						</nav>
					</div>
				</div>
			</div>
			<div class="header-right d-none d-lg-block">
				<a href="#" class="header-btn1"><img src="{{ asset('frontend/assets/img/icon/call.png') }}" alt=""> (08) 728 256 266</a>
				@guest
					<a href="{{ route('login.form') }}" class="header-btn2">Login</a>
					<a href="{{ route('register.form') }}" class="header-btn2" style="margin-left:12px;">Register</a>
				@else
					@if(auth()->user()->role === 'admin')
						<a href="{{ route('backend.dashboard') }}" class="header-btn2">Admin</a>
					@endif
					<form action="{{ route('logout') }}" method="post" class="d-inline-block" style="margin-left:12px;">
						@csrf
						<button type="submit" class="header-btn2" style="border:none;background:transparent;padding:0;">Logout</button>
					</form>
				@endguest
				<!-- <div class="d-inline-block" style="margin-left:12px;">
					<a href="{{ route('locale.switch', 'en') }}">EN</a> |
					<a href="{{ route('locale.switch', 'id') }}">ID</a>
				</div> -->
			</div>
			<div class="col-12">
				<div class="mobile_menu d-block d-lg-none"></div>
			</div>
		</div>
	</div>
</header>


