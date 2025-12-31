@extends('layouts.backend.app')

@section('title', 'Detail Member Point')

@section('content')
	<div class="d-sm-flex align-items-center justify-content-between mb-4">
		<h1 class="h3 mb-0 text-gray-800">Detail Member Point</h1>
		<a href="{{ route('backend.member-points.edit', $memberPoint) }}" class="btn btn-warning btn-sm">Edit</a>
	</div>

	<div class="card shadow mb-4">
		<div class="card-body">
			<dl class="row">
				<dt class="col-sm-3">User</dt>
				<dd class="col-sm-9">{{ $memberPoint->user?->name }}</dd>

				<dt class="col-sm-3">Poin</dt>
				<dd class="col-sm-9">{{ $memberPoint->points }}</dd>
			</dl>
			<a href="{{ route('backend.member-points.index') }}" class="btn btn-secondary">Kembali</a>
		</div>
	</div>
@endsection


