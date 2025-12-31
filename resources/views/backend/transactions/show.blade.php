@extends('layouts.backend.app')

@section('title', 'Detail Transaksi')

@section('content')
	<div class="d-sm-flex align-items-center justify-content-between mb-4">
		<h1 class="h3 mb-0 text-gray-800">Detail Transaksi</h1>
		<a href="{{ route('backend.transactions.edit', $transaction) }}" class="btn btn-warning btn-sm">Edit</a>
	</div>

	<div class="card shadow mb-4">
		<div class="card-body">
			<dl class="row">
				<dt class="col-sm-3">No. Order</dt>
				<dd class="col-sm-9">{{ $transaction->order?->order_number }}</dd>

				<dt class="col-sm-3">User</dt>
				<dd class="col-sm-9">{{ $transaction->user?->name }}</dd>

				<dt class="col-sm-3">Jumlah</dt>
				<dd class="col-sm-9">{{ number_format($transaction->amount, 2) }}</dd>

				<dt class="col-sm-3">Status</dt>
				<dd class="col-sm-9">{{ $transaction->status }}</dd>

				<dt class="col-sm-3">Metode</dt>
				<dd class="col-sm-9">{{ $transaction->payment_method }}</dd>

				<dt class="col-sm-3">Bukti</dt>
				<dd class="col-sm-9">{{ $transaction->proof_of_payment }}</dd>
			</dl>
			<a href="{{ route('backend.transactions.index') }}" class="btn btn-secondary">Kembali</a>
		</div>
	</div>
@endsection


