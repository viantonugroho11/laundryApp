@extends('layouts.backend.app')

@section('title', 'Edit Order')

@section('content')
	<div class="d-sm-flex align-items-center justify-content-between mb-4">
		<h1 class="h3 mb-0 text-gray-800">Edit Order</h1>
	</div>

	<div class="card shadow mb-4">
		<div class="card-body">
			<form action="{{ route('backend.orders.update', $order) }}" method="POST">
				@method('PUT')
				@include('backend.orders._form', ['order' => $order])
			</form>
		</div>
	</div>
@endsection


