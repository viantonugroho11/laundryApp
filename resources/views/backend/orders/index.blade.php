@extends('layouts.backend.app')

@section('title', 'Orders')

@section('content')
	<div class="d-sm-flex align-items-center justify-content-between mb-4">
		<h1 class="h3 mb-0 text-gray-800">Orders</h1>
		<a href="{{ route('backend.orders.create') }}" class="btn btn-primary btn-sm">
			<i class="fas fa-plus"></i> Tambah
		</a>
	</div>

	@if(session('success'))
		<div class="alert alert-success">{{ session('success') }}</div>
	@endif

	<div class="card shadow mb-4">
		<div class="card-header py-3">
			<h6 class="m-0 font-weight-bold text-primary">Daftar Order</h6>
		</div>
		<div class="card-body">
			<div class="table-responsive">
				<table class="table table-bordered" width="100%" cellspacing="0">
					<thead>
						<tr>
							<th>No. Order</th>
							<th>User</th>
							<th>Status</th>
							<th>Total</th>
							<th>Aksi</th>
						</tr>
					</thead>
					<tbody>
						@forelse($orders as $order)
							<tr>
								<td>{{ $order->order_number }}</td>
								<td>{{ $order->user?->name }}</td>
								<td>{{ $order->status }}</td>
								<td>{{ number_format($order->total_amount, 2) }}</td>
								<td>
									<a href="{{ route('backend.orders.show', $order) }}" class="btn btn-info btn-sm">Detail</a>
									<a href="{{ route('backend.orders.edit', $order) }}" class="btn btn-warning btn-sm">Edit</a>
									<form action="{{ route('backend.orders.destroy', $order) }}" method="POST" class="d-inline" onsubmit="return confirm('Hapus data ini?')">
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
			{{ $orders->links() }}
		</div>
	</div>
@endsection


