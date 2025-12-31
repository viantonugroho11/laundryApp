@extends('layouts.backend.app')

@section('title', 'Order Details')

@section('content')
	<div class="d-sm-flex align-items-center justify-content-between mb-4">
		<h1 class="h3 mb-0 text-gray-800">Order Details</h1>
		<a href="{{ route('backend.order-details.create') }}" class="btn btn-primary btn-sm">
			<i class="fas fa-plus"></i> Tambah
		</a>
	</div>

	@if(session('success'))
		<div class="alert alert-success">{{ session('success') }}</div>
	@endif

	<div class="card shadow mb-4">
		<div class="card-header py-3">
			<h6 class="m-0 font-weight-bold text-primary">Daftar Order Detail</h6>
		</div>
		<div class="card-body">
			<div class="table-responsive">
				<table class="table table-bordered" width="100%" cellspacing="0">
					<thead>
						<tr>
							<th>No. Order</th>
							<th>Paket</th>
							<th>Qty</th>
							<th>Harga</th>
							<th>Total</th>
							<th>Aksi</th>
						</tr>
					</thead>
					<tbody>
						@forelse($orderDetails as $od)
							<tr>
								<td>{{ $od->order?->order_number }}</td>
								<td>{{ $od->laundryPackage?->name }}</td>
								<td>{{ $od->quantity }}</td>
								<td>{{ number_format($od->price, 2) }}</td>
								<td>{{ number_format($od->total_amount, 2) }}</td>
								<td>
									<a href="{{ route('backend.order-details.show', $od) }}" class="btn btn-info btn-sm">Detail</a>
									<a href="{{ route('backend.order-details.edit', $od) }}" class="btn btn-warning btn-sm">Edit</a>
									<form action="{{ route('backend.order-details.destroy', $od) }}" method="POST" class="d-inline" onsubmit="return confirm('Hapus data ini?')">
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
			{{ $orderDetails->links() }}
		</div>
	</div>
@endsection


