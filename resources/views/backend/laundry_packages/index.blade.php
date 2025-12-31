@extends('layouts.backend.app')

@section('title', 'Laundry Packages')

@section('content')
	<div class="d-sm-flex align-items-center justify-content-between mb-4">
		<h1 class="h3 mb-0 text-gray-800">Laundry Packages</h1>
		<a href="{{ route('backend.laundry-packages.create') }}" class="btn btn-primary btn-sm">
			<i class="fas fa-plus"></i> Tambah
		</a>
	</div>

	@if(session('success'))
		<div class="alert alert-success">{{ session('success') }}</div>
	@endif

	<div class="card shadow mb-4">
		<div class="card-header py-3">
			<h6 class="m-0 font-weight-bold text-primary">Daftar Paket</h6>
		</div>
		<div class="card-body">
			<div class="table-responsive">
				<table class="table table-bordered" width="100%" cellspacing="0">
					<thead>
						<tr>
							<th>Nama</th>
							<th>Harga</th>
							<th>Tipe</th>
							<th>Aktif</th>
							<th>Aksi</th>
						</tr>
					</thead>
					<tbody>
						@forelse($laundryPackages as $lp)
							<tr>
								<td>{{ $lp->name }}</td>
								<td>{{ number_format($lp->price, 2) }}</td>
								<td>{{ $lp->type }}</td>
								<td><span class="badge badge-{{ $lp->is_active ? 'success' : 'secondary' }}">{{ $lp->is_active ? 'Ya' : 'Tidak' }}</span></td>
								<td>
									<a href="{{ route('backend.laundry-packages.show', $lp) }}" class="btn btn-info btn-sm">Detail</a>
									<a href="{{ route('backend.laundry-packages.edit', $lp) }}" class="btn btn-warning btn-sm">Edit</a>
									<form action="{{ route('backend.laundry-packages.destroy', $lp) }}" method="POST" class="d-inline" onsubmit="return confirm('Hapus data ini?')">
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
			{{ $laundryPackages->links() }}
		</div>
	</div>
@endsection


