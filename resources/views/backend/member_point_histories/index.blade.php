@extends('layouts.backend.app')

@section('title', 'Member Point Histories')

@section('content')
	<div class="d-sm-flex align-items-center justify-content-between mb-4">
		<h1 class="h3 mb-0 text-gray-800">Member Point Histories</h1>
		<a href="{{ route('backend.member-point-histories.create') }}" class="btn btn-primary btn-sm">
			<i class="fas fa-plus"></i> Tambah
		</a>
	</div>

	@if(session('success'))
		<div class="alert alert-success">{{ session('success') }}</div>
	@endif

	<div class="card shadow mb-4">
		<div class="card-header py-3">
			<h6 class="m-0 font-weight-bold text-primary">Daftar Riwayat Poin</h6>
		</div>
		<div class="card-body">
			<div class="table-responsive">
				<table class="table table-bordered" width="100%" cellspacing="0">
					<thead>
						<tr>
							<th>Member</th>
							<th>Poin</th>
							<th>Tipe</th>
							<th>Keterangan</th>
							<th>Aksi</th>
						</tr>
					</thead>
					<tbody>
						@forelse($memberPointHistories as $mph)
							<tr>
								<td>{{ $mph->memberPoint?->user?->name ?? ('#'.$mph->member_point_id) }}</td>
								<td>{{ $mph->points }}</td>
								<td>{{ $mph->type }}</td>
								<td>{{ $mph->description }}</td>
								<td>
									<a href="{{ route('backend.member-point-histories.show', $mph) }}" class="btn btn-info btn-sm">Detail</a>
									<a href="{{ route('backend.member-point-histories.edit', $mph) }}" class="btn btn-warning btn-sm">Edit</a>
									<form action="{{ route('backend.member-point-histories.destroy', $mph) }}" method="POST" class="d-inline" onsubmit="return confirm('Hapus data ini?')">
										@csrf
										@method('DELETE')
										<button type="submit" class="btn btn-danger btn-sm">Hapus</button>
									</form>
								</td>
							</tr>
						@empty
							<tr>
								<td colspan="5" class="text-center">Belum ada data.</td>
							</tr>
						@endforelse
					</tbody>
				</table>
			</div>
			{{ $memberPointHistories->links() }}
		</div>
	</div>
@endsection


