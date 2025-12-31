@extends('layouts.backend.app')

@section('title', 'Edit Riwayat Poin')

@section('content')
	<div class="d-sm-flex align-items-center justify-content-between mb-4">
		<h1 class="h3 mb-0 text-gray-800">Edit Riwayat Poin</h1>
	</div>

	<div class="card shadow mb-4">
		<div class="card-body">
			<form action="{{ route('backend.member-point-histories.update', $memberPointHistory) }}" method="POST">
				@method('PUT')
				@include('backend.member_point_histories._form', ['memberPointHistory' => $memberPointHistory])
			</form>
		</div>
	</div>
@endsection


