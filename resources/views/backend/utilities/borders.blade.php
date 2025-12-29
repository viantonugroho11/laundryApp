@extends('layouts.backend.app')

@section('title', 'Utilities - Borders')

@section('content')
	<div class="d-sm-flex align-items-center justify-content-between mb-4">
		<h1 class="h3 mb-0 text-gray-800">Utilities - Borders</h1>
	</div>
	<div class="card shadow mb-4">
		<div class="card-body">
			<div class="p-3 mb-2 border border-primary">.border .border-primary</div>
			<div class="p-3 mb-2 border border-success">.border .border-success</div>
			<div class="p-3 mb-2 border border-info">.border .border-info</div>
			<div class="p-3 mb-2 border border-warning">.border .border-warning</div>
			<div class="p-3 mb-2 border border-danger">.border .border-danger</div>
		</div>
	</div>
@endsection


