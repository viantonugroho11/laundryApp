@extends('layouts.backend.app')

@section('title', 'Member Points')

@section('content')
	<div class="d-sm-flex align-items-center justify-content-between mb-4">
		<h1 class="h3 mb-0 text-gray-800">Member Points</h1>
		<a href="{{ route('backend.member-points.create') }}" class="btn btn-primary btn-sm">
			<i class="fas fa-plus"></i> Tambah
		</a>
	</div>

	@if(session('success'))
		<div class="alert alert-success">{{ session('success') }}</div>
	@endif

	<div class="card shadow mb-4">
		<div class="card-header py-3">
			<h6 class="m-0 font-weight-bold text-primary">Daftar Member Point</h6>
		</div>
		<div class="card-body">
			<div class="table-responsive">
				<table class="table table-bordered" width="100%" cellspacing="0">
					<thead>
						<tr>
							<th>User</th>
							<th>Poin</th>
							<th>Aksi</th>
						</tr>
					</thead>
					<tbody>
						@forelse($memberPoints as $mp)
							<tr>
								<td>{{ $mp->user?->name }}</td>
								<td>{{ $mp->points }}</td>
								<td>
									<a href="{{ route('backend.member-points.show', $mp) }}" class="btn btn-info btn-sm">Detail</a>
									<a href="{{ route('backend.member-points.edit', $mp) }}" class="btn btn-warning btn-sm">Edit</a>
									<form action="{{ route('backend.member-points.destroy', $mp) }}" method="POST" class="d-inline" onsubmit="return confirm('Hapus data ini?')">
										@csrf
										@method('DELETE')
										<button type="submit" class="btn btn-danger btn-sm">Hapus</button>
									</form>
								</td>
							</tr>
						@empty
							<tr>
								<td colspan="3" class="text-center">Belum ada data.</td>
							</tr>
						@endforelse
					</tbody>
				</table>
			</div>
			{{ $memberPoints->links() }}
		</div>
	</div>
@endsection


