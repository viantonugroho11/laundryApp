@extends('layouts.frontend.app')

@section('title', 'Buat Order')

@section('content')
	<section class="container section-padding40">
		<div class="row justify-content-center">
			<div class="col-lg-10">
				<h3 class="mb-4">Buat Order</h3>

				@if ($errors->any())
					<div class="alert alert-danger">
						<ul class="mb-0">
							@foreach ($errors->all() as $error)
								<li>{{ $error }}</li>
							@endforeach
						</ul>
					</div>
				@endif

				<form action="{{ route('frontend.orders.store') }}" method="post">
					@csrf
					<div class="table-responsive">
						<table class="table">
							<thead>
								<tr>
									<th>Paket</th>
									<th>Harga</th>
									<th>Jumlah</th>
								</tr>
							</thead>
							<tbody>
								@forelse ($packages as $package)
									<tr>
										<td>
											<strong>{{ $package->name }}</strong>
											@if ($package->description)
												<div class="text-muted small">{{ $package->description }}</div>
											@endif
										</td>
										<td>Rp {{ number_format($package->price, 0, ',', '.') }}</td>
										<td style="max-width:140px;">
											<input type="number" min="0" name="quantities[{{ $package->id }}]" value="{{ old('quantities.' . $package->id, 0) }}" class="form-control">
										</td>
									</tr>
								@empty
									<tr>
										<td colspan="3" class="text-center">Belum ada paket aktif.</td>
									</tr>
								@endforelse
							</tbody>
						</table>
					</div>
					<div class="d-flex justify-content-between mt-3">
						<a href="{{ route('frontend.orders') }}" class="btn btn-outline-secondary">Kembali</a>
						<button type="submit" class="btn btn-primary">Buat Order</button>
					</div>
				</form>
			</div>
		</div>
	</section>
@endsection


