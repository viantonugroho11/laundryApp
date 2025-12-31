@extends('layouts.backend.app')

@section('title', 'Tambah Transaksi')

@section('content')
	<div class="d-sm-flex align-items-center justify-content-between mb-4">
		<h1 class="h3 mb-0 text-gray-800">Tambah Transaksi</h1>
	</div>

	<div class="card shadow mb-4">
		<div class="card-body">
			<form action="{{ route('backend.transactions.store') }}" method="POST">
				@include('backend.transactions._form')
			</form>
		</div>
	</div>
@endsection


