@extends('layouts.backend.app')

@section('title', 'Detail Order')

@section('content')
	<div class="d-sm-flex align-items-center justify-content-between mb-4">
		<h1 class="h3 mb-0 text-gray-800">Detail Order</h1>
		<a href="{{ route('backend.orders.edit', $order) }}" class="btn btn-warning btn-sm">Edit</a>
	</div>

	<div class="card shadow mb-4">
		<div class="card-body">
			<dl class="row">
				<dt class="col-sm-3">No. Order</dt>
				<dd class="col-sm-9">{{ $order->order_number }}</dd>

				<dt class="col-sm-3">User</dt>
				<dd class="col-sm-9">{{ $order->user?->name }}</dd>

				<dt class="col-sm-3">Status</dt>
				<dd class="col-sm-9">{{ $order->status }}</dd>

				<dt class="col-sm-3">Total</dt>
				<dd class="col-sm-9">{{ number_format($order->total_amount, 2) }}</dd>
			</dl>
			<a href="{{ route('backend.orders.index') }}" class="btn btn-secondary">Kembali</a>
		</div>
	</div>

	<div class="card shadow mb-4">
		<div class="card-header py-3">
			<h6 class="m-0 font-weight-bold text-primary">Detail Item Order</h6>
		</div>
		<div class="card-body">
			<div class="table-responsive">
				<table class="table table-bordered" width="100%" cellspacing="0">
					<thead>
						<tr>
							<th>Paket</th>
							<th>Qty</th>
							<th>Harga</th>
							<th>Total</th>
						</tr>
					</thead>
					<tbody>
						@forelse($order->details as $detail)
							<tr>
								<td>{{ $detail->laundryPackage?->name }}</td>
								<td>{{ $detail->quantity }}</td>
								<td>{{ number_format($detail->price, 2) }}</td>
								<td>{{ number_format($detail->total_amount, 2) }}</td>
							</tr>
						@empty
							<tr>
								<td colspan="4" class="text-center">Belum ada detail untuk order ini.</td>
							</tr>
						@endforelse
					</tbody>
				</table>
			</div>
		</div>
	</div>
@endsection


