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
@endsection


