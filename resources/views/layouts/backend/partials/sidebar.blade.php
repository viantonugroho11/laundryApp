<ul class="navbar-nav bg-gradient-primary sidebar sidebar-dark accordion" id="accordionSidebar">
	<a class="sidebar-brand d-flex align-items-center justify-content-center" href="{{ route('backend.dashboard') }}">
		<div class="sidebar-brand-icon rotate-n-15">
			<i class="fas fa-laugh-wink"></i>
		</div>
		<div class="sidebar-brand-text mx-3">{{ config('app.name') }}</div>
	</a>
	<hr class="sidebar-divider my-0">
	<li class="nav-item {{ request()->routeIs('backend.dashboard') ? 'active' : '' }}">
		<a class="nav-link" href="{{ route('backend.dashboard') }}">
			<i class="fas fa-fw fa-tachometer-alt"></i>
			<span>Dashboard</span>
		</a>
	</li>
	<hr class="sidebar-divider">
	<div class="sidebar-heading">Data</div>
	<li class="nav-item {{ request()->routeIs('backend.laundry-packages.*') ? 'active' : '' }}">
		<a class="nav-link" href="{{ route('backend.laundry-packages.index') }}">
			<i class="fas fa-fw fa-soap"></i>
			<span>Laundry Packages</span>
		</a>
	</li>
	<li class="nav-item {{ request()->routeIs('backend.orders.*') ? 'active' : '' }}">
		<a class="nav-link" href="{{ route('backend.orders.index') }}">
			<i class="fas fa-fw fa-shopping-cart"></i>
			<span>Orders</span>
		</a>
	</li>
	<li class="nav-item {{ request()->routeIs('backend.order-details.*') ? 'active' : '' }}">
		<a class="nav-link" href="{{ route('backend.order-details.index') }}">
			<i class="fas fa-fw fa-list"></i>
			<span>Order Details</span>
		</a>
	</li>
	<li class="nav-item {{ request()->routeIs('backend.transactions.*') ? 'active' : '' }}">
		<a class="nav-link" href="{{ route('backend.transactions.index') }}">
			<i class="fas fa-fw fa-exchange-alt"></i>
			<span>Transactions</span>
		</a>
	</li>
	<li class="nav-item {{ request()->routeIs('backend.member-points.*') ? 'active' : '' }}">
		<a class="nav-link" href="{{ route('backend.member-points.index') }}">
			<i class="fas fa-fw fa-star"></i>
			<span>Member Points</span>
		</a>
	</li>
	<li class="nav-item {{ request()->routeIs('backend.member-point-histories.*') ? 'active' : '' }}">
		<a class="nav-link" href="{{ route('backend.member-point-histories.index') }}">
			<i class="fas fa-fw fa-history"></i>
			<span>Member Point Histories</span>
		</a>
	</li>
	<hr class="sidebar-divider d-none d-md-block">
	<div class="text-center d-none d-md-inline">
		<button class="rounded-circle border-0" id="sidebarToggle"></button>
	</div>
	{{-- Optional: Remove promo card --}}
</ul>


