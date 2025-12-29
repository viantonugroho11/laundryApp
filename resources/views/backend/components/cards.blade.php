@extends('layouts.backend.app')

@section('title', 'Cards')

@section('content')
	<div class="d-sm-flex align-items-center justify-content-between mb-4">
		<h1 class="h3 mb-0 text-gray-800">Cards</h1>
	</div>
	<div class="row">
		<div class="col-lg-6">
			<div class="card shadow mb-4">
				<div class="card-header py-3">
					<h6 class="m-0 font-weight-bold text-primary">Contoh Card</h6>
				</div>
				<div class="card-body">
					Card sederhana untuk contoh. Tambahkan konten sesuai kebutuhan Anda.
				</div>
			</div>
		</div>
		<div class="col-lg-6">
			<div class="card shadow mb-4">
				<div class="card-header py-3">
					<h6 class="m-0 font-weight-bold text-primary">Card Lain</h6>
				</div>
				<div class="card-body">
					Anda dapat memecah konten menjadi beberapa card dengan gaya yang konsisten.
				</div>
			</div>
		</div>
	</div>
@endsection


