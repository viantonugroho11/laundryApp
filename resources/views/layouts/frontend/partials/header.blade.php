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
								@guest
									<li class="d-lg-none"><a href="{{ route('login.form') }}">Login</a></li>
								@else
									<!-- {{-- Desktop: dropdown akun mengikuti struktur submenu seperti menu blog --}}
									<li>
										<a href="#">{{ auth()->user()->name }}</a>
										<ul class="submenu">
											<li><a href="{{ route('frontend.profile') }}">Profil Saya</a></li>
											<li><a href="{{ route('frontend.orders') }}">Order Saya</a></li>
											<li>
												<a href="#" onclick="event.preventDefault(); document.getElementById('logout-form-desktop').submit();">Logout</a>
												<form id="logout-form-desktop" action="{{ route('logout') }}" method="post" class="d-none">
													@csrf
												</form>
											</li>
										</ul>
									</li> -->
									@if(auth()->user()->role === 'admin')
										<li class="d-lg-none"><a href="{{ route('backend.dashboard') }}">Admin</a></li>
									@endif
									<li class="d-lg-none">
										<a href="#">{{ auth()->user()->name }}</a>
										<ul class="submenu">
											<li><a href="{{ route('frontend.profile') }}">Profil Saya</a></li>
											<li><a href="{{ route('frontend.orders') }}">Order Saya</a></li>
											<li>
												<a href="#" onclick="event.preventDefault(); document.getElementById('mobile-logout-form').submit();">Logout</a>
												<form id="mobile-logout-form" action="{{ route('logout') }}" method="post" class="d-none">
													@csrf
												</form>
											</li>
										</ul>
									</li>
								@endguest
							</ul>
						</nav>
					</div>
				</div>
			</div>
			<div class="header-right d-none d-lg-block">
				<a href="#" class="header-btn1"><img src="{{ asset('frontend/assets/img/icon/call.png') }}" alt=""> (089) 5702-645151</a>
				@guest
					<a href="{{ route('login.form') }}" class="header-btn2">Login</a>
				@else
					@if(auth()->user()->role === 'admin')
						<a href="{{ route('backend.dashboard') }}" class="header-btn2">Admin</a>
					@endif
					<div class="btn-group" style="margin-left:12px;">
						<!-- <button type="button" class="header-btn2 dropdown-toggle" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
							{{ auth()->user()->name }}
						</button> -->
						<div class="dropdown-toggle header-btn1" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
							{{ auth()->user()->name }}
						</div>
						<div class="dropdown-menu dropdown-menu-right navigation-menu">
							<a class="dropdown-item" href="{{ route('frontend.profile') }}">Profil Saya</a>
							<a class="dropdown-item" href="{{ route('frontend.orders') }}">Order Saya</a>
							<div class="dropdown-divider"></div>
							<form action="{{ route('logout') }}" method="post" class="px-3 m-0" id="header-right-logout-form">
								@csrf
								<button type="submit" class="dropdown-item p-0" style="background:transparent;border:none;">Logout</button>
							</form>
						</div>
					</div>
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


