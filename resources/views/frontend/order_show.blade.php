@extends('layouts.frontend.app')

@section('title', 'Detail Order')

@section('content')
	<section class="container section-padding40">
		<div class="row justify-content-center">
			<div class="col-lg-10">
				<div class="d-flex justify-content-between align-items-center mb-3">
					<h3 class="mb-0">Detail Order</h3>
					<a href="{{ route('frontend.orders') }}" class="btn btn-outline-secondary">Kembali</a>
				</div>

				@if (session('success'))
					<div class="alert alert-success">
						{{ session('success') }}
					</div>
				@endif

				<div class="card mb-4">
					<div class="card-body">
						<div class="row">
							<div class="col-md-6">
								<p class="mb-1"><strong>No. Order</strong></p>
								<p>{{ $order->order_number }}</p>
							</div>
							<div class="col-md-3">
								<p class="mb-1"><strong>Status</strong></p>
								<p>{{ ucfirst($order->status) }}</p>
							</div>
							<div class="col-md-3">
								<p class="mb-1"><strong>Total</strong></p>
								<p>Rp {{ number_format($order->total_amount, 0, ',', '.') }}</p>
							</div>
						</div>
						<div class="row">
							<div class="col-md-6">
								<p class="mb-1"><strong>Tanggal</strong></p>
								<p>{{ $order->created_at?->format('d M Y H:i') }}</p>
							</div>
						</div>
					</div>
				</div>

				<h5 class="mb-3">Item</h5>
				<div class="table-responsive mb-4">
					<table class="table">
						<thead>
							<tr>
								<th>Paket</th>
								<th>Harga</th>
								<th>Qty</th>
								<th>Subtotal</th>
							</tr>
						</thead>
						<tbody>
							@foreach ($order->details as $detail)
								<tr>
									<td>{{ $detail->laundryPackage?->name }}</td>
									<td>Rp {{ number_format($detail->price, 0, ',', '.') }}</td>
									<td>{{ $detail->quantity }}</td>
									<td>Rp {{ number_format($detail->total_amount, 0, ',', '.') }}</td>
								</tr>
							@endforeach
						</tbody>
					</table>
				</div>

				<h5 class="mb-3">Transaksi</h5>
				@isset($paidTransaction)
					<div class="card">
						<div class="card-body">
							<div class="row">
								<div class="col-md-3 mb-3">
									<p class="mb-1"><strong>Status</strong></p>
									<p class="text-success">{{ ucfirst($paidTransaction->status) }}</p>
								</div>
								<div class="col-md-3 mb-3">
									<p class="mb-1"><strong>Jumlah</strong></p>
									<p>Rp {{ number_format($paidTransaction->amount, 0, ',', '.') }}</p>
								</div>
								<div class="col-md-3 mb-3">
									<p class="mb-1"><strong>Metode</strong></p>
									<p>{{ ucfirst($paidTransaction->payment_method) }}</p>
								</div>
								<div class="col-md-3 mb-3">
									<p class="mb-1"><strong>Tanggal</strong></p>
									<p>{{ $paidTransaction->created_at?->format('d M Y H:i') }}</p>
								</div>
							</div>
							<div class="row">
								<div class="col-12">
									<p class="mb-1"><strong>Bukti Pembayaran</strong></p>
									<p class="mb-0">{{ $paidTransaction->proof_of_payment }}</p>
								</div>
							</div>
						</div>
					</div>
				@else
					<form action="{{ route('frontend.orders.transaction.store', $order) }}" method="post" class="card">
						@csrf
						<div class="card-body">
							<div class="row">
								<div class="col-md-4 mb-3">
									<label class="form-label">Metode Pembayaran</label>
									<select name="payment_method" class="form-control" required>
										<option value="">Pilih</option>
										<option value="transfer" @selected(old('payment_method') === 'transfer')>Transfer</option>
										<option value="cash" @selected(old('payment_method') === 'cash')>Cash</option>
									</select>
								</div>
								<div class="col-md-8 mb-3">
									<label class="form-label">Bukti Pembayaran (URL/Keterangan)</label>
									<input type="text" name="proof_of_payment" class="form-control" value="{{ old('proof_of_payment') }}" required>
								</div>
							</div>
							@if ($errors->any())
								<div class="alert alert-danger">
									<ul class="mb-0">
										@foreach ($errors->all() as $error)
											<li>{{ $error }}</li>
										@endforeach
									</ul>
								</div>
							@endif
						</div>
						<div class="card-footer d-flex justify-content-end">
							<button type="submit" class="btn btn-primary">Bayar Sekarang</button>
						</div>
					</form>
				@endisset
			</div>
		</div>
	</section>
@endsection


