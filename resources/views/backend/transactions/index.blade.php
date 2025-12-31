@extends('layouts.backend.app')

@section('title', 'Transactions')

@section('content')
	<div class="d-sm-flex align-items-center justify-content-between mb-4">
		<h1 class="h3 mb-0 text-gray-800">Transactions</h1>
		<a href="{{ route('backend.transactions.create') }}" class="btn btn-primary btn-sm">
			<i class="fas fa-plus"></i> Tambah
		</a>
	</div>

	@if(session('success'))
		<div class="alert alert-success">{{ session('success') }}</div>
	@endif

	<div class="card shadow mb-4">
		<div class="card-header py-3">
			<h6 class="m-0 font-weight-bold text-primary">Daftar Transaksi</h6>
		</div>
		<div class="card-body">
			<div class="table-responsive">
				<table class="table table-bordered" width="100%" cellspacing="0">
					<thead>
						<tr>
							<th>No. Order</th>
							<th>User</th>
							<th>Metode</th>
							<th>Status</th>
							<th>Jumlah</th>
							<th>Aksi</th>
						</tr>
					</thead>
					<tbody>
						@forelse($transactions as $t)
							<tr>
								<td>{{ $t->order?->order_number }}</td>
								<td>{{ $t->user?->name }}</td>
								<td>{{ $t->payment_method }}</td>
								<td>{{ $t->status }}</td>
								<td>{{ number_format($t->amount, 2) }}</td>
								<td>
									<a href="{{ route('backend.transactions.show', $t) }}" class="btn btn-info btn-sm">Detail</a>
									<a href="{{ route('backend.transactions.edit', $t) }}" class="btn btn-warning btn-sm">Edit</a>
									<form action="{{ route('backend.transactions.destroy', $t) }}" method="POST" class="d-inline" onsubmit="return confirm('Hapus data ini?')">
										@csrf
										@method('DELETE')
										<button type="submit" class="btn btn-danger btn-sm">Hapus</button>
									</form>
								</td>
							</tr>
						@empty
							<tr>
								<td colspan="6" class="text-center">Belum ada data.</td>
							</tr>
						@endforelse
					</tbody>
				</table>
			</div>
			{{ $transactions->links() }}
		</div>
	</div>
@endsection


