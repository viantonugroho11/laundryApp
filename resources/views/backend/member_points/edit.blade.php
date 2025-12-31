@extends('layouts.backend.app')

@section('title', 'Edit Member Point')

@section('content')
	<div class="d-sm-flex align-items-center justify-content-between mb-4">
		<h1 class="h3 mb-0 text-gray-800">Edit Member Point</h1>
	</div>

	<div class="card shadow mb-4">
		<div class="card-body">
			<form action="{{ route('backend.member-points.update', $memberPoint) }}" method="POST">
				@method('PUT')
				@include('backend.member_points._form', ['memberPoint' => $memberPoint])
			</form>
		</div>
	</div>
@endsection


