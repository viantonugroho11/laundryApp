@extends('layouts.backend.app')

@section('title', 'Tambah Laundry Package')

@section('content')
	<div class="d-sm-flex align-items-center justify-content-between mb-4">
		<h1 class="h3 mb-0 text-gray-800">Tambah Laundry Package</h1>
	</div>

	<div class="card shadow mb-4">
		<div class="card-body">
			<form action="{{ route('backend.laundry-packages.store') }}" method="POST">
				@include('backend.laundry_packages._form')
			</form>
		</div>
	</div>
@endsection


