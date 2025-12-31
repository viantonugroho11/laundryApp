@extends('layouts.backend.app')

@section('title', 'Detail Laundry Package')

@section('content')
	<div class="d-sm-flex align-items-center justify-content-between mb-4">
		<h1 class="h3 mb-0 text-gray-800">Detail Laundry Package</h1>
		<a href="{{ route('backend.laundry-packages.edit', $laundryPackage) }}" class="btn btn-warning btn-sm">Edit</a>
	</div>

	<div class="card shadow mb-4">
		<div class="card-body">
			<dl class="row">
				<dt class="col-sm-3">Nama</dt>
				<dd class="col-sm-9">{{ $laundryPackage->name }}</dd>

				<dt class="col-sm-3">Harga</dt>
				<dd class="col-sm-9">{{ number_format($laundryPackage->price, 2) }}</dd>

				<dt class="col-sm-3">Deskripsi</dt>
				<dd class="col-sm-9">{{ $laundryPackage->description }}</dd>

				<dt class="col-sm-3">Gambar</dt>
				<dd class="col-sm-9">{{ $laundryPackage->image }}</dd>

				<dt class="col-sm-3">Aktif</dt>
				<dd class="col-sm-9">{{ $laundryPackage->is_active ? 'Ya' : 'Tidak' }}</dd>

				<dt class="col-sm-3">Slug</dt>
				<dd class="col-sm-9">{{ $laundryPackage->slug }}</dd>

				<dt class="col-sm-3">Tipe</dt>
				<dd class="col-sm-9">{{ $laundryPackage->type }}</dd>

				<dt class="col-sm-3">Durasi</dt>
				<dd class="col-sm-9">{{ $laundryPackage->duration_value }} {{ $laundryPackage->duration_type }}</dd>

				<dt class="col-sm-3">Poin</dt>
				<dd class="col-sm-9">{{ $laundryPackage->point_value }}</dd>
			</dl>
			<a href="{{ route('backend.laundry-packages.index') }}" class="btn btn-secondary">Kembali</a>
		</div>
	</div>
@endsection


