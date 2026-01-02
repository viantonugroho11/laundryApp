@extends('layouts.frontend.app')

@section('title', 'Profil Saya')

@section('content')
	<section class="container section-padding40">
		<div class="row justify-content-center">
			<div class="col-lg-8">
				<div class="card p-4">
					<h3 class="mb-4">Profil Saya</h3>
					<div class="row mb-2">
						<div class="col-sm-4">Nama</div>
						<div class="col-sm-8"><strong>{{ auth()->user()->name }}</strong></div>
					</div>
					<div class="row mb-2">
						<div class="col-sm-4">Email</div>
						<div class="col-sm-8">{{ auth()->user()->email }}</div>
					</div>
					<div class="row mb-2">
						<div class="col-sm-4">Role</div>
						<div class="col-sm-8 text-capitalize">{{ auth()->user()->role }}</div>
					</div>
					<div class="mt-4">
						<a href="{{ route('frontend.orders') }}" class="btn btn-primary">Lihat Order Saya</a>
					</div>
				</div>
			</div>
		</div>
	</section>
@endsection


