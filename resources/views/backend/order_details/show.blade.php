@extends('layouts.backend.app')

@section('title', 'Detail Order Detail')

@section('content')
	<div class="d-sm-flex align-items-center justify-content-between mb-4">
		<h1 class="h3 mb-0 text-gray-800">Detail Order Detail</h1>
		<a href="{{ route('backend.order-details.edit', $orderDetail) }}" class="btn btn-warning btn-sm">Edit</a>
	</div>

	<div class="card shadow mb-4">
		<div class="card-body">
			<dl class="row">
				<dt class="col-sm-3">No. Order</dt>
				<dd class="col-sm-9">{{ $orderDetail->order?->order_number }}</dd>

				<dt class="col-sm-3">Paket</dt>
				<dd class="col-sm-9">{{ $orderDetail->laundryPackage?->name }}</dd>

				<dt class="col-sm-3">Qty</dt>
				<dd class="col-sm-9">{{ $orderDetail->quantity }}</dd>

				<dt class="col-sm-3">Harga</dt>
				<dd class="col-sm-9">{{ number_format($orderDetail->price, 2) }}</dd>

				<dt class="col-sm-3">Total</dt>
				<dd class="col-sm-9">{{ number_format($orderDetail->total_amount, 2) }}</dd>
			</dl>
			<a href="{{ route('backend.order-details.index') }}" class="btn btn-secondary">Kembali</a>
		</div>
	</div>
@endsection


