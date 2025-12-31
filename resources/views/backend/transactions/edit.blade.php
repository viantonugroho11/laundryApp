@extends('layouts.backend.app')

@section('title', 'Edit Transaksi')

@section('content')
	<div class="d-sm-flex align-items-center justify-content-between mb-4">
		<h1 class="h3 mb-0 text-gray-800">Edit Transaksi</h1>
	</div>

	<div class="card shadow mb-4">
		<div class="card-body">
			<form action="{{ route('backend.transactions.update', $transaction) }}" method="POST">
				@method('PUT')
				@include('backend.transactions._form', ['transaction' => $transaction])
			</form>
		</div>
	</div>
@endsection


