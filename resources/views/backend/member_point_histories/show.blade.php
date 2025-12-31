@extends('layouts.backend.app')

@section('title', 'Detail Riwayat Poin')

@section('content')
	<div class="d-sm-flex align-items-center justify-content-between mb-4">
		<h1 class="h3 mb-0 text-gray-800">Detail Riwayat Poin</h1>
		<a href="{{ route('backend.member-point-histories.edit', $memberPointHistory) }}" class="btn btn-warning btn-sm">Edit</a>
	</div>

	<div class="card shadow mb-4">
		<div class="card-body">
			<dl class="row">
				<dt class="col-sm-3">Member</dt>
				<dd class="col-sm-9">{{ $memberPointHistory->memberPoint?->user?->name ?? ('#'.$memberPointHistory->member_point_id) }}</dd>

				<dt class="col-sm-3">Poin</dt>
				<dd class="col-sm-9">{{ $memberPointHistory->points }}</dd>

				<dt class="col-sm-3">Tipe</dt>
				<dd class="col-sm-9">{{ $memberPointHistory->type }}</dd>

				<dt class="col-sm-3">Keterangan</dt>
				<dd class="col-sm-9">{{ $memberPointHistory->description }}</dd>
			</dl>
			<a href="{{ route('backend.member-point-histories.index') }}" class="btn btn-secondary">Kembali</a>
		</div>
	</div>
@endsection


