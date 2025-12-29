@extends('layouts.backend.app')

@section('title', 'Utilities - Animations')

@section('content')
	<div class="d-sm-flex align-items-center justify-content-between mb-4">
		<h1 class="h3 mb-0 text-gray-800">Utilities - Animations</h1>
	</div>
	<div class="card shadow mb-4">
		<div class="card-body">
			<p>Contoh utility animasi (gunakan class bawaan SB Admin 2/Bootstrap bila tersedia).</p>
			<button class="btn btn-primary shadow">Shadow</button>
			<button class="btn btn-secondary btn-icon-split">
				<span class="icon text-white-50"><i class="fas fa-flag"></i></span>
				<span class="text">Icon Split</span>
			</button>
		</div>
	</div>
@endsection


