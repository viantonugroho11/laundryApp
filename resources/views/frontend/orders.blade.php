@extends('layouts.frontend.app')

@section('title', 'Order Saya')

@section('content')
	<section class="container section-padding40">
		<div class="row justify-content-center">
			<div class="col-lg-10">
				<h3 class="mb-4">Order Saya</h3>
				<div class="table-responsive">
					<table class="table">
						<thead>
							<tr>
								<th>#</th>
								<th>No. Order</th>
								<th>Status</th>
								<th>Total</th>
								<th>Tanggal</th>
							</tr>
						</thead>
						<tbody>
							@forelse ($orders as $index => $order)
								<tr>
									<td>{{ $orders->firstItem() + $index }}</td>
									<td>{{ $order->order_number }}</td>
									<td>{{ ucfirst($order->status) }}</td>
									<td>Rp {{ number_format($order->total_amount, 0, ',', '.') }}</td>
									<td>{{ $order->created_at?->format('d M Y H:i') }}</td>
								</tr>
							@empty
								<tr>
									<td colspan="5" class="text-center">Belum ada order.</td>
								</tr>
							@endforelse
						</tbody>
					</table>
				</div>
				<div class="mt-3">
					{{ $orders->links() }}
				</div>
			</div>
		</div>
	</section>
@endsection


