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

	<div class="card shadow mb-4">
		<div class="card-header py-3">
			<h6 class="m-0 font-weight-bold text-primary">Riwayat Poin Member</h6>
		</div>
		<div class="card-body">
			<div class="table-responsive">
				<table class="table table-bordered" width="100%" cellspacing="0">
					<thead>
						<tr>
							<th>Tanggal</th>
							<th>Tipe</th>
							<th>Poin</th>
							<th>Deskripsi</th>
						</tr>
					</thead>
					<tbody>
						@forelse($memberPoint->memberPointHistories as $history)
							<tr>
								<td>{{ $history->created_at?->format('d M Y H:i') }}</td>
								<td>{{ ucfirst($history->type) }}</td>
								<td>{{ $history->points }}</td>
								<td>{{ $history->description }}</td>
							</tr>
						@empty
							<tr>
								<td colspan="4" class="text-center">Belum ada riwayat poin untuk member ini.</td>
							</tr>
						@endforelse
					</tbody>
				</table>
			</div>
		</div>
	</div>
@endsection


